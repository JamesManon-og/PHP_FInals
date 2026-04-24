<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'username', 'password', 'account_type',
        'created_on', 'created_by', 'updated_on', 'updated_by'
    ];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'username'     => 'required|min_length[3]|max_length[100]',
        'account_type' => 'required|in_list[admin,staff,teacher,student]',
    ];

    protected $validationMessages = [
        'username' => [
            'required'   => 'Username is required.',
            'is_unique'  => 'This username is already taken.',
            'min_length' => 'Username must be at least 3 characters.',
        ],
        'account_type' => [
            'in_list' => 'Account type must be admin, staff, teacher, or student.',
        ],
    ];

    /**
     * Find a user by username.
     */
    public function findByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Check if a username exists (optionally excluding a user ID).
     */
    public function usernameExists(string $username, ?int $excludeId = null): bool
    {
        $builder = $this->where('username', $username);
        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}
