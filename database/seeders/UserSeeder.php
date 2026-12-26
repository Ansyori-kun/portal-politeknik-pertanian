<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Membuat akun admin awal dari kredensial ADMIN_* di .env.
     *
     * Password di-hash oleh cast "hashed" pada model User sehingga tidak
     * pernah tersimpan dalam bentuk teks biasa.
     */
    public function run(): void
    {
        $name = trim((string) config('portal.admin.name'));
        $email = trim((string) config('portal.admin.email'));
        $password = (string) config('portal.admin.password');

        $validator = Validator::make(
            ['name' => $name, 'email' => $email, 'password' => $password],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
            ]
        );

        if ($validator->fails()) {
            throw new RuntimeException(
                'Kredensial admin belum lengkap. Isi ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD (min. 8 karakter) di .env. '
                .$validator->errors()->first()
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $this->command?->info('Akun admin awal siap: '.$email);
    }
}
