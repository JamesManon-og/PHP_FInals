<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Edit Program'; ?>

<div class="card" style="max-width: 640px;">
    <div class="card-header">
        <h5><i class="bi bi-pencil me-2"></i>Edit Program</h5>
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

        <form action="/programs/edit/<?= $program['program_id'] ?>" method="POST" id="form-edit-program">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="code" class="form-label">Program Code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="code" name="code"
                       value="<?= esc(old('code') ?? $program['code']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Program Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                       value="<?= esc(old('title') ?? $program['title']) ?>" required>
            </div>

            <div class="mb-4">
                <label for="years" class="form-label">Number of Years <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="years" name="years"
                       value="<?= esc(old('years') ?? $program['years']) ?>" min="1" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btn-update-program">
                    <i class="bi bi-check-lg"></i> Update Program
                </button>
                <a href="/programs" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
