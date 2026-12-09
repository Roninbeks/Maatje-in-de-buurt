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
            'Fietsen',
            'Zwemmen',
            'Hardlopen',
            'Fitness',
            'Dansen',
            'Muziek maken',
            'Zingen',
            'Koken',
            'Bakken',
            'Tuinieren',
            'Schilderen',
            'Tekenen',
            'Handwerken',
            'Bordspellen',
            'Puzzelen',
            'Fotografie',
            'Vissen',
            'Kamperen',
            'Yoga',
            'Theater',
            'Museumbezoek',
            'Vrijwilligerswerk',
            'Dieren verzorgen',
            'Klussen',
        ];

        foreach ($hobbies as $hobby) {
            Hobby::firstOrCreate([
                'name' => $hobby,
            ]);
        }
    }
}
