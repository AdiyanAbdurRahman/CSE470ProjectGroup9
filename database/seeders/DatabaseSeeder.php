<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@bankflow.test'], [
            'name' => 'Admin',
            'phone' => '01700000000',
            'password' => 'admin12345',
            'role' => 'admin',
            'transaction_pin' => Hash::make('1234'),
        ]);

        $this->call(BillerSeeder::class);
        $this->call(OperatorSeeder::class);
    }
}