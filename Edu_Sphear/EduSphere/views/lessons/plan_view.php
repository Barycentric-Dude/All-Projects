<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= htmlspecialchars($plan->title) ?></h5>
    <div>
        <?php if (isAdmin() || (isTeacher() && $plan->created_by == $user_id)): ?>
            <a href="<?= baseUrl('lessons/plan-edit/' . $plan->id) ?>" class="btn btn-warning btn-sm">
                <i class="fas fa-edit"></i> Edit
            </a>
        <?php endif; ?>
        <a href="<?= baseUrl('lessons/plans') ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back to Plans
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Lesson Plan Details</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width:180px;" class="table-light">Title</th>
                        <td class="fw-semibold"><?= htmlspecialchars($plan->title) ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Subject</th>
                        <td><?= htmlspecialchars($plan->subject_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Class</th>
                        <td><?= htmlspecialchars($plan->class_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Chapter</th>
                        <td><?= $plan->chapter_name ? htmlspecialchars('Ch ' . $plan->chapter_number . ': ' . $plan->chapter_name) : '-' ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Planned Date</th>
                        <td><?= formatDate($plan->planned_date) ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Status</th>
                        <td>
                            <?php if ($plan->status === 'draft'): ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php elseif ($plan->status === 'published'): ?>
                                <span class="badge bg-success">Published</span>
                            <?php elseif ($plan->status === 'completed'): ?>
                                <span class="badge bg-primary">Completed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th class="table-light">Created By</th>
                        <td><?= htmlspecialchars($plan->teacher_name ?? '-') ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Created At</th>
                        <td><?= formatDateTime($plan->created_at) ?></td>
                    </tr>
                    <tr>
                        <th class="table-light">Last Updated</th>
                        <td><?= formatDateTime($plan->updated_at) ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Objectives</h6>
            </div>
            <div class="card-body">
                <?php if ($plan->objectives): ?>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($plan->objectives)) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">No objectives specified.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Activities</h6>
            </div>
            <div class="card-body">
                <?php if ($plan->activities): ?>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($plan->activities)) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">No activities specified.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Materials / Resources</h6>
            </div>
            <div class="card-body">
                <?php if ($plan->materials): ?>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($plan->materials)) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">No materials specified.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Assessment Method</h6>
            </div>
            <div class="card-body">
                <?php if ($plan->assessment_method): ?>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($plan->assessment_method)) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">No assessment method specified.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">Notes</h6>
            </div>
            <div class="card-body">
                <?php if ($plan->notes): ?>
                    <p class="mb-0"><?= nl2br(htmlspecialchars($plan->notes)) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-0">No notes added.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
