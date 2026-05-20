<?php $title = $document ? 'Edit Document' : 'Upload Document'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-cloud-upload me-2"></i><?= $title ?></h4>
    <a href="/documents" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="/documents/store" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Module <span class="text-danger">*</span></label>
                    <select name="module" class="form-select" required>
                        <option value="Voucher">Voucher</option>
                        <option value="Invoice">Invoice</option>
                        <option value="Receipt">Receipt</option>
                        <option value="Contract">Contract</option>
                        <option value="Other" selected>Other</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Reference Type</label>
                    <input type="text" name="reference_type" class="form-control" placeholder="e.g. voucher">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Reference ID</label>
                    <input type="number" name="reference_id" class="form-control" placeholder="e.g. 42">
                </div>

                <div class="col-12">
                    <label class="form-label">File <span class="text-danger">*</span></label>
                    <div class="border border-2 border-dashed rounded p-5 text-center" id="dropzone">
                        <i class="bi bi-cloud-arrow-up fs-1 text-muted"></i>
                        <p class="mt-2 mb-1 text-muted">Drag & drop a file here or click to browse</p>
                        <small class="text-muted">Allowed: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, GIF, TXT, CSV (max 10MB)</small>
                        <input type="file" name="file" id="fileInput" class="d-none" required accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.txt,.csv">
                        <div id="fileName" class="mt-2 text-success fw-semibold d-none"></div>
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-upload me-1"></i>Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('dropzone').addEventListener('click', function() {
    document.getElementById('fileInput').click();
});

document.getElementById('fileInput').addEventListener('change', function() {
    const fn = document.getElementById('fileName');
    if (this.files.length > 0) {
        fn.textContent = 'Selected: ' + this.files[0].name + ' (' + (this.files[0].size / 1024).toFixed(1) + ' KB)';
        fn.classList.remove('d-none');
    } else {
        fn.classList.add('d-none');
    }
});

document.getElementById('dropzone').addEventListener('dragover', function(e) {
    e.preventDefault();
    this.classList.add('border-primary');
});

document.getElementById('dropzone').addEventListener('dragleave', function() {
    this.classList.remove('border-primary');
});

document.getElementById('dropzone').addEventListener('drop', function(e) {
    e.preventDefault();
    this.classList.remove('border-primary');
    const input = document.getElementById('fileInput');
    input.files = e.dataTransfer.files;
    input.dispatchEvent(new Event('change'));
});
</script>
