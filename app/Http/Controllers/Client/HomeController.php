<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Place;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $places = Place::inRandomOrder()->limit(4)->get();

        $locations = Location::inRandomOrder()->limit(4)->get();

        $categories = Category::get();

        return view('client.home.index', compact('places', 'locations', 'categories'));
    }

    public function locale($locale)
    {
        $locale = in_array($locale, ['tm', 'ru']) ? $locale : 'en';
        session()->put('locale', $locale);

        return redirect()->back();
    }
}
