$(document).ready(function () {
    //per eventuali errori nel form, cosi mantiene il vecchio valore
    let ruolo = $('input[name=ruolo]').val();
    let centro = $('input[name=centro_assistenza_id]').val();

    if (ruolo === "2") {
        $('#ruolo-dropdown .selected-text').text('Tecnico centro assistenza');
        if (centro) {
            let centroNome = $('#centro-dropdown .dropdown-item[data-id="' + centro + '"]').text().trim();
            $('#centro-dropdown .selected-text').text(centroNome);
        }
        $('#data_nascita_calendar').show();
        $('#centro-dropdown').show();
        $('#specializzazione-drop').show();
    } else if (ruolo === "3") {
        $('#ruolo-dropdown .selected-text').text('Staff tecnico');
        $('#tipo_prodotto').show();
    }


    // mostra o nascondi a seconda del ruolo + gestione dropdown ruolo
    $(document).on('click', '#ruolo-dropdown .dropdown-item', function(e) {
        e.preventDefault();

        let id = $(this).data('id');

        // mostra/nascondi
        if(id === 2){
            $('#data_nascita_calendar').fadeIn();
            $('#centro-dropdown').fadeIn();
            $('#specializzazione-drop').fadeIn();
            $('#tipo_prodotto').fadeOut();
        }
        else {
            $('#data_nascita_calendar').fadeOut();
            $('#centro-dropdown').fadeOut();
            $('#specializzazione-drop').fadeOut();
            $('#tipo_prodotto').fadeIn();
        }
    });
});
