<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Place;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'locationId' => ['nullable', 'integer'],
            'categoryId' => ['nullable', 'integer']
        ]);

        $f_location_id = $request->locationtId ?? null;

        $f_category_id = $request->categoryId ?? null;

        $places = Place::when(
            $f_location_id,
            function ($query) use ($f_location_id) {
                return $query->where('location_id', $f_location_id);
            }
        )->when($f_category_id, function ($query) use ($f_category_id) {
            return $query->where('category_id', $f_category_id);
        })
            ->inRandomOrder()
            ->paginate(25)
            ->withQueryString();

        return view('client.places.index', compact('places'));
    }

    public function show($id)
    {
        $place = \App\Models\Place::findOrFail($id);
    
        return view('client.places.show', compact('place'));
    }
}
