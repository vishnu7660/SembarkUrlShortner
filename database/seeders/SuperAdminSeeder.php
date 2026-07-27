<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = DB::table('roles')
            ->where('name', RoleEnum::SUPER_ADMIN)
            ->first();

        DB::insert(
            'INSERT INTO users
            (name, email, password, role_id, company_id, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
            [
                'Super Admin',
                'superadmin@example.com',
                Hash::make('password'),
                $role->id,
                null
            ]
        );
    }
}
