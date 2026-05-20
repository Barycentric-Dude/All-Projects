$(document).ready(function() {
    // Initialize DataTables
    $('.datatable').DataTable({
        pageLength: 25,
        language: { search: "", searchPlaceholder: "Search..." },
        dom: '<"row mb-3"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
    });

    // Initialize Select2
    $('.select2').select2({ theme: 'bootstrap-5' });

    // Auto-hide alerts
    setTimeout(function() {
        $('.alert-dismissible').fadeOut('slow');
    }, 5000);

    // Sidebar toggle
    window.toggleSidebar = function() {
        $('#sidebar').toggleClass('show');
    };

    // Close sidebar on outside click (mobile)
    $(document).on('click', function(e) {
        if ($(window).width() < 992) {
            if (!$(e.target).closest('.sidebar').length && !$(e.target).closest('[onclick="toggleSidebar()"]').length) {
                $('#sidebar').removeClass('show');
            }
        }
    });

    // Confirm dialogs
    $(document).on('click', '.btn-delete', function(e) {
        if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
        }
    });

    // Notification polling
    function loadNotifications() {
        $.get('/api/dashboard-stats', function(data) {
            if (data && data.notifications !== undefined) {
                $('#notifCount').text(data.notifications > 0 ? data.notifications : '0');
            }
        });
    }
    if ($('#notifCount').length) {
        loadNotifications();
        setInterval(loadNotifications, 60000);
    }

    // Form validation
    $(document).on('submit', '.needs-validation', function(e) {
        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        }
        $(this).addClass('was-validated');
    });
});

// Toast notification function
function showToast(message, type = 'success') {
    const bgColor = type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#f59e0b';
    const toast = `
        <div style="position:fixed;top:20px;right:20px;z-index:9999;background:${bgColor};color:#fff;padding:12px 24px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.15);max-width:350px;">
            ${message}
        </div>
    `;
    const $toast = $(toast);
    $('body').append($toast);
    setTimeout(() => $toast.fadeOut(300, function() { $(this).remove(); }), 3000);
}

// Print function
function printElement(elementId) {
    const content = document.getElementById(elementId).innerHTML;
    const win = window.open('', '', 'width=800,height=600');
    win.document.write('<html><head><title>Print</title>');
    win.document.write('<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">');
    win.document.write('</head><body><div class="container p-4">' + content + '</div>');
    win.document.write('<script>window.print();window.close();</script>');
    win.document.close();
}
