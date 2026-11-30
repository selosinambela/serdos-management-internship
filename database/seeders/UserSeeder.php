<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            throw new RuntimeException('Demo accounts may only be seeded in local or testing environments.');
        }

        $accounts = [
            ['email' => 'admin@example.test', 'nama' => 'Admin Demo', 'role' => 'Admin Keuangan', 'password_env' => 'DEMO_ADMIN_PASSWORD'],
            ['email' => 'verifikator@example.test', 'nama' => 'Verifikator Demo', 'role' => 'Verifikator', 'password_env' => 'DEMO_VERIFIER_PASSWORD'],
        ];

        $pending = [];
        foreach ($accounts as $account) {
            if (User::where('email', $account['email'])->exists()) {
                continue;
            }

            $password = env($account['password_env']);
            if (!$password && $this->command?->getInput()->isInteractive()) {
                $password = $this->command->secret('Choose a demo password (at least 12 characters) for '.$account['email']);
            }

            if (!is_string($password) || strlen($password) < 12) {
                throw new RuntimeException('Set '.$account['password_env'].' locally or enter a password of at least 12 characters when prompted.');
            }

            $pending[] = [
                'email' => $account['email'],
                'nama' => $account['nama'],
                'role_id' => Role::where('nama_role', $account['role'])->firstOrFail()->id,
                'password' => Hash::make($password),
            ];
        }

        DB::transaction(function () use ($pending) {
            foreach ($pending as $account) {
                User::firstOrCreate(['email' => $account['email']], $account);
            }
        });
    }
}
