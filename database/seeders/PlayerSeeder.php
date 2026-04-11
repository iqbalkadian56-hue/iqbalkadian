<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Player::create([
            'name' => 'I Made Wirawan',
            'position' => 'Goalkeeper',
            'age' => 30,
            'nationality' => 'Indonesia',
        ]);

        \App\Models\Player::create([
            'name' => 'Victor Igbonefo',
            'position' => 'Defender',
            'age' => 38,
            'nationality' => 'Nigeria',
        ]);

        \App\Models\Player::create([
            'name' => 'Ricky Kambuaya',
            'position' => 'Midfielder',
            'age' => 27,
            'nationality' => 'Indonesia',
        ]);

        \App\Models\Player::create([
            'name' => 'Ezechiel N\'Douassel',
            'position' => 'Forward',
            'age' => 35,
            'nationality' => 'Chad',
        ]);
    }
}
