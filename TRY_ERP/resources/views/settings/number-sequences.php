<?php $title = 'Number Sequences'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-sort-numeric-up me-2"></i>Number Sequences</h4>
    <a href="/settings/number-sequences/create" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Sequence</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Voucher Type</th>
                        <th>FY</th>
                        <th>Prefix</th>
                        <th>Format</th>
                        <th>Next #</th>
                        <th>Padding</th>
                        <th>Reset</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sequences)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No sequences defined.</td></tr>
                    <?php else: ?>
                    <?php foreach ($sequences as $s): ?>
                    <tr>
                        <td><span class="badge bg-primary"><?= e($s->short_name) ?></span> <?= e($s->voucher_type_name) ?></td>
                        <td><?= e($s->fiscal_year_name) ?></td>
                        <td><code><?= e($s->prefix) ?></code></td>
                        <td><code><?= e($s->format) ?></code></td>
                        <td class="fw-bold"><?= $s->last_number + 1 ?></td>
                        <td><?= $s->padding_length ?> digits</td>
                        <td><?= ucfirst(strtolower($s->reset_period)) ?></td>
                        <td><?= $s->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-center">
                            <a href="/settings/number-sequences/edit/<?= $s->id ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<p class="text-muted small mt-3">
    <i class="bi bi-info-circle me-1"></i>
    Format tokens: <code>{PREFIX}</code> <code>{NUMBER}</code> <code>{SUFFIX}</code>
    — e.g. <code>{PREFIX}{NUMBER}{SUFFIX}</code> → <code>JV-26-0001</code>
</p>
