<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="page-title mb-0">New Visitor Entry</h5>
    <a href="<?= url('visitors') ?>" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form method="POST" action="<?= url('visitors/store') ?>">
    <div class="form-card">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Visitor Name *</label><input type="text" name="visitor_name" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Contact No</label><input type="text" name="contact_no" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Flat to Visit</label>
                <select name="flat_id" class="form-control select2"><option value="">Select</option><?php foreach($flats as $f): ?><option value="<?=$f['id']?>"><?=e($f['wing_name']??'')?>-<?=e($f['flat_number'])?></option><?php endforeach; ?></select>
            </div>
            <div class="col-md-4"><label class="form-label">Person to Meet</label><input type="text" name="person_to_meet" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Purpose</label><input type="text" name="purpose" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Vehicle No</label><input type="text" name="vehicle_no" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Entry Time</label><input type="datetime-local" name="entry_time" class="form-control" value="<?= date('Y-m-d\TH:i') ?>"></div>
            <div class="col-md-12"><label class="form-label">Remarks</label><textarea name="remarks" class="form-control" rows="2"></textarea></div>
        </div>
    </div>
    <div class="mt-3"><button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Record Entry</button></div>
</form>
