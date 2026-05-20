$(document).ready(function() {
    $('#sidebarToggle').on('click', function(e) {
        e.preventDefault();
        $('#sidebar').toggleClass('toggled');
        $('#page-content-wrapper').toggleClass('toggled');
    });
    if (window.innerWidth < 768) {
        $('#sidebar').addClass('toggled');
    }
    $('.sidebar-nav [data-bs-toggle="collapse"]').on('click', function() {
        if (window.innerWidth < 768) {
            $('#sidebar').removeClass('toggled');
        }
    });
    $('[data-toggle="tooltip"]').tooltip();
    $('[data-toggle="popover"]').popover();
    $('.table-datatable').DataTable({
        pageLength: 25,
        language: { search: "_INPUT_", searchPlaceholder: "Search..." },
        order: [],
        columnDefs: [{ orderable: false, targets: 'no-sort' }]
    });
    $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
    $('.datepicker').flatpickr({ dateFormat: 'Y-m-d', allowInput: true });
    $('.datetimepicker').flatpickr({ enableTime: true, dateFormat: 'Y-m-d H:i', allowInput: true });
    $('.timepicker').flatpickr({ enableTime: true, noCalendar: true, dateFormat: 'H:i', time_24hr: true });
    $('select[multiple]').select2({ theme: 'bootstrap-5', width: '100%' });
    setTimeout(function() {
        $('.alert-dismissible').fadeOut('slow');
    }, 5000);
    $('.toggle-password').on('click', function() {
        const input = $(this).closest('.input-group').find('input');
        const icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    $('.btn-delete').on('click', function(e) {
        e.preventDefault();
        const url = $(this).data('url') || $(this).attr('href');
        const message = $(this).data('message') || 'Are you sure you want to delete this item?';
        if (confirm(message)) {
            $.ajax({ url: url, type: 'POST', data: { _method: 'DELETE' }, success: function() { location.reload(); } });
        }
    });
    $('.confirm-action').on('click', function(e) {
        if (!confirm($(this).data('confirm') || 'Are you sure?')) {
            e.preventDefault();
        }
    });
});

function showToast(message, type) {
    type = type || 'info';
    const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const bgColors = { success: '#1cc88a', error: '#e74a3b', warning: '#f6c23e', info: '#36b9cc' };
    const container = $('#toast-container');
    if (!container.length) {
        $('body').append('<div id="toast-container" style="position:fixed;top:20px;right:20px;z-index:9999"></div>');
    }
    const id = 'toast-' + Date.now();
    const html = '<div id="' + id + '" class="toast align-items-center text-white border-0 show" style="background:' + bgColors[type] + ';min-width:250px" role="alert">' +
        '<div class="d-flex"><div class="toast-body"><i class="fas ' + icons[type] + ' me-2"></i>' + message + '</div>' +
        '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>';
    $('#toast-container').append(html);
    setTimeout(function() { $('#' + id).remove(); }, 5000);
}

function ajaxForm(formId, successCallback) {
    $('#' + formId).on('submit', function(e) {
        e.preventDefault();
        const form = this;
        const btn = $(form).find('button[type="submit"]');
        const originalText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Processing...');
        const formData = new FormData(form);
        $.ajax({
            url: form.action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showToast(response.message, 'success');
                    if (response.redirect) { setTimeout(function() { window.location.href = response.redirect; }, 1000); }
                    if (successCallback) successCallback(response);
                } else {
                    showToast(response.message, 'error');
                }
            },
            error: function(xhr) {
                const response = xhr.responseJSON;
                if (response && response.errors) {
                    const errors = response.errors;
                    for (const field in errors) {
                        const input = form.querySelector('[name="' + field + '"]');
                        if (input) { input.classList.add('is-invalid');
                            const feedback = input.closest('.mb-3').querySelector('.invalid-feedback') || document.createElement('div');
                            feedback.className = 'invalid-feedback'; feedback.textContent = errors[field][0]; input.closest('.mb-3').appendChild(feedback); }
                    }
                } else if (response && response.message) {
                    showToast(response.message, 'error');
                } else {
                    showToast('An error occurred', 'error');
                }
            },
            complete: function() {
                btn.prop('disabled', false).html(originalText);
            }
        });
    });
}
