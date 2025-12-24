<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'=>'Admin',
            'email'=>'admin@mail.com',
            'password'=>bcrypt('admin123'),
            'role'=>'admin'
          ]);
          
          User::create([
            'name' => 'User',
            'email' => 'user@smartflood.com',
            'password' => bcrypt('user123'),
            'role' => 'user'
          ]);
    }
}
