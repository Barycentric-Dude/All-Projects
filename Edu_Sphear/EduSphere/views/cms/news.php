<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">News Articles</h4>
    <a href="<?= baseUrl('cms/news-create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Article</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-datatable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th>Published</th>
                    <th>Author</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($news)): ?>
                    <?php foreach ($news as $article): ?>
                        <tr>
                            <td><?= htmlspecialchars($article->title) ?></td>
                            <td><?= htmlspecialchars($article->category ?? '') ?></td>
                            <td>
                                <?php $badge = match ($article->status) {
                                    'draft' => 'warning',
                                    'published' => 'success',
                                    'archived' => 'secondary',
                                    default => 'secondary'
                                } ?>
                                <span class="badge bg-<?= $badge ?>"><?= ucfirst($article->status) ?></span>
                            </td>
                            <td>
                                <?php if (!empty($article->is_featured)): ?>
                                    <span class="badge bg-info"><i class="fas fa-star"></i> Featured</span>
                                <?php endif; ?>
                            </td>
                            <td><?= !empty($article->published_at) ? date('d M Y', strtotime($article->published_at)) : '-' ?></td>
                            <td><?= htmlspecialchars($article->author ?? '') ?></td>
                            <td>
                                <a href="<?= baseUrl('cms/news-edit/' . $article->id) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="<?= baseUrl('cms/news-delete/' . $article->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this article?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
