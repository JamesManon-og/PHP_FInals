<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Add Subject'; ?>

<div class="card" style="max-width: 640px;">
    <div class="card-header">
        <h5><i class="bi bi-plus-circle me-2"></i>New Subject</h5>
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

        <form action="/subjects/create" method="POST" id="form-add-subject">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="code" class="form-label">Subject Code <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="code" name="code"
                       value="<?= esc(old('code') ?? '') ?>" placeholder="e.g. CS101" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Subject Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title"
                       value="<?= esc(old('title') ?? '') ?>" placeholder="e.g. Introduction to Computing" required>
            </div>

            <div class="mb-4">
                <label for="unit" class="form-label">Units <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="unit" name="unit"
                       value="<?= esc(old('unit') ?? '') ?>" placeholder="e.g. 3" min="1" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary" id="btn-save-subject">
                    <i class="bi bi-check-lg"></i> Save Subject
                </button>
                <a href="/subjects" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
