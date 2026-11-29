$(document).ready(function () {
    //apre e chiude quando premi
    $('#accesso').on('click', function (e) {
        e.stopPropagation();
        $('#navmenu').toggleClass('open');
    });

    // Chiude cliccando fuori evitando se clicchi dentro
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#navmenu').length) {
            $('#navmenu').removeClass('open');
        }
    });
});
