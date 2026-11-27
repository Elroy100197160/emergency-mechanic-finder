<?php

namespace App\Http\Controllers;

use App\Models\Mechanic;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Mechanic $mechanic)
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $mechanic, $validated) {

            Review::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'mechanic_id' => $mechanic->id,
                ],
                [
                    'rating' => $validated['rating'],
                    'review' => $validated['review'] ?? null,
                ]
            );

            $averageRating = $mechanic->reviews()->avg('rating');

            $mechanic->rating = round((float) $averageRating, 2);
            $mechanic->save();
        });

        return redirect()
            ->route('mechanics.show', $mechanic)
            ->with('success', 'Your rating has been submitted successfully.');
    }
}
