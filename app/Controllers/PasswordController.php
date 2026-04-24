<?php

namespace App\Controllers;

use App\Models\UserModel;

class PasswordController extends BaseController
{
    /**
     * Show change password form.
     */
    public function change()
    {
        return view('password/change');
    }

    /**
     * Update the current user's password.
     */
    public function update()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        $messages = [
            'confirm_password' => [
                'matches' => 'New password confirmation does not match.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('password/change', [
                'validation' => $this->validator,
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->find(session()->get('userId'));

        // Verify current password
        if (! password_verify($this->request->getPost('current_password'), $user['password'])) {
            return view('password/change', [
                'error' => 'Current password is incorrect.',
            ]);
        }

        // Update password
        $userModel->update($user['id'], [
            'password'   => password_hash($this->request->getPost('new_password'), PASSWORD_BCRYPT),
            'updated_on' => date('Y-m-d H:i:s'),
            'updated_by' => session()->get('username'),
        ]);

        return redirect()->to('/home')->with('success', 'Password changed successfully.');
    }
}
