/* Page Builder JavaScript */
let canvasData = [];
let idCounter = 0;
let editingId = null;
let isDirty = false;

function generateId() {
    return 'comp_' + (++idCounter) + '_' + Date.now();
}

$(document).ready(function () {
    initPaletteDraggable();
    initCanvasSortable();
    loadCanvas();
    setupKeyboardShortcuts();
    setupSaveOnCtrlS();
});

/* ========== PALETTE ========== */
function initPaletteDraggable() {
    $('.palette-item').draggable({
        helper: 'clone',
        revert: 'invalid',
        cursor: 'grabbing',
        zIndex: 10000,
        start: function () {
            $('.canvas-dropzone').addClass('show');
        },
        stop: function () {
            $('.canvas-dropzone').removeClass('show');
        }
    });

    // Palette search
    $('#paletteSearch').on('input', function () {
        const q = this.value.toLowerCase();
        $('.palette-item').each(function () {
            const name = $(this).find('span').text().toLowerCase();
            $(this).toggle(name.includes(q));
        });
        $('.palette-group').each(function () {
            const visible = $(this).find('.palette-item:visible').length > 0;
            $(this).toggle(visible);
        });
    });
}

function togglePaletteGroup(btn) {
    $(btn).closest('.palette-group').toggleClass('collapsed');
}

/* ========== CANVAS ========== */
function initCanvasSortable() {
    $('#canvasSortable').sortable({
        placeholder: 'canvas-item sortable-placeholder',
        handle: '.builder-move-btn, .builder-component-toolbar',
        tolerance: 'pointer',
        cursor: 'grabbing',
        opacity: 0.8,
        distance: 5,
        receive: function (event, ui) {
            const type = $(ui.item).data('type') || $(ui.item).find('.palette-item').data('type');
            if (type) {
                addComponentToCanvas(type, null, $(ui.item));
            }
        },
        update: function () {
            syncDataFromDom();
            markDirty();
        }
    });

    // Make canvas a drop target for palette items
    $('#builderCanvas').droppable({
        accept: '.palette-item',
        hoverClass: 'drag-over',
        drop: function (event, ui) {
            const type = $(ui.helper).data('type');
            if (type) {
                addComponentToCanvas(type);
            }
        }
    });

    // Drop zone at bottom
    $('#canvasDropzone').droppable({
        accept: '.palette-item',
        hoverClass: 'drag-over',
        drop: function () {
            const $clone = $('.palette-item.ui-draggable-dragging');
            const type = $clone.data('type');
            if (type) {
                addComponentToCanvas(type);
            }
        }
    });
}

function addComponentToCanvas(type, data, $insertElement) {
    const registry = COMPONENT_REGISTRY[type];
    if (!registry) return;

    const defaults = $.extend({}, registry.defaults);
    const compData = data || defaults;

    const id = generateId();
    const entry = { id: id, type: type, data: compData, children: [] };
    canvasData.push(entry);

    // Get rendered HTML from server
    $.ajax({
        url: BASE_URL + 'admin/pages/builder/preview',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify({ type: type, data: compData }),
        success: function (res) {
            const $li = $('<li class="canvas-item" data-id="' + id + '" data-type="' + type + '"></li>');
            $li.html(res.html);
            $li.data('entry', entry);

            if (!$insertElement) {
                // Remove empty state
                $('#canvasEmpty').hide();
                $('#canvasSortable').append($li);
            }

            initCanvasItem($li);
            refreshContainerDropZones();
            markDirty();
        }
    });
}

function initCanvasItem($item) {
    // Edit button
    $item.find('.builder-edit-btn').on('click', function (e) {
        e.stopPropagation();
        const id = $item.data('id');
        openSettings(id);
    });

    // Delete button
    $item.find('.builder-delete-btn').on('click', function (e) {
        e.stopPropagation();
        if (confirm('Delete this component?')) {
            deleteComponent($item.data('id'));
        }
    });

    // Duplicate button
    $item.find('.builder-duplicate-btn').on('click', function (e) {
        e.stopPropagation();
        duplicateComponent($item.data('id'));
    });

    // Make container drop zones droppable
    $item.find('.container-dropzone').droppable({
        accept: '.palette-item, .canvas-item',
        hoverClass: 'drag-over',
        tolerance: 'pointer',
        drop: function (event, ui) {
            const parentId = $(this).closest('.canvas-item').data('id');
            const draggedType = ui.draggable.data('type');
            if (draggedType) {
                // From palette
                addChildComponent(parentId, draggedType);
            } else if (ui.draggable.hasClass('canvas-item')) {
                // Reorder from another location
                const draggedId = ui.draggable.data('id');
                moveComponent(draggedId, parentId);
            }
        }
    });

    // Click to select
    $item.on('click', function () {
        $('.canvas-item').removeClass('selected');
        $(this).addClass('selected');
    });
}

