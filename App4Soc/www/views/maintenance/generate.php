<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">Generate Maintenance Bills</h5>
    <a href="<?= url('maintenance/bills') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= url('maintenance/bills/generate') ?>" class="needs-validation" novalidate>
    <div class="form-card">
        <h6>Billing Period</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Bill Month *</label>
                <input type="month" name="bill_month" class="form-control" value="<?= date('Y-m') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Due Date</label>
                <input type="date" name="due_date" class="form-control" value="<?= date('Y-m-d', strtotime('+10 days')) ?>">
            </div>
        </div>
    </div>

    <div class="form-card mt-3">
        <h6>Select Flats</h6>
        <div class="mb-3">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="$('.flat-checkbox').prop('checked', true)">Select All</button>
            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="$('.flat-checkbox').prop('checked', false)">Deselect All</button>
        </div>
        <div class="table-responsive" style="max-height: 400px;">
            <table class="table table-sm">
                <thead><tr><th><input type="checkbox" id="selectAllFlats"></th><th>Flat</th><th>Wing</th><th>Area</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($flats as $f): ?>
                    <tr>
                        <td><input type="checkbox" name="flat_ids[]" value="<?= $f['id'] ?>" class="flat-checkbox" checked></td>
                        <td><?= e($f['flat_number']) ?></td>
                        <td><?= e($f['wing_name'] ?? '-') ?></td>
                        <td><?= number_format($f['built_up_area']) ?> sq.ft</td>
                        <td><?= statusBadge($f['occupancy_status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-gear"></i> Generate Bills</button>
    </div>
</form>

<script>
$('#selectAllFlats').on('change', function() { $('.flat-checkbox').prop('checked', this.checked); });
</script>
