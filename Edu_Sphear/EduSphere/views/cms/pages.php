<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">CMS Pages</h4>
    <a href="<?= baseUrl('cms/page-create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Page</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-datatable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th>Author</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($pages)): ?>
                    <?php foreach ($pages as $page): ?>
                        <tr>
                            <td><?= htmlspecialchars($page->title) ?></td>
                            <td><?= htmlspecialchars($page->slug) ?></td>
                            <td>
                                <?php $badge = match ($page->status) {
                                    'draft' => 'warning',
                                    'published' => 'success',
                                    'archived' => 'secondary',
                                    default => 'secondary'
                                } ?>
                                <span class="badge bg-<?= $badge ?>"><?= ucfirst($page->status) ?></span>
                            </td>
                            <td><?= htmlspecialchars($page->author ?? '') ?></td>
                            <td><?= date('d M Y', strtotime($page->created_at)) ?></td>
                            <td>
                                <a href="<?= baseUrl('cms/page-edit/' . $page->id) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="<?= baseUrl('cms/page-delete/' . $page->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this page?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
