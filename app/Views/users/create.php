<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Add User'; ?>

<div class="card" style="max-width: 640px;">
    <div class="card-header">
        <h5><i class="bi bi-person-plus me-2"></i>New User</h5>
    </div>
    <div class="card-body">
        <!-- Validation Errors -->
        <?php if (isset($validation)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>
                    <?php foreach ($validation->getErrors() as $err): ?>
                        <div><?= esc($err) ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
                <?= esc($error) ?>
            </div>
        <?php endif; ?>

        <form action="/users/create" method="POST" id="form-add-user">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="username" name="username"
                       value="<?= esc(old('username') ?? '') ?>" placeholder="Enter username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Minimum 6 characters" required>
            </div>

            <div class="mb-3">
                <label for="password_confirm" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                       placeholder="Re-enter password" required>
            </div>

            <div class="mb-4">
                <label for="account_type" class="form-label">Account Type <span class="text-danger">*</span></label>
                <select class="form-select" id="account_type" name="account_type" required>
                    <option value="">Select account type...</option>
                    <option value="admin" <?= (old('account_type') === 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="staff" <?= (old('account_type') === 'staff') ? 'selected' : '' ?>>Staff</option>
                    <option value="teacher" <?= (old('account_type') === 'teacher') ? 'selected' : '' ?>>Teacher</option>
                    <option value="student" <?= (old('account_type') === 'student') ? 'selected' : '' ?>>Student</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btn-save-user">
                    <i class="bi bi-check-lg"></i> Create User
                </button>
                <a href="/users" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
