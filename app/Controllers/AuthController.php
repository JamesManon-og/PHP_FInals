<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    /**
     * Show login form.
     */
    public function login()
    {
        // If already logged in, redirect to home
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/home');
        }

        return view('auth/login');
    }

    /**
     * Process login form submission.
     */
    public function loginPost()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator,
            ]);
        }

        $userModel = new UserModel();
        $user      = $userModel->findByUsername($this->request->getPost('username'));

        if (! $user || ! password_verify($this->request->getPost('password'), $user['password'])) {
            return view('auth/login', [
                'error' => 'Invalid username or password.',
            ]);
        }

        // Set session data
        session()->set([
            'userId'       => $user['id'],
            'username'     => $user['username'],
            'account_type' => $user['account_type'],
            'isLoggedIn'   => true,
        ]);

        return redirect()->to('/home')->with('success', 'Welcome back, ' . esc($user['username']) . '!');
    }

    /**
     * Logout — clear session and redirect to login.
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }
}
