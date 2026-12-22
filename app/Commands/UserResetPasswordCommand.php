<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\CLI;

class UserResetPasswordCommand extends BaseGudangkuCommand
{
    protected $group       = 'Gudangku';
    protected $name        = 'user:reset-password';
    protected $description = 'Mereset password pengguna (Admin/Petugas) secara aman melalui terminal.';
    protected $usage       = 'user:reset-password <username_or_email> [--password <password_baru>]';
    protected $arguments   = [
        'username_or_email' => 'Username atau email akun pengguna yang akan direset password-nya.',
    ];
    protected $options     = [
        '--password' => 'Password baru minimal 6 karakter (jika tidak diisi, akan diminta interaktif).',
    ];

    public function run(array $params)
    {
        $login = trim((string) ($params[0] ?? ''));
        if ($login === '') {
            $login = trim((string) CLI::prompt('Masukkan username atau email pengguna'));
        }

        if ($login === '') {
            CLI::error('Username atau email wajib diisi.');

            return EXIT_ERROR;
        }

        $userModel = new UserModel();
        $user      = $userModel->select('users.*, roles.name as role_name')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->groupStart()
                ->where('users.username', $login)
                ->orWhere('users.email', $login)
            ->groupEnd()
            ->first();

        if (! is_array($user)) {
            CLI::error("Akun dengan username/email \"{$login}\" tidak ditemukan.");

            return EXIT_ERROR;
        }

        $newPassword = $this->readOption('password');
        if ($newPassword === null) {
            $newPassword = (string) CLI::prompt('Masukkan password baru (min. 6 karakter)');
        }

        if (strlen($newPassword) < 6) {
            CLI::error('Password baru minimal harus 6 karakter.');

            return EXIT_ERROR;
        }

        $userModel->update((int) $user['id'], [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        CLI::write("Password akun \"{$user['name']}\" (@{$user['username']}, role: {$user['role_name']}) berhasil direset.", 'green');

        return EXIT_SUCCESS;
    }
}
