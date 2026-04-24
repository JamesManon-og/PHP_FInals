<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Programs'; ?>

<div class="card">
    <div class="card-header">
        <h5><i class="bi bi-diagram-3 me-2"></i>Program List</h5>
        <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
            <a href="/programs/create" class="btn btn-primary btn-sm" id="btn-add-program">
                <i class="bi bi-plus-lg"></i> Add Program
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <?php if (empty($programs)): ?>
            <div class="empty-state">
                <i class="bi bi-diagram-3"></i>
                <p>No programs found. Add your first program to get started.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table" id="programs-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Years</th>
                            <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($programs as $i => $program): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($program['code']) ?></strong></td>
                                <td><?= esc($program['title']) ?></td>
                                <td><?= esc($program['years']) ?></td>
                                <?php if (in_array(session()->get('account_type'), ['admin', 'staff'])): ?>
                                    <td>
                                        <a href="/programs/edit/<?= $program['program_id'] ?>"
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
