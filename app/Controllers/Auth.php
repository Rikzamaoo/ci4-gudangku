<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $login = trim((string) $this->request->getPost('login'));
        $user  = $model->findByLogin($login);

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Kredensial tidak valid.');
        }

        $model->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate();
        session()->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'name'     => $user['name'],
            'role_id'  => $user['role_id'],
            'role'     => $user['role_name'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, '.$user['name']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout.');
    }
}