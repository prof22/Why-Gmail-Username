<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 10000000; $i++) {
            DB::table('users')->insert([
                'username' => 'user' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
