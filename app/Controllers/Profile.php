<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = (int) session()->get('user_id');
        $user   = $this->userModel->findWithRole($userId);
        if (! $user) {
            return redirect()->to('/logout');
        }

        return view('profile/index', [
            'title'       => 'Profil Saya',
            'subtitle'    => 'Kelola informasi akun dan keamanan password Anda',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Profil Saya'],
            ],
            'user'        => $user,
        ]);
    }

    public function update()
    {
        $userId = (int) session()->get('user_id');
        $user   = $this->userModel->findWithRole($userId);
        if (! $user) {
            return redirect()->to('/logout');
        }

        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|max_length[100]|is_unique[users.email,id,{$userId}]",
        ];

        $newPassword = (string) $this->request->getPost('new_password');
        if ($newPassword !== '') {
            $rules['current_password']     = 'required';
            $rules['new_password']         = 'min_length[6]|max_length[100]';
            $rules['new_password_confirm'] = 'required|matches[new_password]';
        }

        $messages = [
            'email' => [
                'is_unique' => 'Email sudah digunakan oleh akun lain.',
            ],
            'current_password' => [
                'required' => 'Password saat ini wajib diisi untuk mengubah password.',
            ],
            'new_password' => [
                'min_length' => 'Password baru minimal 6 karakter.',
            ],
            'new_password_confirm' => [
                'required' => 'Konfirmasi password baru wajib diisi.',
                'matches'  => 'Konfirmasi password baru tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
        ];

        if ($newPassword !== '') {
            $currentPassword = (string) $this->request->getPost('current_password');
            if (! password_verify($currentPassword, (string) $user['password_hash'])) {
                return redirect()->back()->withInput()->with('errors', [
                    'current_password' => 'Password saat ini tidak sesuai.',
                ]);
            }
            $payload['password_hash'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $this->userModel->update($userId, $payload);
        session()->set('name', $payload['name']);

        return redirect()->to('/profile')->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
