<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class User extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name' => 'Admin',
                'email' => 'admin@email.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ],
            [
                'name' => 'karyawan1',
                'email' => 'karyawan1@email.com',
                'password' => bcrypt('password'),
                'role' => 'karyawan',
            ]
            ]);
    }
}
