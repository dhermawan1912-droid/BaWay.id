<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Panggil seeder BaWay yang baru kita buat
        $this->call(BawaySeeder::class);
    }
}