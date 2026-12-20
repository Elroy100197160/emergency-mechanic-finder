<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\Request;

class MechanicController extends Controller
{
    public function index(Request $request)
    {
        $query = Mechanic::query();

        // District filter
        $district = $request->input('district');

        if (
            is_string($district) &&
            trim($district) !== '' &&
            strtolower(trim($district)) !== 'all'
        ) {
            $query->where(
                'district',
                'LIKE',
                '%' . trim($district) . '%'
            );
        }

        // Driver GPS coordinates
        $latitude = $request->input('latitude');
        $longitude = $request->input('longitude');

        $validLocation =
            is_numeric($latitude) &&
            is_numeric($longitude) &&
            (float) $latitude >= -90 &&
            (float) $latitude <= 90 &&
            (float) $longitude >= -180 &&
            (float) $longitude <= 180;

        $driverLatitude = $validLocation ? (float) $latitude : null;
        $driverLongitude = $validLocation ? (float) $longitude : null;

        // Selected vehicle and service
        $requestedVehicle = $request->input('vehicle_type');
        $requestedService = $request->input('service');

        if (
            !is_string($requestedVehicle) ||
            in_array(strtolower(trim($requestedVehicle)), ['', 'all', 'all vehicles'])
        ) {
            $requestedVehicle = null;
        } else {
            $requestedVehicle = trim($requestedVehicle);
        }

        if (
            !is_string($requestedService) ||
            in_array(strtolower(trim($requestedService)), ['', 'all', 'all services'])
        ) {
            $requestedService = null;
        } else {
            $requestedService = trim($requestedService);
        }

        // Retrieve mechanics from MySQL
        $mechanics = $query->latest()->get();

        // Filter incompatible mechanics
        if ($requestedVehicle !== null) {
            $mechanics = $mechanics->filter(function ($mechanic) use ($requestedVehicle) {
                return $this->matchesVehicle(
                    $mechanic->vehicle_types,
                    $requestedVehicle
                );
            });
        }

        if ($requestedService !== null) {
            $mechanics = $mechanics->filter(function ($mechanic) use ($requestedService) {
                return $this->matchesService(
                    $mechanic->services,
                    $requestedService
                );
            });
        }

        $mechanics = $mechanics->values();

        // Fixed MCDM weights: total = 100%
        $baseWeights = [
            'distance' => 30,
            'vehicle' => 25,
            'service' => 20,
            'availability' => 15,
            'rating' => 10,
        ];

        $maximumDistanceKm = 200;

        foreach ($mechanics as $mechanic) {

            // 1. Distance score (30%)
            $hasMechanicLocation =
                $mechanic->latitude !== null &&
                $mechanic->longitude !== null;

            if ($validLocation && $hasMechanicLocation) {

                $distance = $this->calculateDistance(
                    $driverLatitude,
                    $driverLongitude,
                    (float) $mechanic->latitude,
                    (float) $mechanic->longitude
                );

                $mechanic->distance_km = round($distance, 2);

                $distanceScore = max(
                    0,
                    min(100, 100 * (1 - ($distance / $maximumDistanceKm)))
                );

                $mechanic->distance_score = round($distanceScore, 2);

            } else {

                $mechanic->distance_km = null;
                $mechanic->distance_score = null;

                // Missing GPS contributes zero
                $distanceScore = 0;
            }

            // 2. Vehicle compatibility (25%)
            // Incompatible mechanics were already filtered.
            // No preference is treated as neutral.
            $vehicleScore = 100;
            $mechanic->vehicle_score = 100;

            // 3. Service compatibility (20%)
            // Incompatible mechanics were already filtered.
            // No preference is treated as neutral.
            $serviceScore = 100;
            $mechanic->service_score = 100;

            // 4. Availability (15%)
            $availabilityScore = $mechanic->is_available ? 100 : 0;

            $mechanic->availability_score = round(
                $availabilityScore,
                2
            );

            // 5. Customer rating (10%)
            $rating = (float) $mechanic->rating;

            if ($rating > 0) {

                $rating = min(5, max(0, $rating));
                $ratingScore = ($rating / 5) * 100;

                $mechanic->rating_score = round($ratingScore, 2);

            } else {

                // Missing rating contributes zero
                $ratingScore = 0;
                $mechanic->rating_score = null;
            }

            // Weighted Sum Model (WSM)
            $scores = [
                'distance' => $distanceScore,
                'vehicle' => $vehicleScore,
                'service' => $serviceScore,
                'availability' => $availabilityScore,
                'rating' => $ratingScore,
            ];

            $weightedTotal = 0;

            foreach ($baseWeights as $criterion => $weight) {
                $weightedTotal += $scores[$criterion] * ($weight / 100);
            }

            // Fixed 100-point scale; no weight normalisation
            $mechanic->mcdm_score = round($weightedTotal, 2);
            $mechanic->applicable_weight = 100;
        }

        // Rank by recommendation score
        $mechanics = $mechanics->sort(function ($a, $b) {

            $comparison = $b->mcdm_score <=> $a->mcdm_score;

            if ($comparison !== 0) {
                return $comparison;
            }

            if (
                $a->distance_km !== null &&
                $b->distance_km !== null
            ) {
                return $a->distance_km <=> $b->distance_km;
            }

            if ($a->distance_km !== null) {
                return -1;
            }

            if ($b->distance_km !== null) {
                return 1;
            }

            return 0;

        })->values();

        return view('mechanics.index', compact(
            'mechanics',
            'driverLatitude',
            'driverLongitude'
        ));
    }

