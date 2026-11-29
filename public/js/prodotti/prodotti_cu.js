//funzione per le foto quando crei/modifichi un prodotto
$(function () {
    $('#foto').on('change', function (e) {
        let file = e.target.files[0];
        $('#remove_flag').val('false');

        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('#immagine').attr('src', e.target.result);
                $('#preview').show();
            }
            reader.readAsDataURL(file);
        }
    });

    $('#removeFoto').on('click', function () {
        $('#foto').val('');             // azzera il file input
        $('#immagine').attr('src', '');
        $('#preview').hide();
        $('#remove_flag').val('true');
    });
});


//funzione per inserire nuovo tipo di prodotto
$(function () {
    $('.dropdown-item').on('click', function () {
        if ($(this).text().trim() === "Altro...") {
            $('#dropdown_tipo').hide();
            $('#tipo_prodotto').attr('type', 'text').val('');
            //$('#tipo_prodotto').show();
            $('#annulla_altro').show();
        }
    });

    $('#annulla_altro').on('click', function () {
        $('#tipo_prodotto').attr('type', 'hidden').val('');
        $('#annulla_altro').hide();
        $('#dropdown_tipo').show();
        $('.selected-text').text('Seleziona tipologia');
    });
});
