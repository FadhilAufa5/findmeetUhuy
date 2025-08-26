<?php

namespace App\Controllers;

use App\Models\UserModel;

class Masukakun extends BaseController
{
    public function masukakun(): string
    {
        return view('home/masukakun');
    }

    public function prosesLogin()
{
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    $userModel = new UserModel();
    $user = $userModel->where('email', $email)->first();

    if ($user && $password === $user['password']) {
        session()->set([
            'id' => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'email' => $user['email'],
            'logged_in' => true,
        ]);

        // ✅ Arahkan ke Homepage
        return redirect()->to(base_url('Homepage'));
    } else {
        return redirect()->back()->with('error', 'Email atau password salah.');
    }
}



}