    // Vehicle compatibility
    private function matchesVehicle($registeredVehicles, $requestedVehicle)
    {
        $vehicles = explode(',', strtolower($registeredVehicles ?? ''));

        $aliases = [
            'cars' => 'car',
            'vans' => 'van',
            'bikes' => 'bike',
            'buses' => 'bus',
            'lorries' => 'lorry',
        ];

        $requested = strtolower(trim($requestedVehicle));
        $requested = $aliases[$requested] ?? $requested;

        foreach ($vehicles as $vehicle) {
            $vehicle = trim($vehicle);
            $vehicle = $aliases[$vehicle] ?? $vehicle;

            if ($vehicle === $requested) {
                return true;
            }
        }

        return false;
    }

    // Service compatibility
    private function matchesService($registeredServices, $requestedService)
    {
        $services = explode(',', strtolower($registeredServices ?? ''));
        $requested = strtolower(trim($requestedService));

        foreach ($services as $service) {
            if (trim($service) === $requested) {
                return true;
            }
        }

        return false;
    }

    // Haversine distance calculation
    private function calculateDistance(
        $latitude1,
        $longitude1,
        $latitude2,
        $longitude2
    ) {
        $earthRadius = 6371;

        $latDifference = deg2rad($latitude2 - $latitude1);
        $lonDifference = deg2rad($longitude2 - $longitude1);

        $a = sin($latDifference / 2) ** 2
            + cos(deg2rad($latitude1))
            * cos(deg2rad($latitude2))
            * sin($lonDifference / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    // Display mechanic profile
    public function show(Mechanic $mechanic)
    {
        $mechanic->load('reviews.user');

        $existingReview = auth()->check()
            ? $mechanic->reviews()
                ->where('user_id', auth()->id())
                ->first()
            : null;

        return view('mechanics.show', compact(
            'mechanic',
            'existingReview'
        ));
    }

    // Registration form
    public function create()
    {
        return view('mechanics.create');
    }

    // Register mechanic with optional profile photo
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mechanics,email',
            'phone' => 'required|string|max:30',
            'business_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'district' => 'required|string|max:100',
            'vehicle_types' => 'required|string|max:255',
            'services' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Save uploaded photo
        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request
                ->file('profile_photo')
                ->store('mechanic-profiles', 'public');
        }

        Mechanic::create($validated);

        return redirect('/mechanics/register')
            ->with('success', 'Mechanic registered successfully!');
    }
}
