<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            TabelSekolahSeeder::class,
            AkunSekolahSeeder::class,
            DataDummyGuruMagangSeeder::class,
            DataDummyGuruTamuSeeder::class,
            DataDummyPesertaPklSeeder::class,
            DataDummyPesertaDidikAktifSeeder::class,
            DataDummyPesertaDidikMengulangSeeder::class,
            DataDummyPesertaDidikBerhentiSeeder::class,
            DataDummyPesertaDidikKeseluruhanSeeder::class,
            DataDummyAlumniBekerjaSeeder::class,
            Smk7Seeder::class,
            RolesPermissionsSeeder::class,
        ]);
    }
}
