<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name'     => 'Pelamar MABU',
                'email'    => 'pelamar@mabu.id',
                'phone'    => '081234567890',
                'role'     => User::ROLE_JOBSEEKER,
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'Sego Njamoer',
                'email'    => 'perusahaan@mabu.id',
                'phone'    => '081234567891',
                'role'     => User::ROLE_EMPLOYER,
                'password' => Hash::make('password'),
            ],
            [
                'name'     => 'Admin MABU',
                'email'    => 'admin@mabu.id',
                'phone'    => '081234567892',
                'role'     => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account
            );
        }
    }
}
