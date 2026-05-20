<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0"><?= $pageTitle ?? 'Manage Classes' ?></h5>
    <a href="<?= baseUrl('academics/class-create') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Class
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="classesTable">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Section</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Students</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($classes)): ?>
                        <?php foreach ($classes as $class): ?>
                            <tr>
                                <td><?= htmlspecialchars($class->name) ?></td>
                                <td><?= htmlspecialchars($class->section ?? '-') ?></td>
                                <td><code><?= htmlspecialchars($class->code) ?></code></td>
                                <td>
                                    <?php
                                    $catName = '-';
                                    foreach ($categories as $cat) {
                                        if ($cat->id == $class->category_id) {
                                            $catName = htmlspecialchars($cat->name);
                                            break;
                                        }
                                    }
                                    echo $catName;
                                    ?>
                                </td>
                                <td><span class="badge bg-info"><?= (int)$class->student_count ?></span></td>
                                <td><?= $class->is_active ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                                <td>
                                    <a href="<?= baseUrl('academics/class-edit/' . $class->id) ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= baseUrl('academics/subjects?class_id=' . $class->id) ?>" class="btn btn-sm btn-info" title="Subjects">
                                        <i class="fas fa-book"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger btn-delete-class" data-id="<?= $class->id ?>" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">No classes found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<form id="deleteClassForm" method="POST" style="display:none;">
    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
</form>

<script>
    $(document).ready(function () {
        $('#classesTable').DataTable({
            ordering: true,
            pageLength: 25,
            language: { search: "Search:", lengthMenu: "Show _MENU_ entries" }
        });

        $(document).on('click', '.btn-delete-class', function () {
            const id = $(this).data('id');
            if (confirm('Are you sure you want to delete this class? All associated subjects and chapters will also be deleted.')) {
                const form = $('#deleteClassForm');
                form.attr('action', '<?= baseUrl('academics/class-delete/') ?>' + id);
                form.submit();
            }
        });
    });
</script>