function refreshContainerDropZones() {
    $('.canvas-item').each(function () {
        const type = $(this).data('type');
        const registry = COMPONENT_REGISTRY[type];
        if (registry && registry.is_container) {
            if ($(this).find('.container-dropzone').length === 0) {
                const $content = $(this).find('.builder-component-content');
                if ($content.length) {
                    // Add child list and drop zone
                    const id = $(this).data('id');
                    const $childList = $('<ul class="canvas-sortable" data-parent="' + id + '"></ul>');
                    $content.after($childList);
                    $childList.sortable({
                        placeholder: 'canvas-item sortable-placeholder',
                        handle: '.builder-move-btn, .builder-component-toolbar',
                        tolerance: 'pointer',
                        cursor: 'grabbing',
                        opacity: 0.8,
                        distance: 5,
                        connectWith: '.canvas-sortable',
                        update: function () {
                            syncDataFromDom();
                        }
                    });
                }
            }
        }
    });
}

function deleteComponent(id) {
    removeFromArray(canvasData, id);
    $('.canvas-item[data-id="' + id + '"]').remove();
    syncDataFromDom();
    markDirty();
    if (canvasData.length === 0) {
        $('#canvasEmpty').show();
    }
}

function duplicateComponent(id) {
    const entry = findInArray(canvasData, id);
    if (!entry) return;

    const newEntry = $.extend(true, {}, entry);
    newEntry.id = generateId();

    // Insert after original
    const idx = canvasData.indexOf(entry);
    canvasData.splice(idx + 1, 0, newEntry);

    // Re-render
    rebuildCanvas();
    markDirty();
}

function moveComponent(draggedId, newParentId) {
    const entry = findInArray(canvasData, draggedId);
    if (!entry) return;
    removeFromArray(canvasData, draggedId);

    const parentEntry = findInArray(canvasData, newParentId);
    if (parentEntry) {
        if (!parentEntry.children) parentEntry.children = [];
        parentEntry.children.push(entry);
    } else {
        canvasData.push(entry);
    }

    rebuildCanvas();
    markDirty();
}

function addChildComponent(parentId, type) {
    const parentEntry = findInArray(canvasData, parentId);
    if (!parentEntry) return;

    const registry = COMPONENT_REGISTRY[type];
    if (!registry) return;

    const defaults = $.extend({}, registry.defaults);
    const id = generateId();
    const entry = { id: id, type: type, data: defaults, children: [] };

    if (!parentEntry.children) parentEntry.children = [];
    parentEntry.children.push(entry);

    rebuildCanvas();
    markDirty();
}

/* ========== SETTINGS MODAL ========== */
function openSettings(id) {
    editingId = id;
    const entry = findInArray(canvasData, id);
    if (!entry) return;

    const registry = COMPONENT_REGISTRY[entry.type];
    if (!registry) return;

    $('#settingsTitle').text(registry.name + ' Settings');
    const $body = $('#settingsBody').empty();

    const settings = registry.settings || [];
    if (settings.length === 0) {
        $body.html('<p class="text-muted text-center py-4">No settings available for this component.</p>');
    } else {
        settings.forEach(function (field) {
            renderSettingsField($body, field, entry.data);
        });
    }

    $('#settingsModal').modal('show');
}

