<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Awaza', 'name_tm' => 'Awaza', 'name_ru' => 'Аваза'],
            ['name' => 'Cafe', 'name_tm' => 'Kafe', 'name_ru' => 'Kafeteriya'],
            ['name' => 'Shopping malls', 'name_tm' => 'Sowda nokatlary', 'name_ru' => 'Торговые точки'],
            ['name' => 'Rental', 'name_tm' => 'Prokat', 'name_ru' => 'Прокат']
        ];

        foreach($categories as $category) {
            \App\Models\Category::create([
                'name' => $category['name'],
                'name_tm' => $category['name_tm'],
                'name_ru' => $category['name_ru'],
            ]);
        };
    }
}
