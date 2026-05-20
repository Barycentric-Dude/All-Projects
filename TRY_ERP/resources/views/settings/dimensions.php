<?php $title = 'Dimensions'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-layers me-2"></i>Dimensions</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newDimensionModal">
        <i class="bi bi-plus-lg me-1"></i>New Dimension
    </button>
</div>

<div class="row g-3">
    <?php foreach ($dimensions as $d): ?>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><?= e($d->name) ?> <small class="text-muted">(<?= e($d->code) ?>)</small></span>
                <span class="badge bg-secondary"><?= $d->value_count ?> values</span>
            </div>
            <div class="card-body">
                <button type="button" class="btn btn-sm btn-outline-success" onclick="addValue(<?= $d->id ?>, '<?= e($d->name) ?>')">
                    <i class="bi bi-plus-lg"></i> Add Value
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- New Dimension Modal -->
<div class="modal fade" id="newDimensionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="/dimensions">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create_dimension">
                <div class="modal-header">
                    <h5 class="modal-title">New Dimension</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Code <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function addValue(dimId, dimName) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/dimensions';
    form.innerHTML = `
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="create_value">
        <input type="hidden" name="dimension_id" value="${dimId}">
        <div class="mb-2">
            <label class="form-label">Value Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control form-control-sm" required>
        </div>
        <div class="mb-2">
            <label class="form-label">Code <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control form-control-sm" required>
        </div>
        <button type="submit" class="btn btn-success btn-sm">Save</button>
    `;

    const w = window.open('', '_blank', 'width=400,height=300');
    if (w) {
        w.document.write('<h5>Add Value to ' + dimName + '</h5>');
        w.document.write(form.outerHTML);
    }
}
</script>
