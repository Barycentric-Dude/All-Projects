function toggleSidebar() {
    document.getElementById('adminSidebar').classList.toggle('show');
}

$(document).ready(function() {
    $('.alert-dismissible').delay(5000).fadeOut('slow');

    $('[data-bs-toggle="tooltip"]').tooltip();
});
