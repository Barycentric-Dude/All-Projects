$(document).ready(function() {
    setTimeout(function() { $('.alert-dismissible').fadeOut('slow'); }, 5000);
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
    $('[data-confirm]').on('click', function(e) {
        if (!confirm($(this).data('confirm') || 'Are you sure?')) {
            e.preventDefault();
        }
    });
});

function showAlert(message, type) {
    type = type || 'info';
    const container = $('#alert-container');
    if (!container.length) {
        $('main.container').prepend('<div id="alert-container"></div>');
    }
    const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
    const html = '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
        '<i class="fas ' + (icons[type] || icons.info) + ' me-2"></i>' + message +
        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    $('#alert-container').html(html);
    setTimeout(function() { $('#alert-container .alert').fadeOut('slow'); }, 5000);
}

function confirmDelete(url, message) {
    message = message || 'Are you sure you want to delete this?';
    if (confirm(message)) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = url;
        form.style.display = 'none';
        var input = document.createElement('input');
        input.type = 'hidden';
        input.name = '_method';
        input.value = 'DELETE';
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

function submitFormAjax(formId, callback) {
    var form = document.getElementById(formId);
    if (!form) return;
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        var btn = form.querySelector('button[type="submit"]');
        var original = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        var formData = new FormData(form);
        fetch(form.action, { method: 'POST', body: formData })
        .then(function(response) { return response.json(); })
        .then(function(data) {
            if (data.success) { showAlert(data.message, 'success');
                if (data.redirect) { setTimeout(function() { window.location.href = data.redirect; }, 1000); } }
            else { showAlert(data.message, 'error'); }
            if (callback) callback(data);
        })
        .catch(function() { showAlert('An error occurred', 'error'); })
        .finally(function() { btn.disabled = false; btn.innerHTML = original; });
    });
}
