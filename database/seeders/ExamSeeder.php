<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {

            Exam::create([
                'title' => 'Exam ' . $i,
                'description' => fake()->sentence(),
                'total_marks' => 100,
            ]);
        }
    }
}