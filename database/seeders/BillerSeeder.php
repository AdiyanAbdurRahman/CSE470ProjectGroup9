<?php

namespace Database\Seeders;
use App\Models\Biller;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BillerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Biller::firstOrCreate(
            ['name' => 'City Electric'],
            ['type' => 'Electricity', 'sample_amount' => 1250.00]
        );

        Biller::firstOrCreate(
            ['name' => 'Metro Water'],
            ['type' => 'Water', 'sample_amount' => 480.00]
        );

        Biller::firstOrCreate(
            ['name' => 'Fast Gas'],
            ['type' => 'Gas', 'sample_amount' => 900.00]
        );

        Biller::firstOrCreate(
            ['name' => 'Net Link'],
            ['type' => 'Internet', 'sample_amount' => 1500.00]
        );
    }
}
