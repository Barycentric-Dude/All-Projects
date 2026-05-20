<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 fw-bold"><i class="fas fa-user-shield me-2"></i>Roles</h6></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Role Name</th>
                                <th>Users</th>
                                <th>System</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $role): ?>
                            <tr class="<?= ($role->slug === 'super-admin' || $role->is_system) ? 'table-secondary' : '' ?>">
                                <td class="fw-semibold">
                                    <?= Security::sanitizeOutput($role->name) ?>
                                    <?php if ($role->slug === 'super-admin'): ?>
                                    <span class="badge bg-danger ms-1">Super</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-info rounded-pill"><?= $role->user_count ?? 0 ?></span></td>
                                <td><?= $role->is_system ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-muted"></i>' ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-permissions" data-role-id="<?= $role->id ?>" data-role-name="<?= Security::sanitizeOutput($role->name) ?>" title="Edit Permissions">
                                        <i class="fas fa-shield-alt"></i> Permissions
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow" id="permissionsCard">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold"><i class="fas fa-lock me-2"></i>Permissions</h6>
                <span class="badge bg-primary fs-6" id="selectedRoleBadge">Select a role</span>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= baseUrl('settings/roles') ?>" id="permissionsForm">
                    <?= $csrf_field ?>
                    <input type="hidden" name="role_id" id="roleIdInput" value="">

                    <div id="permissionsContainer">
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-arrow-left fa-3x mb-3 d-block"></i>
                            <p>Select a role from the left to edit its permissions.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const permissionData = <?= json_encode($permissions) ?>;
    let loadedPermissions = {};

    document.querySelectorAll('.edit-permissions').forEach(btn => {
        btn.addEventListener('click', function() {
            const roleId = this.dataset.roleId;
            const roleName = this.dataset.roleName;
            document.getElementById('roleIdInput').value = roleId;
            document.getElementById('selectedRoleBadge').textContent = roleName;
            loadPermissions(roleId);
        });
    });

    function loadPermissions(roleId) {
        const container = document.getElementById('permissionsContainer');
        container.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Loading permissions...</p></div>';

        fetch('<?= baseUrl('api/permissions?role_id=') ?>' + roleId)
            .then(r => r.json())
            .then(data => {
                loadedPermissions = data.permissions || {};
                renderPermissions(container);
            })
            .catch(() => {
                renderPermissions(container);
            });
    }

    function renderPermissions(container) {
        const modules = Object.keys(permissionData);
        if (modules.length === 0) {
            container.innerHTML = '<div class="text-center text-muted py-5"><p>No permissions defined.</p></div>';
            return;
        }

        const form = document.getElementById('permissionsForm');
        let html = '<div class="accordion" id="permAccordion">';

        modules.forEach((module, idx) => {
            const perms = permissionData[module];
            if (!perms || perms.length === 0) return;
            const expanded = idx === 0 ? 'show' : '';
            const collapsed = idx === 0 ? '' : 'collapsed';

            html += `
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button ${collapsed}" type="button" data-bs-toggle="collapse" data-bs-target="#permModule${idx}">
                        <i class="fas fa-folder me-2"></i>${module.charAt(0).toUpperCase() + module.slice(1)}
                    </button>
                </h2>
                <div id="permModule${idx}" class="accordion-collapse collapse ${expanded}" data-bs-parent="#permAccordion">
                    <div class="accordion-body">
                        <div class="mb-2">
                            <div class="form-check">
                                <input class="form-check-input select-all-module" type="checkbox" data-module="${module}" id="selectAll_${module}">
                                <label class="form-check-label fw-semibold" for="selectAll_${module}">Select All</label>
                            </div>
                        </div>
                        <div class="row g-2">`;

            perms.forEach(perm => {
                const checked = loadedPermissions[perm.id] ? 'checked' : '';
                html += `
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" value="${perm.id}" id="perm_${perm.id}" ${checked}>
                                <label class="form-check-label" for="perm_${perm.id}">${perm.name}</label>
                            </div>
                        </div>`;
            });

            html += `
                        </div>
                    </div>
                </div>
            </div>`;
        });

        html += '</div>';
        html += '<div class="mt-4"><button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Permissions</button></div>';

        container.innerHTML = html;

        document.querySelectorAll('.select-all-module').forEach(cb => {
            cb.addEventListener('change', function() {
                const module = this.dataset.module;
                const checkboxes = document.querySelectorAll(`#permAccordion .perm-checkbox`);
                let started = false;
                checkboxes.forEach(c => {
                    const parentAccordion = c.closest('.accordion-collapse');
                    if (parentAccordion && parentAccordion.querySelector(`[data-module="${module}"]`)) {
                        c.checked = this.checked;
                    } else if (!parentAccordion && !started && this.closest('.accordion-item')) {
                    }
                });
                document.querySelectorAll(`#permAccordion .accordion-collapse`).forEach(panel => {
                    if (panel.querySelector(`[data-module="${module}"]`)) {
                        panel.querySelectorAll('.perm-checkbox').forEach(c => c.checked = this.checked);
                    }
                });
            });
        });
    }
});
</script>
