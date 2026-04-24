<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramModel extends Model
{
    protected $table            = 'program';
    protected $primaryKey       = 'program_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['code', 'title', 'years'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'code'  => 'required|max_length[50]',
        'title' => 'required|max_length[255]',
        'years' => 'required|numeric|greater_than[0]',
    ];

    protected $validationMessages = [
        'code' => [
            'required' => 'Program code is required.',
        ],
        'title' => [
            'required' => 'Program title is required.',
        ],
        'years' => [
            'required'     => 'Number of years is required.',
            'numeric'      => 'Years must be a number.',
            'greater_than' => 'Years must be greater than 0.',
        ],
    ];
}
