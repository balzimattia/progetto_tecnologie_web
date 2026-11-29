$(document).ready(function() {
    $('#back-button-comp').on('click', function() {
        const route = $(this).data('route');
        if (route) {
            window.location.href = route;
        }
    });
});
