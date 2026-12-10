<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Operator;

class OperatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Operator::create(['name' => 'Grameenphone']);
        Operator::create(['name' => 'Robi']);
        Operator::create(['name' => 'Banglalink']);
        Operator::create(['name' => 'Airtel']);
    }
}
