<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class ProfileController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Show profile edit form
     */
    public function index()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/logout');
        }

        return view('profile/edit', [
            'title' => 'Profil Saya',
            'user' => $user,
        ]);
    }

    /**
     * Save profile changes
     */
    public function update()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/logout');
        }

        // Validation rules
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
            'phone' => 'permit_empty|max_length[20]',
            'address' => 'permit_empty|max_length[500]',
        ];

        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $rules['password'] = 'min_length[6]';
            $rules['password_confirm'] = 'matches[password]';
        }

        if (
            !$this->validate($rules, [
                'email' => ['is_unique' => 'Email sudah digunakan akun lain.'],
                'password_confirm' => ['matches' => 'Konfirmasi password tidak cocok.'],
            ])
        ) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ];

        if (!empty($newPassword)) {
            $data['password'] = $newPassword;
        }

        $this->userModel->skipValidation(true)->update($userId, $data);

        // Refresh session values
        session()->set('user_name', $data['name']);
        session()->set('user_email', $data['email']);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
