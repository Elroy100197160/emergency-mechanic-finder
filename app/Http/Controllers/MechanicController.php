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
        $driverLatitude = $request->input('latitude');
        $driverLongitude = $request->input('longitude');

        $validLocation =
            is_numeric($driverLatitude) &&
            is_numeric($driverLongitude) &&
            $driverLatitude >= -90 &&
            $driverLatitude <= 90 &&
            $driverLongitude >= -180 &&
            $driverLongitude <= 180;

        if ($validLocation) {
            $driverLatitude = (float) $driverLatitude;
            $driverLongitude = (float) $driverLongitude;
        } else {
            $driverLatitude = null;
            $driverLongitude = null;
        }

        // Selected vehicle and service
        $requestedVehicle = $request->input('vehicle_type');
        $requestedService = $request->input('service');

        if (
            !is_string($requestedVehicle) ||
            in_array(
                strtolower(trim($requestedVehicle)),
                ['', 'all', 'all vehicles']
            )
        ) {
            $requestedVehicle = null;
        } else {
            $requestedVehicle = trim($requestedVehicle);
        }

        if (
            !is_string($requestedService) ||
            in_array(
                strtolower(trim($requestedService)),
                ['', 'all', 'all services']
            )
        ) {
            $requestedService = null;
        } else {
            $requestedService = trim($requestedService);
        }

        // Retrieve mechanics from MySQL
        $mechanics = $query->latest()->get();

        // Filter incompatible mechanics first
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

        // Initial MCDM weights
        $baseWeights = [
            'distance' => 30,
            'vehicle' => 25,
            'service' => 20,
            'availability' => 15,
            'rating' => 10,
        ];

        $maximumDistanceKm = 200;

        foreach ($mechanics as $mechanic) {

            $weights = $baseWeights;

            // 1. Distance score
            $distanceScore = null;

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
                    min(
                        100,
                        100 * (1 - ($distance / $maximumDistanceKm))
                    )
                );

                $mechanic->distance_score = round($distanceScore, 2);

            } else {

                $mechanic->distance_km = null;
                $mechanic->distance_score = null;

                unset($weights['distance']);
            }

            if (!$validLocation) {
                unset($weights['distance']);
            }

            // 2. Vehicle compatibility
            $vehicleScore = 100;

            if ($requestedVehicle !== null) {
                $vehicleScore = 100;
            } else {
                unset($weights['vehicle']);
            }

            $mechanic->vehicle_score = round($vehicleScore, 2);

            // 3. Service compatibility
            $serviceScore = 100;

            if ($requestedService !== null) {
                $serviceScore = 100;
            } else {
                unset($weights['service']);
            }

            $mechanic->service_score = round($serviceScore, 2);

            // 4. Availability
            $availabilityScore = $mechanic->is_available ? 100 : 0;

            $mechanic->availability_score = round(
                $availabilityScore,
                2
            );

            // 5. Customer rating
            $rating = (float) $mechanic->rating;

            if ($rating > 0) {

                $rating = min(5, max(0, $rating));

                $ratingScore = ($rating / 5) * 100;

                $mechanic->rating_score = round($ratingScore, 2);

            } else {

                $ratingScore = null;
                $mechanic->rating_score = null;

                unset($weights['rating']);
            }

            // WSM criterion scores
            $scores = [
                'distance' => $distanceScore,
                'vehicle' => $vehicleScore,
                'service' => $serviceScore,
                'availability' => $availabilityScore,
                'rating' => $ratingScore,
            ];

            $totalWeight = array_sum($weights);

            $weightedTotal = 0;

            foreach ($weights as $criterion => $weight) {
                $weightedTotal += $scores[$criterion] * $weight;
            }

            $mechanic->mcdm_score = $totalWeight > 0
                ? round($weightedTotal / $totalWeight, 2)
                : 0;

            $mechanic->applicable_weight = $totalWeight;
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

    // Check vehicle compatibility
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

            $vehicle = strtolower(trim($vehicle));
            $vehicle = $aliases[$vehicle] ?? $vehicle;

            if ($vehicle === $requested) {
                return true;
            }
        }

        return false;
    }

    // Check service compatibility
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

    // Calculate distance using the Haversine formula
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

    // Display an individual mechanic profile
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

    // Display mechanic registration form
    public function create()
    {
        return view('mechanics.create');
    }

    // Register a mechanic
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
        ]);

        Mechanic::create($validated);

        return redirect('/mechanics/register')
            ->with('success', 'Mechanic registered successfully!');
    }
}
