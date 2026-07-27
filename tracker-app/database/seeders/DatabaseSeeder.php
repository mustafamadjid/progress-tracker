<?php

namespace Database\Seeders;

use Database\Seeders\DevOps\DevOpsLearningPathSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DevOpsLearningPathSeeder::class);
    }
}