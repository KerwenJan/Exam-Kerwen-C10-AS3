<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            ['name' => 'Hazar Oteli', 'address' => 'Turkmenbashy Saheri', 'description' => '4.5 yyldyzly otel hemme zat upjun'],
            ['name' => 'Gami Oteli', 'address' => 'Turkmenbashy Saheri', 'description' => '5 yyldyzly otel hemme zat upjun we spa playstation we s.m'],
            ['name' => 'Playstation', 'address' => 'Podwoyski', 'description' => 'ps5 prokat hyzmaty amatly bahadan'],
            ['name' => 'Toy bezegleri masyn ucin', 'address' => 'Buzmeyin', 'description' => 'islan renkinizde toy bezegler masyn ucindir'],
            ['name' => 'On begi koz doner', 'address' => '30 mkr', 'description' => 'in suyji tagam dadasynyz gelse on begi koz doner size garasyar'],
            ['name' => 'Kudo Kudo', 'address' => 'Svaboda Arkach', 'description' => 'crispy burgerlerimiz meni iyay diyya'],
            ['name' => 'Berkarar', 'address' => 'Maskowskin ugry', 'description' => 'Ashgabadyn in gowy "mall"-yn biri hasaplanylyar'],
        ];

        foreach($locations as $location){
            \App\Models\Location::create([
                'name'=>$location['name'],
                'address'=>$location['address'],
                'description' =>$location['description'],
            ]);
        }
    }
}
