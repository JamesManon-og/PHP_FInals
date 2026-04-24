<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Subjects'; ?>

<div class="card">
    <div class="card-header">
        <h5><i class="bi bi-book me-2"></i>Subject List</h5>
        <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
            <a href="/subjects/create" class="btn btn-primary btn-sm" id="btn-add-subject">
                <i class="bi bi-plus-lg"></i> Add Subject
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if (empty($subjects)): ?>
            <div class="empty-state">
                <i class="bi bi-book"></i>
                <p>No subjects found. Add your first subject to get started.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table" id="subjects-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Units</th>
                            <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $i => $subject): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($subject['code']) ?></strong></td>
                                <td><?= esc($subject['title']) ?></td>
                                <td><?= esc($subject['unit']) ?></td>
                                <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
                                    <td>
                                        <a href="/subjects/edit/<?= $subject['subject_id'] ?>"
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
