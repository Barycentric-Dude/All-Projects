<?php $title = 'Vendors'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-truck me-2"></i>Vendors</h4>
    <a href="/vendors/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Vendor</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col">
                <input type="text" name="search" class="form-control" placeholder="Search vendors..." value="<?= e($search ?? '') ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Vendor Name</th>
                        <th>Contact</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>GST</th>
                        <th>Group</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vendors)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No vendors found</td></tr>
                    <?php $noData = true; ?>
                    <?php else: ?>
                        <?php foreach ($vendors as $v): ?>
                        <tr>
                            <td><strong><?= e($v->vendor_code) ?></strong></td>
                            <td><?= e($v->vendor_name) ?></td>
                            <td><?= e($v->contact_person ?: '-') ?></td>
                            <td><?= e($v->email ?: '-') ?></td>
                            <td><?= e($v->phone ?: '-') ?></td>
                            <td><?= e($v->gst_number ?: '-') ?></td>
                            <td><?= e($v->group_name ?: '-') ?></td>
                            <td><?= \FormatHelper::yesno($v->is_active) ?></td>
                            <td>
                                <a href="/vendors/edit/<?= $v->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="/vendors/delete/<?= $v->id ?>" class="d-inline" onsubmit="return confirm('Delete vendor?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
