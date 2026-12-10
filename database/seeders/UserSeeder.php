<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Sistema ',
            'email' => 'sistema@tallerautomotrizhernandez.com',
            'password' => Hash::make('Sistema@Taller@27'),
        ]);
        DB::table('users')->insert([
            'name' => 'Lester Hernandez',
            'email' => 'lester.hernandez@tallerautomotrizhernandez.com',
            'password' => Hash::make('Lester@Taller@27'),
        ]);
        DB::table('users')->insert([
            'name' => 'Leda Hernandez',
            'email' => 'leda.hernandez@tallerautomotrizhernandez.com',
            'password' => Hash::make('Leda@Taller@27'),
        ]);
        DB::table('users')->insert([
            'name' => 'Cecilia Hernandez',
            'email' => 'cecilia.hernandez@tallerautomotrizhernandez.com',
            'password' => Hash::make('Cecilia@Taller@27'),
        ]);
    
    }
}
