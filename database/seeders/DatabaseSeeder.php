<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Foto;
use App\Models\Album;
use App\Models\User;
use Illuminate\Support\Facades\DB; 

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('foto')->delete();
        DB::table('album')->delete();
        DB::table('users')->delete();

        $this->call([
            UserSeeder::class,
        ]);
        $this->call([
            AlbumSeeder::class,
        ]);
        $this->call([
            FotoSeeder::class,
        ]);
    }
}