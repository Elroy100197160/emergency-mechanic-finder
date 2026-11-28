<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OfflineDirectoryController extends Controller
{
    /**
     * All 25 districts of Sri Lanka.
     */
    private array $districts = [
        'Ampara',
        'Anuradhapura',
        'Badulla',
        'Batticaloa',
        'Colombo',
        'Galle',
        'Gampaha',
        'Hambantota',
        'Jaffna',
        'Kalutara',
        'Kandy',
        'Kegalle',
        'Kilinochchi',
        'Kurunegala',
        'Mannar',
        'Matale',
        'Matara',
        'Monaragala',
        'Mullaitivu',
        'Nuwara Eliya',
        'Polonnaruwa',
        'Puttalam',
        'Ratnapura',
        'Trincomalee',
        'Vavuniya',
    ];

    /**
     * Display the offline emergency mechanic directory.
     */
    public function index(): View
    {
        $mechanics = Mechanic::query()
            ->select('district')
            ->get();

        $districtCounts = $mechanics->countBy(function ($mechanic) {
            return mb_strtolower(trim($mechanic->district));
        });

        return view('offline-directory', [
            'districts' => $this->districts,
            'districtCounts' => $districtCounts,
            'totalMechanics' => $mechanics->count(),
        ]);
    }

    /**
     * Provide all registered mechanics for offline downloading.
     */
    public function data(): JsonResponse
    {
        $mechanics = Mechanic::query()
            ->select([
                'id',
                'name',
                'business_name',
                'phone',
                'address',
                'district',
                'vehicle_types',
                'services',
                'is_available',
                'rating',
                'updated_at',
            ])
            ->orderBy('district')
            ->orderBy('business_name')
            ->get();

        return response()->json([
            'success' => true,
            'downloaded_at' => now()->toIso8601String(),
            'total_mechanics' => $mechanics->count(),
            'districts' => $this->districts,
            'mechanics' => $mechanics,
        ]);
    }
}
