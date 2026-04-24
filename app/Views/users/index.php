<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Users'; ?>

<div class="card">
    <div class="card-header">
        <h5><i class="bi bi-people me-2"></i>User List</h5>
        <a href="/users/create" class="btn btn-primary btn-sm" id="btn-add-user">
            <i class="bi bi-plus-lg"></i> Add User
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="empty-state">
                <i class="bi bi-people"></i>
                <p>No users found.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table" id="users-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Created On</th>
                            <th>Created By</th>
                            <th>Updated On</th>
                            <th>Updated By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $i => $user): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= esc($user['username']) ?></strong></td>
                                <td>
                                    <span class="badge-role badge-<?= esc($user['account_type']) ?>">
                                        <?= esc($user['account_type']) ?>
                                    </span>
                                </td>
                                <td><?= esc($user['created_on'] ?? '—') ?></td>
                                <td><?= esc($user['created_by'] ?? '—') ?></td>
                                <td><?= esc($user['updated_on'] ?? '—') ?></td>
                                <td><?= esc($user['updated_by'] ?? '—') ?></td>
                                <td>
                                    <a href="/users/edit/<?= $user['id'] ?>"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
