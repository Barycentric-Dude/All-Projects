<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Report Center</h5>
</div>

<p class="text-muted mb-4">Select a report type to generate. Choose your preferred output format.</p>

<div class="row g-4">
    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-users fa-3x text-primary"></i>
                </div>
                <h5 class="card-title">Student List</h5>
                <p class="card-text text-muted small">Generate a complete list of students with filters for class and status.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('reports/student-list?format=html') ?>" class="btn btn-outline-primary"><i class="fas fa-globe me-1"></i>HTML</a>
                    <a href="<?= baseUrl('reports/student-list?format=csv') ?>" class="btn btn-outline-success"><i class="fas fa-file-excel me-1"></i>Excel</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-money-bill-wave fa-3x text-success"></i>
                </div>
                <h5 class="card-title">Fee Report</h5>
                <p class="card-text text-muted small">View fee collection reports with date range and class filters.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('reports/fee-report?format=html') ?>" class="btn btn-outline-primary"><i class="fas fa-globe me-1"></i>HTML</a>
                    <a href="<?= baseUrl('reports/fee-report?format=csv') ?>" class="btn btn-outline-success"><i class="fas fa-file-excel me-1"></i>Excel</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-calendar-check fa-3x text-info"></i>
                </div>
                <h5 class="card-title">Attendance Report</h5>
                <p class="card-text text-muted small">Attendance summary with filters for class and date range.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('reports/attendance-report?format=html') ?>" class="btn btn-outline-primary"><i class="fas fa-globe me-1"></i>HTML</a>
                    <a href="<?= baseUrl('reports/attendance-report?format=csv') ?>" class="btn btn-outline-success"><i class="fas fa-file-excel me-1"></i>Excel</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-file-alt fa-3x text-warning"></i>
                </div>
                <h5 class="card-title">Exam Report</h5>
                <p class="card-text text-muted small">Exam-wise student results with marks, percentages and grades.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('exams') ?>" class="btn btn-outline-primary"><i class="fas fa-arrow-right me-1"></i>Select Exam</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-chalkboard-teacher fa-3x text-secondary"></i>
                </div>
                <h5 class="card-title">Teacher List</h5>
                <p class="card-text text-muted small">Complete list of teachers with their assigned classes and subjects.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('reports/teacher-report?format=html') ?>" class="btn btn-outline-primary"><i class="fas fa-globe me-1"></i>HTML</a>
                    <a href="<?= baseUrl('reports/teacher-report?format=csv') ?>" class="btn btn-outline-success"><i class="fas fa-file-excel me-1"></i>Excel</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-school fa-3x text-danger"></i>
                </div>
                <h5 class="card-title">Class Report</h5>
                <p class="card-text text-muted small">Class-wise summary with student list, attendance and fee details.</p>
                <div class="btn-group btn-group-sm">
                    <a href="<?= baseUrl('classes') ?>" class="btn btn-outline-primary"><i class="fas fa-arrow-right me-1"></i>Select Class</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-id-card fa-3x" style="color:#20c997;"></i>
                </div>
                <h5 class="card-title">ID Card</h5>
                <p class="card-text text-muted small">Generate student ID cards with photo, details and QR code.</p>
                <a href="<?= baseUrl('students') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-right me-1"></i>Select Student</a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-scroll fa-3x" style="color:#6f42c1;"></i>
                </div>
                <h5 class="card-title">Certificates</h5>
                <p class="card-text text-muted small">Generate TC, Character, Bonafide and Transfer certificates.</p>
                <a href="<?= baseUrl('students') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-right me-1"></i>Select Student</a>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card shadow h-100 report-card">
            <div class="card-body text-center p-4">
                <div class="report-icon mb-3">
                    <i class="fas fa-file-pdf fa-3x text-danger"></i>
                </div>
                <h5 class="card-title">Report Card</h5>
                <p class="card-text text-muted small">Print-ready report cards with subject-wise marks and grades.</p>
                <a href="<?= baseUrl('exams') ?>" class="btn btn-outline-primary btn-sm"><i class="fas fa-arrow-right me-1"></i>Select Exam</a>
            </div>
        </div>
    </div>
</div>

<style>
.report-card { transition: transform .2s, box-shadow .2s; cursor: default; }
.report-card:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important; }
.report-icon { transition: transform .2s; }
.report-card:hover .report-icon { transform: scale(1.1); }
</style>
