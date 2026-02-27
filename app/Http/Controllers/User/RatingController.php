<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PropertyRating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request, $property)
    {
        PropertyRating::updateOrCreate(
            [
                'property_id' => $property,
                'user_id' => auth()->id()
            ],
            [
                'rating' => $request->rating
            ]
        );

        return back()->with('success','Rating saved');
    }
}