function renderSettingsField($container, field, data) {
    const key = field.key;
    const label = field.label || key;
    const value = data[key] !== undefined ? data[key] : '';
    const $group = $('<div class="comp-settings-field"></div>');
    $group.append('<label>' + label + '</label>');

    // Handle complex JSON types (tabs, accordion items, etc.)
    if (field.type === 'textarea' && field.options === undefined && isJsonField(key)) {
        // Render as JSON array editor
        $group.append(renderJsonEditor(key, value, field));
    } else {
        const inputId = 'field_' + key;
        switch (field.type) {
            case 'text':
                $group.append('<input type="text" class="form-control" id="' + inputId + '" value="' + escapeHtml(String(value)) + '">');
                break;
            case 'textarea':
                $group.append('<textarea class="form-control" id="' + inputId + '" rows="4">' + escapeHtml(String(value)) + '</textarea>');
                break;
            case 'number':
                $group.append('<input type="number" class="form-control" id="' + inputId + '" value="' + escapeHtml(String(value)) + '">');
                break;
            case 'color':
                $group.append('<div class="d-flex gap-2"><input type="color" class="form-control form-control-color w-auto" id="' + inputId + '" value="' + escapeHtml(String(value)) + '"><input type="text" class="form-control" id="' + inputId + '_text" value="' + escapeHtml(String(value)) + '" oninput="$(\'#' + inputId + '\').val(this.value)"></div>');
                break;
            case 'select':
                var opts = field.options || {};
                var select = '<select class="form-select" id="' + inputId + '">';
                Object.keys(opts).forEach(function (val) {
                    select += '<option value="' + escapeHtml(val) + '"' + (String(value) === String(val) ? ' selected' : '') + '>' + escapeHtml(opts[val]) + '</option>';
                });
                select += '</select>';
                $group.append(select);
                break;
            case 'richtext':
                $group.append('<textarea class="form-control" id="' + inputId + '" rows="6">' + escapeHtml(String(value)) + '</textarea>');
                $group.append('<small class="text-muted">HTML content supported</small>');
                break;
            default:
                $group.append('<input type="text" class="form-control" id="' + inputId + '" value="' + escapeHtml(String(value)) + '">');
        }
    }

    $container.append($group);
}

function isJsonField(key) {
    return ['tabs', 'items', 'plans', 'members', 'services', 'images', 'testimonials', 'faq', 'pricing'].includes(key);
}

function renderJsonEditor(key, value, field) {
    try {
        var items = typeof value === 'string' ? JSON.parse(value) : value;
        if (!Array.isArray(items)) items = [];
    } catch (e) {
        items = [];
    }

    if (items.length === 0) {
        // Generate default structure based on key
        items = getJsonFieldDefaults(key);
    }

    var html = '<div class="json-editor" id="jsonEditor_' + key + '">';
    items.forEach(function (item, idx) {
        html += renderJsonEditorItem(key, item, idx);
    });
    html += '<button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="addJsonItem(\'' + key + '\')"><i class="bi bi-plus"></i> Add Item</button>';
    html += '<textarea class="form-control mt-2 font-monospace" id="jsonOutput_' + key + '" rows="3" style="display:none">' + escapeHtml(JSON.stringify(items, null, 2)) + '</textarea>';
    html += '</div>';
    return html;
}

function getJsonFieldDefaults(key) {
    var defaults = { tabs: { title: 'Tab', content: '' }, items: { title: 'Item', content: '' }, plans: { name: 'Plan', price: '$0', features: [], cta: 'Choose' }, members: { name: 'Name', role: 'Role', bio: '' }, services: { title: 'Service', description: '', icon: 'bi-star' }, testimonials: { name: 'Name', role: 'Role', text: '', avatar: '' }, faq: { question: 'Question?', answer: 'Answer' }, images: '' };
    return defaults[key] ? [$.extend({}, defaults[key])] : [];
}

function renderJsonEditorItem(key, item, idx) {
    var html = '<div class="json-editor-item" data-index="' + idx + '">';
    html += '<button type="button" class="remove-item" onclick="removeJsonItem(this)"><i class="bi bi-x"></i></button>';
    for (var prop in item) {
        var val = item[prop];
        if (Array.isArray(val)) {
            html += '<div class="mb-2"><label class="form-label" style="font-size:12px;font-weight:600">' + prop + '</label>';
            html += '<div class="d-flex gap-1 flex-wrap">';
            val.forEach(function (v, vi) {
                html += '<input type="text" class="form-control form-control-sm" style="width:auto;flex:1" name="' + key + '[' + idx + '][' + prop + '][]" value="' + escapeHtml(String(v)) + '" placeholder="Item ' + (vi + 1) + '">';
            });
            html += '<button type="button" class="btn btn-sm btn-outline-secondary" onclick="addArrayItem(this, \'' + key + '\', ' + idx + ', \'' + prop + '\')"><i class="bi bi-plus"></i></button>';
            html += '</div></div>';
        } else {
            html += '<div class="mb-2"><label class="form-label" style="font-size:12px;font-weight:600">' + prop + '</label>';
            html += '<input type="text" class="form-control form-control-sm" name="' + key + '[' + idx + '][' + prop + ']" value="' + escapeHtml(String(val)) + '">';
            html += '</div>';
        }
    }
    html += '</div>';
    return html;
}

