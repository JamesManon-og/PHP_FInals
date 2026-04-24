<?php

namespace App\Controllers;

use App\Models\SubjectModel;

class SubjectController extends BaseController
{
    protected SubjectModel $subjectModel;

    public function __construct()
    {
        $this->subjectModel = new SubjectModel();
    }

    /**
     * List all subjects.
     */
    public function index()
    {
        $data['subjects'] = $this->subjectModel->findAll();
        return view('subjects/index', $data);
    }

    /**
     * Show create subject form.
     */
    public function create()
    {
        return view('subjects/create');
    }

    /**
     * Store a new subject.
     */
    public function store()
    {
        $rules = [
            'code'  => 'required|max_length[50]',
            'title' => 'required|max_length[255]',
            'unit'  => 'required|numeric|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return view('subjects/create', [
                'validation' => $this->validator,
            ]);
        }

        $this->subjectModel->insert([
            'code'  => $this->request->getPost('code'),
            'title' => $this->request->getPost('title'),
            'unit'  => $this->request->getPost('unit'),
        ]);

        return redirect()->to('/subjects')->with('success', 'Subject added successfully.');
    }

    /**
     * Show edit subject form.
     */
    public function edit($id)
    {
        $subject = $this->subjectModel->find($id);
        if (! $subject) {
            return redirect()->to('/subjects')->with('error', 'Subject not found.');
        }

        return view('subjects/edit', ['subject' => $subject]);
    }

    /**
     * Update a subject.
     */
    public function update($id)
    {
        $subject = $this->subjectModel->find($id);
        if (! $subject) {
            return redirect()->to('/subjects')->with('error', 'Subject not found.');
        }

        $rules = [
            'code'  => 'required|max_length[50]',
            'title' => 'required|max_length[255]',
            'unit'  => 'required|numeric|greater_than[0]',
        ];

        if (! $this->validate($rules)) {
            return view('subjects/edit', [
                'subject'    => $subject,
                'validation' => $this->validator,
            ]);
        }

        $this->subjectModel->update($id, [
            'code'  => $this->request->getPost('code'),
            'title' => $this->request->getPost('title'),
            'unit'  => $this->request->getPost('unit'),
        ]);

        return redirect()->to('/subjects')->with('success', 'Subject updated successfully.');
    }
}
