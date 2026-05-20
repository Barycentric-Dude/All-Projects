<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-primary shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">My Subjects</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['assigned_subjects'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-book fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-success shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">My Students</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['total_students'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-users fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-info shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Today's Classes</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['today_classes'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-chalkboard fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-left-warning shadow h-100">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">Pending Assignments</div>
                        <div class="h5 mb-0 fw-bold"><?= $stats['pending_assignments'] ?></div>
                    </div>
                    <div class="col-auto"><i class="fas fa-tasks fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">My Classes</h6></div>
            <div class="card-body">
                <?php if (empty($stats['my_classes'])): ?>
                <p class="text-muted text-center mb-0">No classes assigned yet.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>Class</th><th>Section</th><th>Action</th></tr></thead>
                        <tbody>
                            <?php foreach ($stats['my_classes'] as $class): ?>
                            <tr>
                                <td><?= $class->name ?></td>
                                <td><?= $class->section ?? 'N/A' ?></td>
                                <td><a href="<?= baseUrl('attendance?class=' . $class->id) ?>" class="btn btn-sm btn-primary">Attendance</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold">Quick Links</h6></div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="<?= baseUrl('attendance') ?>" class="btn btn-outline-primary"><i class="fas fa-calendar-check me-2"></i>Mark Attendance</a>
                    <a href="<?= baseUrl('lessons/plans') ?>" class="btn btn-outline-success"><i class="fas fa-book-open me-2"></i>Lesson Plans</a>
                    <a href="<?= baseUrl('lessons/assignments') ?>" class="btn btn-outline-info"><i class="fas fa-tasks me-2"></i>Assignments</a>
                    <a href="<?= baseUrl('exams') ?>" class="btn btn-outline-warning"><i class="fas fa-file-alt me-2"></i>Exams</a>
                </div>
            </div>
        </div>
    </div>
</div>
