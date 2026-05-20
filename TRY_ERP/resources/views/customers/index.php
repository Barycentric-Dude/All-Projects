<?php $title = 'Customers'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-people me-2"></i>Customers</h4>
    <a href="/customers/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Customer</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2">
            <div class="col">
                <input type="text" name="search" class="form-control" placeholder="Search customers..." value="<?= e($search ?? '') ?>">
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
                        <th>Customer Name</th>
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
                    <?php if (empty($customers)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No customers found</td></tr>
                    <?php $noData = true; ?>
                    <?php else: ?>
                        <?php foreach ($customers as $c): ?>
                        <tr>
                            <td><strong><?= e($c->customer_code) ?></strong></td>
                            <td><?= e($c->customer_name) ?></td>
                            <td><?= e($c->contact_person ?: '-') ?></td>
                            <td><?= e($c->email ?: '-') ?></td>
                            <td><?= e($c->phone ?: '-') ?></td>
                            <td><?= e($c->gst_number ?: '-') ?></td>
                            <td><?= e($c->group_name ?: '-') ?></td>
                            <td><?= \FormatHelper::yesno($c->is_active) ?></td>
                            <td>
                                <a href="/customers/edit/<?= $c->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="/customers/delete/<?= $c->id ?>" class="d-inline" onsubmit="return confirm('Delete customer?')">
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
