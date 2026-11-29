$(function () {
    // Gestisce il cambio sezione al click
    $('.btn-section').on('click', function (e) {
        e.preventDefault();

        // Rimuove la classe selected da tutti e la aggiunge a quello cliccato
        $('.btn-section').removeClass('selected');
        $(this).addClass('selected');

        if ($(this).attr('id') === 'btn-note') {
            $('#installazione').hide();
            $('#note').show();
        } else {
            $('#installazione').show();
            $('#note').hide();
        }
    });


});
