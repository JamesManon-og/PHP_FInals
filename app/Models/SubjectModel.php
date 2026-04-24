<?php

namespace App\Models;

use CodeIgniter\Model;

class SubjectModel extends Model
{
    protected $table            = 'subject';
    protected $primaryKey       = 'subject_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['code', 'title', 'unit'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'code'  => 'required|max_length[50]',
        'title' => 'required|max_length[255]',
        'unit'  => 'required|numeric|greater_than[0]',
    ];

    protected $validationMessages = [
        'code' => [
            'required' => 'Subject code is required.',
        ],
        'title' => [
            'required' => 'Subject title is required.',
        ],
        'unit' => [
            'required'     => 'Unit is required.',
            'numeric'      => 'Unit must be a number.',
            'greater_than' => 'Unit must be greater than 0.',
        ],
    ];
}
