<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Events</h4>
    <a href="<?= baseUrl('cms/event-create') ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Event</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-datatable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Venue</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($events)): ?>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars($event->title) ?></td>
                            <td><?= date('d M Y H:i', strtotime($event->start_date)) ?></td>
                            <td><?= date('d M Y H:i', strtotime($event->end_date)) ?></td>
                            <td><?= htmlspecialchars($event->venue ?? '') ?></td>
                            <td><?= htmlspecialchars($event->category ?? '') ?></td>
                            <td>
                                <?php $badge = match ($event->status) {
                                    'draft' => 'warning',
                                    'published' => 'success',
                                    'archived' => 'secondary',
                                    default => 'secondary'
                                } ?>
                                <span class="badge bg-<?= $badge ?>"><?= ucfirst($event->status) ?></span>
                            </td>
                            <td>
                                <a href="<?= baseUrl('cms/event-edit/' . $event->id) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="<?= baseUrl('cms/event-delete/' . $event->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
