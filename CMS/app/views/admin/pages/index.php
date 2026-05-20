<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pages</h4>
            <p class="text-muted mb-0">Manage website pages</p>
        </div>
        <a href="<?= BASE_URL ?>admin/pages/create" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Add Page
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Author</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $page): ?>
                        <tr>
                            <td class="fw-medium"><?= htmlspecialchars($page['title']) ?></td>
                            <td class="text-muted small">/<?= htmlspecialchars($page['slug']) ?></td>
                            <td>
                                <span class="badge bg-<?= $page['status'] === 'published' ? 'success' : ($page['status'] === 'draft' ? 'warning' : 'secondary') ?> bg-opacity-10 text-<?= $page['status'] === 'published' ? 'success' : ($page['status'] === 'draft' ? 'warning' : 'secondary') ?>">
                                    <?= ucfirst($page['status']) ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?= htmlspecialchars($page['author_first'] ?: $page['author_name']) ?></td>
                            <td class="text-muted small"><?= date('M d, Y H:i', strtotime($page['updated_at'])) ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?= BASE_URL ?>admin/pages/edit/<?= $page['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= BASE_URL ?>admin/pages/builder/<?= $page['id'] ?>" class="btn btn-sm btn-outline-info" title="Open Page Builder">
                                        <i class="bi bi-layout-text-window"></i>
                                    </a>
                                    <form method="post" action="<?= BASE_URL ?>admin/pages/delete/<?= $page['id'] ?>" class="d-inline" onsubmit="return confirm('Delete this page?')">
                                        <?= Security::csrfField() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($pages)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No pages yet. <a href="<?= BASE_URL ?>admin/pages/create">Create your first page</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
