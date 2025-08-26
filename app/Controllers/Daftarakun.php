<?php

namespace App\Controllers;

use App\Models\UserModel;

class Daftarakun extends BaseController

{
    public function daftarakun(): string
    {
        return view('home/daftarakun');
    }
    public function save()
    {
        $model = new \App\Models\AkunuserModel();
    
        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
            'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];
    
        $model->save($data);
        return redirect()->to('/masukakun')->with('success', 'Pendaftaran berhasil!');
    }
    
}