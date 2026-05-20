<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Dashboard' ?> - <?= SITE_NAME ?></title>
    <meta name="csrf-token" content="<?= $csrf_token ?? '' ?>">
    <link rel="icon" type="image/x-icon" href="<?= assetUrl('images/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="<?= assetUrl('css/admin.css') ?>" rel="stylesheet">
    <?php if (isset($extra_css)): foreach ((array)$extra_css as $css): ?>
    <link href="<?= $css ?>" rel="stylesheet">
    <?php endforeach; endif; ?>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="<?= baseUrl('dashboard') ?>" class="text-decoration-none">
                    <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    <span class="sidebar-brand-text"><?= SITE_NAME ?></span>
                </a>
            </div>
            <div class="sidebar-user text-center py-3 border-bottom">
                <img src="<?= getAvatar($user_name, 50) ?>" alt="<?= $user_name ?>" class="rounded-circle mb-2" width="50" height="50">
                <div class="fw-semibold"><?= $user_name ?></div>
                <small class="text-muted"><?= $user_role_name ?></small>
            </div>
            <ul class="sidebar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= isRoute('dashboard') ?>" href="<?= baseUrl('dashboard') ?>">
                        <i class="fas fa-tachometer-alt"></i><span>Dashboard</span>
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('admissions') ?>" href="#admissions" data-bs-toggle="collapse">
                        <i class="fas fa-user-plus"></i><span>Admissions</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('admissions', 'show') ?>" id="admissions">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('admissions/new') ?>">New Application</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('admissions/pending') ?>">Pending</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('admissions/approved') ?>">Approved</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('admissions/all') ?>">All Applications</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('students') ?>" href="#students" data-bs-toggle="collapse">
                        <i class="fas fa-user-graduate"></i><span>Students</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('students', 'show') ?>" id="students">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('students') ?>">All Students</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('students/add') ?>">Add New</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('students/promotions') ?>">Promotions</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('students/alumni') ?>">Alumni</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('teachers') ?>" href="#teachers" data-bs-toggle="collapse">
                        <i class="fas fa-chalkboard-teacher"></i><span>Teachers</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('teachers', 'show') ?>" id="teachers">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('teachers') ?>">All Teachers</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('teachers/add') ?>">Add Teacher</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('teachers/allocate') ?>">Subject Allocation</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('academics') ?>" href="#academics" data-bs-toggle="collapse">
                        <i class="fas fa-book"></i><span>Academics</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('academics', 'show') ?>" id="academics">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('academics/classes') ?>">Classes</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('academics/subjects') ?>">Subjects</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('academics/timetable') ?>">Timetable</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('academics/calendar') ?>">Calendar</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('attendance') ?>" href="<?= baseUrl('attendance') ?>">
                        <i class="fas fa-calendar-check"></i><span>Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('fees') ?>" href="#fees" data-bs-toggle="collapse">
                        <i class="fas fa-money-bill-wave"></i><span>Fees</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('fees', 'show') ?>" id="fees">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('fees/structure') ?>">Fee Structure</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('fees/collections') ?>">Collections</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('fees/reports') ?>">Reports</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('exams') ?>" href="#exams" data-bs-toggle="collapse">
                        <i class="fas fa-file-alt"></i><span>Exams</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('exams', 'show') ?>" id="exams">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('exams') ?>">All Exams</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('exams/schedule') ?>">Schedule</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('exams/results') ?>">Results</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('exams/question-bank') ?>">Question Bank</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('lessons') ?>" href="#lessons" data-bs-toggle="collapse">
                        <i class="fas fa-chalkboard"></i><span>Lessons</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('lessons', 'show') ?>" id="lessons">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('lessons/plans') ?>">Lesson Plans</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('lessons/materials') ?>">Materials</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('lessons/assignments') ?>">Assignments</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('communications') ?>" href="#communications" data-bs-toggle="collapse">
                        <i class="fas fa-comments"></i><span>Communication</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('communications', 'show') ?>" id="communications">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('communications/messages') ?>">Messages</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('communications/notifications') ?>">Notifications</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('communications/announcements') ?>">Announcements</a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('reports') ?>" href="<?= baseUrl('reports') ?>">
                        <i class="fas fa-chart-bar"></i><span>Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('cms') ?>" href="#cms" data-bs-toggle="collapse">
                        <i class="fas fa-globe"></i><span>CMS</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('cms', 'show') ?>" id="cms">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('cms/pages') ?>">Pages</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('cms/menus') ?>">Menus</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('cms/news') ?>">News</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('cms/events') ?>">Events</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('cms/gallery') ?>">Gallery</a></li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>
                <?php if (isAdmin() || isStaff()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('settings') ?>" href="#settings" data-bs-toggle="collapse">
                        <i class="fas fa-cog"></i><span>Settings</span><i class="fas fa-chevron-down ms-auto"></i>
                    </a>
                    <div class="collapse <?= isActive('settings', 'show') ?>" id="settings">
                        <ul class="nav flex-column ms-3">
                            <?php if (isAdmin()): ?>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/general') ?>">General</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/academic') ?>">Academic</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/smtp') ?>">SMTP</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/payment') ?>">Payment</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/roles') ?>">Roles & Permissions</a></li>
                            <?php endif; ?>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/backup') ?>">Backup</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?= baseUrl('settings/audit') ?>">Audit Logs</a></li>
                        </ul>
                    </div>
                </li>
                <?php endif; ?>
            </ul>
        </div>
        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
                <div class="container-fluid">
                    <button class="btn btn-link" id="sidebarToggle"><i class="fas fa-bars fa-lg"></i></button>
                    <span class="navbar-text fw-semibold"><?= $page_title ?? 'Dashboard' ?></span>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="#" id="notifDropdown" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                <span class="badge bg-danger rounded-pill notif-badge">0</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end notif-dropdown">
                                <h6 class="dropdown-header">Notifications</h6>
                                <div class="notif-list text-center text-muted py-3">No notifications</div>
                            </div>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <img src="<?= getAvatar($user_name, 32) ?>" class="rounded-circle me-1" width="32" height="32">
                                <?= $user_name ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= baseUrl('profile') ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item" href="<?= baseUrl('change-password') ?>"><i class="fas fa-key me-2"></i>Change Password</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="<?= baseUrl('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
            <div class="container-fluid px-4 py-3">
                <div id="flash-messages"><?php displayFlash(); ?></div>
