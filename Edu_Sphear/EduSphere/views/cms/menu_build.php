<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Build Menu: <?= htmlspecialchars($menu->title ?? '') ?></h4>
    <a href="<?= baseUrl('cms/menus') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Menus</a>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Menu Items</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($menu_items)): ?>
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th style="width:40px;">#</th>
                                <th>Title</th>
                                <th>URL / Page</th>
                                <th>Target</th>
                                <th style="width:120px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="menuSortable">
                            <?php foreach ($menu_items as $item): ?>
                                <tr data-id="<?= $item->id ?>">
                                    <td class="text-muted"><?= $item->sort_order ?? $loop->iteration ?? '' ?></td>
                                    <td>
                                        <?= str_repeat('— ', $item->depth ?? 0) ?><?= htmlspecialchars($item->title) ?>
                                        <?php if (!empty($item->icon)): ?>
                                            <i class="fas fa-<?= htmlspecialchars($item->icon) ?>"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($item->page_id)): ?>
                                            <span class="text-muted">[Internal Page]</span>
                                        <?php else: ?>
                                            <small class="text-muted"><?= htmlspecialchars($item->url ?? '') ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $item->target === '_blank' ? '<span class="badge bg-info">New Tab</span>' : '—' ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-warning edit-item" data-id="<?= $item->id ?>"><i class="fas fa-edit"></i></button>
                                        <a href="<?= baseUrl('cms/menu-item-delete/' . $item->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this item?')"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted mb-0">No items in this menu yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Add Item</h5>
            </div>
            <div class="card-body">
                <form action="<?= baseUrl('cms/menu-item-create/' . $menu->id) ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">URL</label>
                        <input type="text" name="url" class="form-control" placeholder="https:// or /path">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Linked Page</label>
                        <select name="page_id" class="form-select">
                            <option value="">— External URL —</option>
                            <?php if (!empty($pages)): ?>
                                <?php foreach ($pages as $p): ?>
                                    <option value="<?= $p->id ?>"><?= htmlspecialchars($p->title) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Parent Item</label>
                        <select name="parent_id" class="form-select">
                            <option value="">— None (Top Level) —</option>
                            <?php if (!empty($menu_items)): ?>
                                <?php foreach ($menu_items as $item): ?>
                                    <option value="<?= $item->id ?>"><?= htmlspecialchars($item->title) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Target</label>
                                <select name="target" class="form-select">
                                    <option value="_self">Same Tab</option>
                                    <option value="_blank">New Tab</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Icon (Font Awesome)</label>
                                <input type="text" name="icon" class="form-control" placeholder="e.g. home">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Add Item</button>
                </form>
            </div>
        </div>
    </div>
</div>
