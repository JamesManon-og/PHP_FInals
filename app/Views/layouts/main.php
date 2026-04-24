<?php
// Auto-compute page title from URI if not passed from controller
if (!isset($pageTitle)) {
    $segments = service('uri')->getSegments();
    if (empty($segments) || $segments[0] === 'home') {
        $pageTitle = 'Dashboard';
    } else {
        $titles = [
            'subjects' => 'Subjects', 'programs' => 'Programs',
            'users' => 'Users', 'password' => 'Change Password',
        ];
        $pageTitle = $titles[$segments[0]] ?? ucfirst($segments[0]);
        if (isset($segments[1]) && $segments[1] === 'create') {
            $pageTitle = 'Add ' . rtrim($pageTitle, 's');
        } elseif (isset($segments[1]) && $segments[1] === 'edit') {
            $pageTitle = 'Edit ' . rtrim($pageTitle, 's');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="School Management System — Manage subjects, programs, and users.">
    <title><?= esc($pageTitle ?? 'School Management System') ?> — SMS</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="app-container">

        <!-- ===== Sidebar ===== -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <h5>SMS</h5>
                    <small>School Management</small>
                </div>
            </div>

            <nav class="sidebar-nav">
                <!-- Main -->
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Main</div>
                    <a href="/home" class="sidebar-link <?= (url_is('home*')) ? 'active' : '' ?>" id="nav-home">
                        <i class="bi bi-house"></i>
                        Dashboard
                    </a>
                </div>

                <!-- Academic -->
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Academic</div>
                    <a href="/subjects" class="sidebar-link <?= (url_is('subjects*')) ? 'active' : '' ?>" id="nav-subjects">
                        <i class="bi bi-book"></i>
                        Subjects
                    </a>
                    <a href="/programs" class="sidebar-link <?= (url_is('programs*')) ? 'active' : '' ?>" id="nav-programs">
                        <i class="bi bi-diagram-3"></i>
                        Programs
                    </a>
                </div>

                <!-- Administration (Admin Only) -->
                <?php if (session()->get('account_type') === 'admin'): ?>
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Administration</div>
                    <a href="/users" class="sidebar-link <?= (url_is('users*')) ? 'active' : '' ?>" id="nav-users">
                        <i class="bi bi-people"></i>
                        Users
                    </a>
                </div>
                <?php endif; ?>

                <!-- Account -->
                <div class="sidebar-section">
                    <div class="sidebar-section-label">Account</div>
                    <a href="/password/change" class="sidebar-link <?= (url_is('password*')) ? 'active' : '' ?>" id="nav-password">
                        <i class="bi bi-key"></i>
                        Change Password
                    </a>
                    <a href="/logout" class="sidebar-link" id="nav-logout">
                        <i class="bi bi-box-arrow-left"></i>
                        Logout
                    </a>
                </div>
            </nav>

            <!-- Sidebar Footer — User Info -->
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-avatar">
                        <?= strtoupper(substr(session()->get('username') ?? 'U', 0, 1)) ?>
                    </div>
                    <div class="sidebar-user-info">
                        <div class="name"><?= esc(session()->get('username') ?? 'User') ?></div>
                        <div class="role"><?= esc(session()->get('account_type') ?? 'Guest') ?></div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- ===== Main Content ===== -->
        <main class="main-content">
            <div class="content-header">
                <h4><?= esc($pageTitle ?? 'Dashboard') ?></h4>
            </div>

            <div class="content-body">
                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success" id="flash-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger" id="flash-error">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <!-- Page-level error (not flash) -->
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?= esc($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Page Content -->
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-dismiss flash messages after 4 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.transition = 'opacity 0.5s ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 500);
            });
        }, 4000);
    </script>
</body>
</html>
