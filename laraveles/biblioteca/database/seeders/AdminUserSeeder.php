<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $name = config('admin.name') ?: env('ADMIN_NAME');
        $email = config('admin.email') ?: env('ADMIN_EMAIL');
        $password = config('admin.password') ?: env('ADMIN_PASSWORD');

        if (! $name || ! $email || ! $password) {
            throw new RuntimeException('Faltan ADMIN_NAME, ADMIN_EMAIL o ADMIN_PASSWORD en el archivo .env.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => 'admin',
            ]
        );
    }
}
