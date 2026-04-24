<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php $pageTitle = 'Dashboard'; ?>

<!-- Welcome Card -->
<div class="welcome-card">
    <h3>Welcome, <?= esc(session()->get('username')) ?>!</h3>
    <p>You are logged in to the School Management System.</p>
    <span class="badge-role">
        <i class="bi bi-shield-check"></i>
        <?= esc(session()->get('account_type')) ?>
    </span>
</div>

<!-- Dashboard Cards -->
<div class="dashboard-grid">
    <a href="/subjects" class="dash-card" id="dash-subjects">
        <div class="dash-card-icon purple">
            <i class="bi bi-book"></i>
        </div>
        <h6>Subjects</h6>
        <p>View and manage academic subjects</p>
    </a>

    <a href="/programs" class="dash-card" id="dash-programs">
        <div class="dash-card-icon blue">
            <i class="bi bi-diagram-3"></i>
        </div>
        <h6>Programs</h6>
        <p>View and manage academic programs</p>
    </a>

    <?php if (session()->get('account_type') === 'admin'): ?>
    <a href="/users" class="dash-card" id="dash-users">
        <div class="dash-card-icon emerald">
            <i class="bi bi-people"></i>
        </div>
        <h6>Users</h6>
        <p>Manage user accounts and roles</p>
    </a>
    <?php endif; ?>

    <a href="/password/change" class="dash-card" id="dash-password">
        <div class="dash-card-icon amber">
            <i class="bi bi-key"></i>
        </div>
        <h6>Change Password</h6>
        <p>Update your account password</p>
    </a>
</div>

<?= $this->endSection() ?>
