<?php

namespace Database\Seeders;

use App\Models\Beast;
use App\Models\Cage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BeastsSeeder extends Seeder
{

    public const BEASTS_TO_SEED = [
        [
            'species' => 'Monkey',
            'name' => 'Monkey №',
            'age' => 0,
            'description' => 'Description monkey'
        ],
        [
            'species' => 'Monkey',
            'name' => 'Monkey №',
            'age' => 0,
            'description' => 'Description monkey'
        ],
        [
            'species' => 'Monkey',
            'name' => 'Monkey №',
            'age' => 0,
            'description' => 'Description monkey'
        ]
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cage = Cage::first();
        foreach (self::BEASTS_TO_SEED as $k => $beast) {
            $beastNumber = ++$k;
            Beast::create([
                'cage_id' => $cage->id,
                'species' => $beast['species'],
                'name' => $beast['name'] . $beastNumber,
                'age' => random_int(1, 20),
                'description' => $beast['description'] . ' ' . $beastNumber
            ]);
        }
    }
}
