<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Edit Subject'; ?>

<div class="card" style="max-width: 640px;">
    <div class="card-header">
        <h5><i class="bi bi-pencil me-2"></i>Edit Subject</h5>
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

        <form action="/subjects/edit/<?= $subject['subject_id'] ?>" method="POST" id="form-edit-subject">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="code" class="form-label">Subject Code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="code" name="code"
                       value="<?= esc(old('code') ?? $subject['code']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Subject Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                       value="<?= esc(old('title') ?? $subject['title']) ?>" required>
            </div>

            <div class="mb-4">
                <label for="unit" class="form-label">Units <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="unit" name="unit"
                       value="<?= esc(old('unit') ?? $subject['unit']) ?>" min="1" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btn-update-subject">
                    <i class="bi bi-check-lg"></i> Update Subject
                </button>
                <a href="/subjects" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