function addJsonItem(key) {
    var defaults = getJsonFieldDefaults(key);
    if (defaults.length === 0) return;
    var item = $.extend(true, {}, defaults[0]);
    var html = renderJsonEditorItem(key, item, $('.json-editor-item').length);
    $('#jsonEditor_' + key + ' .btn').last().before(html);
    updateJsonOutput(key);
}

function removeJsonItem(btn) {
    $(btn).closest('.json-editor-item').remove();
    updateJsonOutput($(btn).closest('.json-editor').attr('id').replace('jsonEditor_', ''));
}

function addArrayItem(btn, key, idx, prop) {
    var $group = $(btn).closest('.mb-2').find('.d-flex');
    $group.find('input').last().after('<input type="text" class="form-control form-control-sm" style="width:auto;flex:1" name="' + key + '[' + idx + '][' + prop + '][]" value="" placeholder="Item ' + ($group.find('input').length + 1) + '">');
    updateJsonOutput(key);
}

function updateJsonOutput(key) {
    var items = [];
    $('#jsonEditor_' + key + ' .json-editor-item').each(function () {
        var item = {};
        $(this).find('input').each(function () {
            var name = $(this).attr('name');
            // name format: key[idx][prop] or key[idx][prop][]
            var matches = name.match(/\[(\w+)\]\[(\w+)\](\[\])?$/);
            if (matches) {
                var prop = matches[2];
                var isArray = matches[3] === '[]';
                if (isArray) {
                    if (!item[prop]) item[prop] = [];
                    item[prop].push($(this).val());
                } else {
                    item[prop] = $(this).val();
                }
            }
        });
        items.push(item);
    });
    $('#jsonOutput_' + key).val(JSON.stringify(items)).trigger('input');
}

// Apply settings
$('#settingsApplyBtn').on('click', function () {
    if (!editingId) return;
    const entry = findInArray(canvasData, editingId);
    if (!entry) return;

    const registry = COMPONENT_REGISTRY[entry.type];
    if (!registry) return;

    // Collect values from settings form
    (registry.settings || []).forEach(function (field) {
        const key = field.key;
        if (isJsonField(key)) {
            updateJsonOutput(key);
            try {
                entry.data[key] = JSON.parse($('#jsonOutput_' + key).val());
            } catch (e) {
                entry.data[key] = [];
            }
        } else {
            const $input = $('#field_' + key);
            if ($input.length) {
                entry.data[key] = $input.val();
            }
        }
    });

    $('#settingsModal').modal('hide');
    rebuildCanvas();
    markDirty();
});

/* ========== CANVAS REBUILD ========== */
function rebuildCanvas() {
    // Clear canvas
    $('#canvasSortable').empty();
    if (canvasData.length === 0) {
        $('#canvasEmpty').show();
        return;
    }
    $('#canvasEmpty').hide();

    // Rebuild from data
    renderComponentList(canvasData, $('#canvasSortable'));
}

