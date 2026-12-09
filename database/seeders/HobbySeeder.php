<?php

namespace Database\Seeders;

use App\Models\Hobby;
use Illuminate\Database\Seeder;

class HobbySeeder extends Seeder
{
    public function run(): void
    {
        $hobbies = [
            'Voetbal',
            'Tennis',
            'Golf',
            'Wandelen',
            'Lezen',
        ];

        foreach ($hobbies as $hobby) {
            Hobby::firstOrCreate([
                'name' => $hobby,
            ]);
        }
    }
}

