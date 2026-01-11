<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class todoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $todo = [
            [
                'task' => 'belajar matematika aritmatika', 
                "is_done" => true, 
                "created_at" => now(), 
                "updated_at" => now()
            ],

            [
                'task' => 'belajar bahasa jepang', 
                "is_done" => false, 
                "created_at" => now(), 
                "updated_at" => now()
            ],
        ];

        DB::table("todo")->insert($todo);
    }
}
