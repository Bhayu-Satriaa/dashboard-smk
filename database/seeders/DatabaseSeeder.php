<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            TabelSekolahSeeder::class,
            AkunSekolahSeeder::class,
            DataDummyGuruMagangSeeder::class,
            DataDummyPesertaPklSeeder::class,
            DataDummyPesertaDidikAktifSeeder::class,
            DataDummyPesertaDidikMengulangSeeder::class,
            DataDummyPesertaDidikBerhentiSeeder::class,
            DataDummyPesertaDidikKeseluruhanSeeder::class,
            DataDummyAlumniBekerjaSeeder::class,
        ]);
    }
}
