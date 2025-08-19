<?php

namespace Database\Seeders;

use App\Models\permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $permissions = ['request leave', 'approve leave', 'reject leave', 'user manage', 'user create', 'user list', 'leave management', 'download leave data', 'get roles'];

        foreach ($permissions as $permission) {
            permission::create(['name' => $permission]);
        }
    }
}
