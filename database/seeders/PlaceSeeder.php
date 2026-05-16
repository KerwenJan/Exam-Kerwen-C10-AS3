<?php

namespace Database\Seeders;

use App\Models\Place;
use Illuminate\Database\Seeder;

class PlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $places = [
            ['name' => 'Gujurly Bilim Merkezi'],
            ['name' => 'Alp Et steak house'],
            ['name' => 'Orbita'],
            ['name' => 'Ashgabat Mall'],
            ['name' => 'Alemgoshar Dync Alys Seyilgahi'],
            ['name' => 'Gul Zemin'],
            ['name' => 'MADO'],
        ];

        foreach ($places as $place) {
            $location = \App\Models\Location::inRandomOrder()->first();
            $category = \App\Models\Category::inRandomOrder()->first();

            Place::create([
                'location_id' => $location->id,
                'category_id' => $category->id,
                'name' => $place['name'],
            ]);
        }
    }
}
