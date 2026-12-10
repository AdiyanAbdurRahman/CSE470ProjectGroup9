<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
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

        // F08: Test agent for cash-out
        $agent = User::updateOrCreate(['email' => 'agent@bankflow.test'], [
            'name' => 'Test Agent',
            'phone' => '01800000000',
            'password' => 'agent12345',
            'role' => 'agent',
            'transaction_pin' => Hash::make('1234'),
        ]);

        Wallet::firstOrCreate(['user_id' => $agent->id], ['balance' => 0]);

        $this->call(BillerSeeder::class);
        $this->call(OperatorSeeder::class);
    }
}