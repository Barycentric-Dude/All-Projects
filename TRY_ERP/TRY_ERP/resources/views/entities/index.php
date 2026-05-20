<?php $title = 'Legal Entities'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-building me-2"></i>Legal Entities</h4>
    <a href="/entities/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Entity</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Company Name</th>
                        <th>Legal Name</th>
                        <th>GST</th>
                        <th>Currency</th>
                        <th>Vouchers</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entities as $e): ?>
                    <tr>
                        <td><?= $e->id ?></td>
                        <td><strong><?= e($e->company_name) ?></strong></td>
                        <td><?= e($e->legal_name) ?></td>
                        <td><?= e($e->gst_number) ?: '-' ?></td>
                        <td><?= e($e->base_currency) ?></td>
                        <td><?= $e->voucher_count ?></td>
                        <td><?= \FormatHelper::status($e->is_active ? 'ACTIVE' : 'INACTIVE') ?></td>
                        <td>
                            <a href="/entities/edit/<?= $e->id ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="/entities/delete/<?= $e->id ?>" class="d-inline" onsubmit="return confirm('Deactivate this entity?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