function renderComponentList(list, $container) {
    list.forEach(function (entry) {
        const $li = $('<li class="canvas-item" data-id="' + entry.id + '" data-type="' + entry.type + '"></li>');
        const registry = COMPONENT_REGISTRY[entry.type];
        const icon = registry ? registry.icon : 'bi-box';
        const name = registry ? registry.name : entry.type;

        let contentHtml = '';
        // Render content via AJAX or simple preview
        const defaults = $.extend({}, registry ? registry.defaults : {});
        const mergedData = $.extend({}, defaults, entry.data);

        if (entry.type === 'row') {
            contentHtml = '<div class="d-flex align-items-center text-muted p-2"><i class="bi ' + icon + ' me-2"></i><span>Row</span><span class="ms-2 badge bg-light text-dark">Container</span></div>';
        } else if (entry.type === 'column') {
            const width = mergedData.width || 'col-md-6';
            contentHtml = '<div class="d-flex align-items-center text-muted p-2"><i class="bi ' + icon + ' me-2"></i><span>Column</span><span class="ms-2 badge bg-light text-dark">' + width + '</span></div>';
        } else {
            // Call server to render preview
            contentHtml = '<div class="text-muted small p-2"><i class="bi ' + icon + ' me-2"></i>' + name + '</div>';
            // We'll replace this with actual rendered content after AJAX
            $.ajax({
                url: BASE_URL + 'admin/pages/builder/preview',
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({ type: entry.type, data: entry.data }),
                async: false,
                success: function (res) {
                    contentHtml = res.html;
                }
            });
        }

        $li.html(contentHtml);
        $container.append($li);
        initCanvasItem($li);

        // Render children
        if (entry.children && entry.children.length > 0) {
            const $childList = $('<ul class="canvas-sortable" data-parent="' + entry.id + '"></ul>');
            $li.append($childList);
            renderComponentList(entry.children, $childList);
            initNestedSortable($childList);
        }
    });
}

function initNestedSortable($list) {
    $list.sortable({
        placeholder: 'canvas-item sortable-placeholder',
        handle: '.builder-move-btn, .builder-component-toolbar',
        tolerance: 'pointer',
        cursor: 'grabbing',
        opacity: 0.8,
        distance: 5,
        connectWith: '.canvas-sortable',
        update: function () {
            syncDataFromDom();
            markDirty();
        }
    });
}

/* ========== DATA SYNC ========== */
function syncDataFromDom() {
    const oldData = canvasData;
    canvasData = [];
    $('#canvasSortable > .canvas-item').each(function () {
        const entry = buildEntryFromDom($(this), oldData);
        if (entry) canvasData.push(entry);
    });
}

function buildEntryFromDom($item, oldData) {
    const id = $item.data('id');
    const type = $item.data('type');
    const existing = findInArray(oldData, id);
    const data = existing ? $.extend(true, {}, existing.data) : $.extend({}, COMPONENT_REGISTRY[type] ? COMPONENT_REGISTRY[type].defaults : {});

    const entry = { id: id, type: type, data: data, children: [] };

    const $childList = $item.find('> .canvas-sortable, > ul.canvas-sortable');
    if ($childList.length) {
        $childList.children('.canvas-item').each(function () {
            const child = buildEntryFromDom($(this), oldData);
            if (child) entry.children.push(child);
        });
    }

    return entry;
}

function findInArray(arr, id) {
    for (var i = 0; i < arr.length; i++) {
        if (arr[i].id === id) return arr[i];
        if (arr[i].children && arr[i].children.length) {
            var found = findInArray(arr[i].children, id);
            if (found) return found;
        }
    }
    return null;
}

function removeFromArray(arr, id) {
    for (var i = 0; i < arr.length; i++) {
        if (arr[i].id === id) {
            arr.splice(i, 1);
            return true;
        }
        if (arr[i].children && arr[i].children.length) {
            if (removeFromArray(arr[i].children, id)) return true;
        }
    }
    return false;
}

/* ========== LOAD / SAVE ========== */
function loadCanvas() {
    $.ajax({
        url: BASE_URL + 'admin/pages/builder/' + PAGE_ID + '/load',
        method: 'GET',
        success: function (res) {
            if (res.components && res.components.length > 0) {
                canvasData = res.components;
                rebuildCanvas();
            }
        }
    });
}

function saveCanvas() {
    const $btn = $('#builderSaveBtn');
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

    // Sync from DOM before saving
    syncDataFromDom();

    // Deep clone to clean up data (remove html, keep only what's needed)
    const cleanData = cleanComponentData(canvasData);

    $.ajax({
        url: BASE_URL + 'admin/pages/builder/' + PAGE_ID + '/save',
        method: 'POST',
        contentType: 'application/json',
        headers: { 'X-CSRF-Token': CSRF_TOKEN },
        data: JSON.stringify({ components: cleanData }),
        success: function (res) {
            if (res.success) {
                isDirty = false;
                showToast('Page layout saved successfully');
            } else {
                showToast('Failed to save layout', true);
            }
        },
        error: function () {
            showToast('Error saving layout', true);
        },
        complete: function () {
            $btn.prop('disabled', false).html('<i class="bi bi-check2 me-1"></i>Save');
        }
    });
}

