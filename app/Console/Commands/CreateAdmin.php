<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {--name=} {--email=} {--role=admin}';

    protected $description = 'Buat akun admin/pengelola pertama lewat CLI (tanpa registrasi publik)';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama lengkap');
        $email = $this->option('email') ?: $this->ask('Email');
        $role = $this->option('role') === 'pengelola' ? 'pengelola' : 'admin';

        $validator = Validator::make(
            ['name' => $name, 'email' => $email],
            ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'unique:users,email']],
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $password = $this->secret('Password (min 10 karakter)');
        if (! is_string($password) || strlen($password) < 10) {
            $this->error('Password minimal 10 karakter.');
            return self::FAILURE;
        }

        $user = User::create(compact('name', 'email', 'password') + ['role' => $role]);
        ActivityLog::record('user.created', $user, ['role' => $role, 'via' => 'cli']);

        $this->info("Akun {$role} {$email} dibuat.");

        return self::SUCCESS;
    }
}
