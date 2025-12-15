<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Lowongan extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lowongan')->insert([
            [
                'dept_id' => 1,
                'posisi' => 'Software Engineer',
                'quota' => 5,
                'deskripsi' => 'We are looking for a skilled Software Engineer to join our team',
            ],
            [
                'dept_id' => 2,
                'posisi' => 'Marketing Specialist',
                'quota' => 3,
                'deskripsi' => 'We are seeking a creative Marketing Specialist to enhance our brand presence',
            ]
            
        ]);
    }
}
