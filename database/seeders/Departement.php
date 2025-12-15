<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Departement extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('departement')->insert([
            [
                'nama' => 'Human Resources',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Finance',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'IT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Marketing',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
