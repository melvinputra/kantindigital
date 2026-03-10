<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Penjual accounts
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "Penjual $i",
                'email' => "penjual{$i}@ecanteen.com",
                'password' => bcrypt('password'),
                'role' => 'penjual',
                'stand_id' => $i,
                'balance' => 0,
            ]);
        }

        // Sample siswa account
        User::create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@ecanteen.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
            'balance' => 50000,
        ]);

        // Admin account
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@ecanteen.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'balance' => 0,
        ]);
    }
}
