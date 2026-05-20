<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Enquiries</h4>
    <a href="<?= baseUrl('cms/enquiries/export') ?>" class="btn btn-success"><i class="fas fa-download"></i> Export</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-datatable">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($enquiries)): ?>
                    <?php foreach ($enquiries as $enquiry): ?>
                        <tr class="<?= empty($enquiry->is_read) ? 'table-warning' : '' ?>">
                            <td><?= htmlspecialchars($enquiry->name) ?></td>
                            <td><a href="mailto:<?= htmlspecialchars($enquiry->email) ?>"><?= htmlspecialchars($enquiry->email) ?></a></td>
                            <td><?= htmlspecialchars($enquiry->phone ?? '') ?></td>
                            <td><?= htmlspecialchars($enquiry->subject ?? '') ?></td>
                            <td><?= htmlspecialchars($enquiry->type ?? '') ?></td>
                            <td><?= date('d M Y H:i', strtotime($enquiry->created_at)) ?></td>
                            <td>
                                <?php if (empty($enquiry->is_read)): ?>
                                    <span class="badge bg-warning text-dark">Unread</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Read</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= baseUrl('cms/enquiry-view/' . $enquiry->id) ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                <a href="<?= baseUrl('cms/enquiry-delete/' . $enquiry->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this enquiry?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
