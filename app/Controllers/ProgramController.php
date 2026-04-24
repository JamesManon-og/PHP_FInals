<?php

namespace App\Controllers;

use App\Models\ProgramModel;

class ProgramController extends BaseController
{
    protected ProgramModel $programModel;

    public function __construct()
    {
        $this->programModel = new ProgramModel();
    }

    /**
     * List all programs.
     */
    public function index()
    {
        $data['programs'] = $this->programModel->findAll();
        return view('programs/index', $data);
    }

    /**
     * Show create program form.
     */
    public function create()
    {
        return view('programs/create');
    }

    /**
     * Store a new program.
     */
    public function store()
    {
        $rules = [
            'code'  => 'required|max_length[50]',
            'title' => 'required|max_length[255]',
            'years' => 'required|numeric|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return view('programs/create', [
                'validation' => $this->validator,
            ]);
        }

        $this->programModel->insert([
            'code'  => $this->request->getPost('code'),
            'title' => $this->request->getPost('title'),
            'years' => $this->request->getPost('years'),
        ]);

        return redirect()->to('/programs')->with('success', 'Program added successfully.');
    }

    /**
     * Show edit program form.
     */
    public function edit($id)
    {
        $program = $this->programModel->find($id);
        if (! $program) {
            return redirect()->to('/programs')->with('error', 'Program not found.');
        }

        return view('programs/edit', ['program' => $program]);
    }

    /**
     * Update a program.
     */
    public function update($id)
    {
        $program = $this->programModel->find($id);
        if (! $program) {
            return redirect()->to('/programs')->with('error', 'Program not found.');
        }

        $rules = [
            'code'  => 'required|max_length[50]',
            'title' => 'required|max_length[255]',
            'years' => 'required|numeric|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return view('programs/edit', [
                'program'    => $program,
                'validation' => $this->validator,
            ]);
        }

        $this->programModel->update($id, [
            'code'  => $this->request->getPost('code'),
            'title' => $this->request->getPost('title'),
            'years' => $this->request->getPost('years'),
        ]);

        return redirect()->to('/programs')->with('success', 'Program updated successfully.');
    }
}