function cleanComponentData(arr) {
    return arr.map(function (entry) {
        var clean = { type: entry.type, data: entry.data || {}, children: [] };
        if (entry.children && entry.children.length > 0) {
            clean.children = cleanComponentData(entry.children);
        }
        return clean;
    });
}

/* ========== PREVIEW ========== */
function previewPage() {
    syncDataFromDom();
    const cleanData = cleanComponentData(canvasData);

    // Build HTML by rendering each component server-side
    let html = '';
    let count = 0;
    const total = countComponents(cleanData);

    if (total === 0) {
        showToast('Add some components before previewing', true);
        return;
    }

    renderForPreview(cleanData, function (result) {
        html = result;
        $('#previewBody').html(
            '<div class="p-4">' +
            '<div class="alert alert-info d-flex justify-content-between align-items-center">' +
            '<span><i class="bi bi-eye me-2"></i>Preview mode - ' + html.length + ' components</span>' +
            '</div>' +
            html +
            '</div>'
        );
        $('#previewModal').modal('show');
    });
}

function countComponents(arr) {
    let c = arr.length;
    arr.forEach(function (e) {
        if (e.children) c += countComponents(e.children);
    });
    return c;
}

function renderForPreview(arr, callback) {
    let html = '';
    let pending = 0;
    let completed = 0;

    arr.forEach(function (entry) {
        pending++;
        $.ajax({
            url: BASE_URL + 'admin/pages/builder/preview',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ type: entry.type, data: entry.data }),
            async: true,
            success: function (res) {
                // Strip the preview wrapper to get just the content
                const $wrapper = $('<div>' + res.html + '</div>');
                const $content = $wrapper.find('.builder-component-content');
                if (entry.type === 'row') {
                    let rowHtml = '<div class="row">';
                    if (entry.children) {
                        entry.children.forEach(function (col) {
                            rowHtml += '<div class="' + (col.data.width || 'col-md-6') + '">';
                            if (col.children) {
                                col.children.forEach(function (child) {
                                    // Recursively render - simplified for now
                                    rowHtml += '<div class="mb-3">[Component: ' + child.type + ']</div>';
                                });
                            }
                            rowHtml += '</div>';
                        });
                    }
                    rowHtml += '</div>';
                    html += rowHtml;
                } else if (entry.type === 'column') {
                    // Columns are rendered as part of row
                    html += '<div class="' + (entry.data.width || 'col-md-6') + '">';
                    if (entry.children) {
                        entry.children.forEach(function (child) {
                            // Simplified
                            html += '<div class="mb-3">[Component: ' + child.type + ']</div>';
                        });
                    }
                    html += '</div>';
                } else {
                    html += ($content.length ? $content.html() : '') || '';
                }
            },
            complete: function () {
                completed++;
                if (completed === pending) callback(html);
            }
        });
    });

    if (pending === 0) callback(html);
}

/* ========== UTILITIES ========== */
function markDirty() {
    isDirty = true;
}

function showToast(msg, isError) {
    let $toast = $('.builder-toast');
    if (!$toast.length) {
        $toast = $('<div class="builder-toast"></div>');
        $('body').append($toast);
    }
    $toast
        .text(msg)
        .css('background', isError ? '#dc3545' : '#212529')
        .addClass('show');

    clearTimeout($toast.data('timeout'));
    $toast.data('timeout', setTimeout(function () {
        $toast.removeClass('show');
    }, 2500));
}

function escapeHtml(text) {
    const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
    return String(text).replace(/[&<>"']/g, function (m) { return map[m]; });
}

function setupKeyboardShortcuts() {
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            $('.canvas-item').removeClass('selected');
        }
    });
}

function setupSaveOnCtrlS() {
    $(document).on('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            saveCanvas();
        }
    });
}

// Handle page leave warning
window.addEventListener('beforeunload', function (e) {
    if (isDirty) {
        e.preventDefault();
        e.returnValue = '';
    }
});
