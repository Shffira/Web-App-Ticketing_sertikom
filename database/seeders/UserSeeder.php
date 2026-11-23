<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        
        User::updateOrCreate(['email' => 'pelanggan@nicepark.test'], [
            'name' => 'Andi Pratama', 'password' => Hash::make('password'), 'role' => 'customer',
        ]);
    }
}
