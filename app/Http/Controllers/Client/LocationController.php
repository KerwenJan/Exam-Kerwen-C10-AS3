<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::paginate(25);

        return view('client.location.index', compact('locations'));
    }

    public function show($id)
    {
        $location = Location::findOrFail($id);
        
        return view('client.location.show', compact('location'));
    }
}
