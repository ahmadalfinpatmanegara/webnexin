<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdminCommand extends Command
{
    protected $signature = 'webnexin:make-admin {--reset-password}';

    protected $description = 'Buat akun admin baru atau promosikan user menjadi admin Webnexin';

    public function handle(): int
    {
        $email = $this->ask('Email admin');
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');

            return self::FAILURE;
        }
        $user = User::query()->where('email', $email)->first();
        if ($user) {
            $this->info('User ditemukan: '.$user->name);
            if ($this->option('reset-password')) {
                $password = $this->secret('Password baru');
                $confirmation = $this->secret('Konfirmasi password');
                if (strlen($password) < 8 || $password !== $confirmation) {
                    $this->error('Password minimal 8 karakter dan harus cocok.');

                    return self::FAILURE;
                } $user->password = Hash::make($password);
            }
            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
            }
            $user->is_admin = true;
            $user->save();
            $this->info('Akses admin berhasil diberikan.');

            return self::SUCCESS;
        }
        $name = trim($this->ask('Nama admin'));
        if ($name === '') {
            $this->error('Nama wajib diisi.');

            return self::FAILURE;
        }
        $password = $this->secret('Password');
        $confirmation = $this->secret('Konfirmasi password');
        if (strlen($password) < 8 || $password !== $confirmation) {
            $this->error('Password minimal 8 karakter dan harus cocok.');

            return self::FAILURE;
        }
        $user = User::query()->create(['name' => $name, 'email' => $email, 'password' => Hash::make($password)]);
        $user->email_verified_at = now();
        $user->is_admin = true;
        $user->save();
        $this->info('Akun admin berhasil dibuat.');

        return self::SUCCESS;
    }
}
