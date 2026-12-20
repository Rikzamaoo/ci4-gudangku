<?php

namespace App\Controllers;

use App\Libraries\InventoryConstants;
use App\Models\RoleModel;
use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;
    protected RoleModel $roleModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->roleModel = new RoleModel();
    }

    public function index()
    {
        $search       = $this->request->getGet('search');
        $roleFilter   = $this->request->getGet('role');
        $statusFilter = $this->request->getGet('status');

        $users = $this->userModel->getUsersWithFilters(
            $search !== null ? (string) $search : null,
            $roleFilter !== null ? (string) $roleFilter : null,
            $statusFilter !== null ? (string) $statusFilter : null
        );

        return view('users/index', [
            'title'         => 'Manajemen User',
            'subtitle'      => 'Kelola akun Administrator dan Petugas Gudang beserta hak aksesnya',
            'breadcrumbs'   => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Manajemen User'],
            ],
            'users'         => $users,
            'pager'         => $this->userModel->pager,
            'roles'         => $this->roleModel->findAll(),
            'search'        => $search,
            'role_filter'   => $roleFilter,
            'status_filter' => $statusFilter,
            'admin_count'   => $this->userModel->countActiveAdmins(),
        ]);
    }

    public function show(int $id)
    {
        $user = $this->userModel->findWithRole($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('users/show', [
            'title'       => 'Detail Pengguna',
            'subtitle'    => 'Informasi akun, role akses, dan status keaktifan pengguna',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Manajemen User', 'url' => site_url('/users')],
                ['label' => $user['name']],
            ],
            'user'        => $user,
            'admin_count' => $this->userModel->countActiveAdmins(),
        ]);
    }

    public function new()
    {
        return view('users/form', [
            'title'       => 'Tambah Pengguna',
            'subtitle'    => 'Buat akun baru untuk Administrator atau Petugas Gudang',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Manajemen User', 'url' => site_url('/users')],
                ['label' => 'Tambah Pengguna'],
            ],
            'user'        => null,
            'roles'       => $this->roleModel->findAll(),
        ]);
    }

    public function create()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'username'         => 'required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'            => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'role_id'          => 'required|is_natural_no_zero|is_not_unique[roles.id]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        $messages = [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'username' => [
                'required'  => 'Username wajib diisi.',
                'is_unique' => 'Username sudah digunakan oleh akun lain.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email sudah terdaftar di sistem.',
            ],
            'role_id' => [
                'required'       => 'Role pengguna wajib dipilih.',
                'is_not_unique'  => 'Role yang dipilih tidak valid.',
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'name'          => trim((string) $this->request->getPost('name')),
            'username'      => trim((string) $this->request->getPost('username')),
            'email'         => trim((string) $this->request->getPost('email')),
            'role_id'       => (int) $this->request->getPost('role_id'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active'     => $this->request->getPost('is_active') ? InventoryConstants::STATUS_ACTIVE : InventoryConstants::STATUS_INACTIVE,
        ]);

        return redirect()->to('/users')->with('success', 'Akun pengguna baru berhasil dibuat.');
    }

    public function edit(int $id)
    {
        $user = $this->userModel->findWithRole($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('users/form', [
            'title'       => 'Edit Pengguna',
            'subtitle'    => 'Perbarui profil, role akses, atau reset password pengguna',
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => site_url('/dashboard')],
                ['label' => 'Manajemen User', 'url' => site_url('/users')],
                ['label' => 'Edit Pengguna'],
            ],
            'user'        => $user,
            'roles'       => $this->roleModel->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $existing = $this->userModel->findWithRole($id);
        if (! $existing) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'username' => "required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]",
            'email'    => "required|valid_email|max_length[100]|is_unique[users.email,id,{$id}]",
            'role_id'  => 'required|is_natural_no_zero|is_not_unique[roles.id]',
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $rules['password']         = 'min_length[6]|max_length[100]';
            $rules['password_confirm'] = 'required|matches[password]';
        }

        $messages = [
            'username' => [
                'is_unique' => 'Username sudah digunakan oleh akun lain.',
            ],
            'email' => [
                'is_unique'   => 'Email sudah digunakan oleh akun lain.',
                'valid_email' => 'Format email tidak valid.',
            ],
            'password' => [
                'min_length' => 'Password baru minimal 6 karakter.',
            ],
            'password_confirm' => [
                'required' => 'Konfirmasi password wajib diisi jika mengganti password.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password baru.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $newRoleId = (int) $this->request->getPost('role_id');
        $newRole   = $this->roleModel->find($newRoleId);
        $newActive = $this->request->getPost('is_active') ? InventoryConstants::STATUS_ACTIVE : InventoryConstants::STATUS_INACTIVE;

        // Lindungi Admin aktif terakhir dari perubahan role ke non-admin atau penonaktifan
        $wasActiveAdmin = ($existing['role_name'] === InventoryConstants::ROLE_ADMIN)
            && ((int) $existing['is_active'] === InventoryConstants::STATUS_ACTIVE);
        $willRemainActiveAdmin = ($newRole && $newRole['name'] === InventoryConstants::ROLE_ADMIN)
            && ($newActive === InventoryConstants::STATUS_ACTIVE);

        if ($wasActiveAdmin && ! $willRemainActiveAdmin && $this->userModel->countActiveAdmins($id) < 1) {
            return redirect()->back()->withInput()->with(
                'error',
                'Perubahan ditolak: sistem harus memiliki minimal satu akun Admin yang aktif.'
            );
        }

        $payload = [
            'name'      => trim((string) $this->request->getPost('name')),
            'username'  => trim((string) $this->request->getPost('username')),
            'email'     => trim((string) $this->request->getPost('email')),
            'role_id'   => $newRoleId,
            'is_active' => $newActive,
        ];

        if ($password !== '') {
            $payload['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $payload);

        // Sinkronkan session bila Admin mengedit akunnya sendiri
        if ((int) session()->get('user_id') === $id && $newRole) {
            session()->set([
                'name'     => $payload['name'],
                'username' => $payload['username'],
                'role_id'  => $newRoleId,
                'role'     => $newRole['name'],
            ]);
        }

        return redirect()->to('/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggleStatus(int $id)
    {
        $user = $this->userModel->findWithRole($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $currentlyActive = (int) $user['is_active'] === InventoryConstants::STATUS_ACTIVE;
        $nextStatus      = $currentlyActive ? InventoryConstants::STATUS_INACTIVE : InventoryConstants::STATUS_ACTIVE;

        if ($currentlyActive && $user['role_name'] === InventoryConstants::ROLE_ADMIN) {
            if ($this->userModel->countActiveAdmins($id) < 1) {
                return redirect()->to('/users')->with(
                    'error',
                    'Penonaktifan ditolak: Admin aktif terakhir tidak boleh dinonaktifkan.'
                );
            }
        }

        if ($currentlyActive && (int) session()->get('user_id') === $id) {
            return redirect()->to('/users')->with(
                'error',
                'Anda tidak dapat menonaktifkan akun yang sedang Anda gunakan.'
            );
        }

        $this->userModel->update($id, ['is_active' => $nextStatus]);
        $msg = $nextStatus === InventoryConstants::STATUS_ACTIVE
            ? "Akun \"{$user['name']}\" berhasil diaktifkan."
            : "Akun \"{$user['name']}\" berhasil dinonaktifkan.";

        return redirect()->to('/users')->with('success', $msg);
    }

    public function resetPassword(int $id)
    {
        $user = $this->userModel->findWithRole($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $rules = [
            'new_password'         => 'required|min_length[6]|max_length[100]',
            'new_password_confirm' => 'required|matches[new_password]',
        ];

        $messages = [
            'new_password' => [
                'required'   => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 6 karakter.',
            ],
            'new_password_confirm' => [
                'required' => 'Konfirmasi password baru wajib diisi.',
                'matches'  => 'Konfirmasi password baru tidak cocok.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->update($id, [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/users/show/' . $id)->with('success', "Password akun \"{$user['name']}\" berhasil direset.");
    }

    public function delete(int $id)
    {
        $user = $this->userModel->findWithRole($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Data pengguna tidak ditemukan.');
        }

        if ((int) session()->get('user_id') === $id) {
            return redirect()->to('/users')->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        if ($user['role_name'] === InventoryConstants::ROLE_ADMIN && (int) $user['is_active'] === InventoryConstants::STATUS_ACTIVE) {
            if ($this->userModel->countActiveAdmins($id) < 1) {
                return redirect()->to('/users')->with('error', 'Penghapusan ditolak: Admin aktif terakhir tidak dapat dihapus.');
            }
        }

        $this->userModel->delete($id);

        return redirect()->to('/users')->with('success', "Akun \"{$user['name']}\" berhasil dihapus.");
    }
}
