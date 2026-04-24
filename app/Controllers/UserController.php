<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * List all users. (Admin only — enforced by AdminFilter)
     */
    public function index()
    {
        $data['users'] = $this->userModel->findAll();
        return view('users/index', $data);
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        return view('users/create');
    }

    /**
     * Store a new user.
     */
    public function store()
    {
        $rules = [
            'username'         => 'required|min_length[3]|max_length[100]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'account_type'     => 'required|in_list[admin,staff,teacher,student]',
        ];

        $messages = [
            'password_confirm' => [
                'matches' => 'Password confirmation does not match.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return view('users/create', [
                'validation' => $this->validator,
            ]);
        }

        // Check username uniqueness
        if ($this->userModel->usernameExists($this->request->getPost('username'))) {
            return view('users/create', [
                'error' => 'Username is already taken.',
            ]);
        }

        $this->userModel->insert([
            'username'     => $this->request->getPost('username'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'account_type' => $this->request->getPost('account_type'),
            'created_on'   => date('Y-m-d H:i:s'),
            'created_by'   => session()->get('username'),
        ]);

        return redirect()->to('/users')->with('success', 'User created successfully.');
    }

    /**
     * Show edit user form.
     */
    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        return view('users/edit', ['user' => $user]);
    }

    /**
     * Update a user.
     */
    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        $rules = [
            'username'     => 'required|min_length[3]|max_length[100]',
            'account_type' => 'required|in_list[admin,staff,teacher,student]',
        ];

        if (! $this->validate($rules)) {
            return view('users/edit', [
                'user'       => $user,
                'validation' => $this->validator,
            ]);
        }

        // Check username uniqueness (exclude current user)
        if ($this->userModel->usernameExists($this->request->getPost('username'), (int) $id)) {
            return view('users/edit', [
                'user'  => $user,
                'error' => 'Username is already taken.',
            ]);
        }

        $updateData = [
            'username'     => $this->request->getPost('username'),
            'account_type' => $this->request->getPost('account_type'),
            'updated_on'   => date('Y-m-d H:i:s'),
            'updated_by'   => session()->get('username'),
        ];

        // If password is provided, update it too
        $password = $this->request->getPost('password');
        if (! empty($password)) {
            if (strlen($password) < 6) {
                return view('users/edit', [
                    'user'  => $user,
                    'error' => 'Password must be at least 6 characters.',
                ]);
            }
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);

        return redirect()->to('/users')->with('success', 'User updated successfully.');
    }
}
