<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['Admin Demo', 'admin@clientconnect.test', 'admin'],
            ['User Demo', 'user@clientconnect.test', 'user'],
            ['Support Demo', 'support@clientconnect.test', 'support'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            $user = \App\Models\User::firstOrNew(['email' => $email]);
            $user->forceFill([
                'name' => $name,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'email_verified_at' => now(),
                'role' => $role,
            ])->save();
        }
    }
}
