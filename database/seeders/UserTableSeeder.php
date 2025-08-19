<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // User::create([
        //     'name'=>'manager',
        //     'email'=>'manager@gmail.com',
        //     'password' => bcrypt('password'),
        //     'user_type'=>'admin'
        // ]);
        User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'password' => bcrypt('password'),
            'user_type' => 'user',
        ]);
    }
}
