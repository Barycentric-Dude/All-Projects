<style>
    .admin-sidebar, .admin-navbar { display: none; }
    .admin-main { margin-left: 0 !important; }
    .admin-content { padding: 0 !important; overflow: hidden; }
</style>

<div class="builder-wrapper">
    <div class="builder-header">
        <div class="builder-header-left">
            <a href="<?= BASE_URL ?>admin/pages" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h5 class="mb-0 fw-bold"><?= htmlspecialchars($page['title']) ?></h5>
                <small class="text-muted">/<?= htmlspecialchars($page['slug']) ?></small>
            </div>
        </div>
        <div class="builder-header-actions">
            <button class="btn btn-outline-secondary btn-sm" onclick="previewPage()" title="Preview">
                <i class="bi bi-eye"></i>
            </button>
            <button class="btn btn-success btn-sm px-4" id="builderSaveBtn" onclick="saveCanvas()">
                <i class="bi bi-check2 me-1"></i>Save
            </button>
        </div>
    </div>

    <div class="builder-body">
        <aside class="builder-palette" id="builderPalette">
            <div class="palette-header">
                <input type="text" class="form-control form-control-sm" placeholder="Search components..." id="paletteSearch">
            </div>
            <div class="palette-body">
                <?php foreach ($categories as $cat): ?>
                <div class="palette-group">
                    <button class="palette-group-title" onclick="togglePaletteGroup(this)">
                        <span><?= $cat['name'] ?> (<?= $cat['count'] ?>)</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="palette-items">
                        <?php foreach (ComponentRegistry::getByCategory($cat['slug']) as $type => $comp): ?>
                        <div class="palette-item" draggable="true" data-type="<?= $type ?>">
                            <i class="bi <?= $comp['icon'] ?>"></i>
                            <span><?= $comp['name'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </aside>

        <main class="builder-canvas" id="builderCanvas">
            <div class="canvas-empty" id="canvasEmpty">
                <div class="canvas-empty-icon"><i class="bi bi-layout-text-window"></i></div>
                <h6>Start Building Your Page</h6>
                <p class="text-muted">Drag components from the left panel or click below</p>
                <button class="btn btn-outline-primary btn-sm" onclick="document.querySelector('.palette-item')?.click()">
                    <i class="bi bi-plus-lg me-1"></i>Add Component
                </button>
            </div>
            <ul class="canvas-sortable" id="canvasSortable"></ul>
            <div class="canvas-dropzone" id="canvasDropzone">Drop component here</div>
        </main>
    </div>
</div>

<div class="modal fade" id="settingsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-gear me-2"></i><span id="settingsTitle">Component Settings</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="settingsBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="settingsApplyBtn"><i class="bi bi-check2 me-1"></i>Apply</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Page Preview: <?= htmlspecialchars($page['title']) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="previewBody"></div>
        </div>
    </div>
</div>

<script>
    const COMPONENT_REGISTRY = <?= json_encode($components, JSON_UNESCAPED_UNICODE) ?>;
    const PAGE_ID = <?= (int)$page['id'] ?>;
    const BASE_URL = '<?= BASE_URL ?>';
    const CSRF_TOKEN = '<?= Security::csrfToken() ?>';
</script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="<?= View::asset('css/builder.css') ?>">
<script src="<?= View::asset('js/builder.js') ?>"></script>
