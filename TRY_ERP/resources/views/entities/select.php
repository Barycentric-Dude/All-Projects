<?php $title = 'Select Entity'; ?>
<div class="card shadow-sm border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <i class="bi bi-building text-primary" style="font-size: 3rem;"></i>
            <h4 class="mt-2 fw-bold">Select Legal Entity</h4>
            <p class="text-muted">Choose a company to work with</p>
        </div>
        <form method="POST" action="/entities/select">
            <?= csrf_field() ?>
            <div class="mb-3">
                <select name="entity_id" class="form-select form-select-lg" required>
                    <option value="">-- Select Entity --</option>
                    <?php foreach ($entities as $entity): ?>
                        <option value="<?= $entity->id ?>"><?= e($entity->company_name) ?> (<?= e($entity->base_currency) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">Continue</button>
        </form>
    </div>
</div>
