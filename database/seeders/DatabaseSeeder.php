<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if ($email === null && $password === null) {
            $this->command?->warn('ADMIN_EMAIL and ADMIN_PASSWORD are unset; no administrator account was created.');
            return;
        }

        if (!$email || !$password || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($password) < 12) {
            throw new RuntimeException('Set a valid ADMIN_EMAIL and an ADMIN_PASSWORD of at least 12 characters.');
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Administrator'),
                'nama_lengkap' => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make($password),
                'role' => 'Admin',
                'status_verifikasi' => 'Disetujui',
            ]
        );

        $this->command?->info('Administrator account configured.');
    }
}
