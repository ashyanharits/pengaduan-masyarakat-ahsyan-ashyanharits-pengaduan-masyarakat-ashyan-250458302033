<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Laporan::create([
            'judul' => 'Jalan Rusak',
            'detail' => 'jalan rusak di pasar dayeuh',
            'tanggal' => Date::now(),
            'foto' => '',
            'pelapor_id' => '1',
        ]);
    }
}
