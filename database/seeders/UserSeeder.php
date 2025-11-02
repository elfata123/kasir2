<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role_id' => Role::where('name', 'admin')->first()->id,
        ]);

        User::create([
            'name' => 'Kasir Toko',
            'username' => 'kasir',
            'password' => Hash::make('kasir123'),
            'role_id' => Role::where('name', 'kasir')->first()->id,
        ]);
    }
}
