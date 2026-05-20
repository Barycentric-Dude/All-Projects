<?php $title = 'Add Fiscal Year - ' . e($entity->company_name); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-calendar-plus me-2"></i>Add Fiscal Year</h4>
    <a href="/entities/fiscal-years/<?= $entity->id ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <strong><i class="bi bi-building me-2"></i><?= e($entity->company_name) ?></strong>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="/fiscal-years">
            <?= csrf_field() ?>
            <input type="hidden" name="entity_id" value="<?= $entity->id ?>">

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Fiscal Year Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. FY 2027-28">
                    <small class="text-muted">Leave blank for auto-generated name</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" value="<?= $suggestedStart ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control" value="<?= $suggestedEnd ?>" required>
                </div>
            </div>

            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                This will create <strong>12 monthly accounting periods</strong> and <strong>8 voucher sequences</strong> (JV, PV, RV, CV, PC, SV, CN, DN) for this fiscal year.
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Create Fiscal Year</button>
        </form>
    </div>
</div>
