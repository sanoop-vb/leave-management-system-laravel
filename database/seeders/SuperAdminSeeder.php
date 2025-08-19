<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $superAdmin = Role::firstOrCreate(['name' => 'superAdmin']);
        $permissions = Permission::all();
        $superAdmin->permissions()->sync($permissions);

        $superAdminUser = User::firstOrCreate([
            'email' => 'ceo@gmail.com',
            'name' => 'ceo',
            'password' => Hash::make('password'),
            'role_id' => $superAdmin->id,
            'set_password_token' => Str::random(60),
        ]);
    }
}
