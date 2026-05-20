<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Menus</h4>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createMenuModal"><i class="fas fa-plus"></i> Add New Menu</button>
</div>

<div class="card">
    <div class="card-body">
        <?php if (!empty($menus)): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Items</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menus as $menu): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($menu->title) ?></strong></td>
                                <td><?= htmlspecialchars($menu->location ?? '—') ?></td>
                                <td><?= $menu->item_count ?? 0 ?></td>
                                <td>
                                    <a href="<?= baseUrl('cms/menu-build/' . $menu->id) ?>" class="btn btn-sm btn-info"><i class="fas fa-layer-group"></i> Build</a>
                                    <a href="<?= baseUrl('cms/menu-delete/' . $menu->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this menu?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">No menus created yet.</p>
        <?php endif; ?>
    </div>
</div>

<!-- Create Menu Modal -->
<div class="modal fade" id="createMenuModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= baseUrl('cms/menu-create') ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">New Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Menu Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Location</label>
                        <select name="location" class="form-select">
                            <option value="header">Header</option>
                            <option value="footer">Footer</option>
                            <option value="sidebar">Sidebar</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create</button>
                </div>
            </form>
        </div>
    </div>
</div>
