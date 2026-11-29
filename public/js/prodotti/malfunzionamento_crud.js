$(document).ready(function () {
    let styleP = 'font-size:14px; color:#666; margin-bottom:15px; white-space: pre-line;';
    let styleTextArea = 'width: 100%; display: block; margin-bottom: 15px; font-size:14px; padding: 10px; border: 1px solid #ccc; border-radius: 4px; color:#666;';
    let descOriginaria = "";
    let solOriginaria = "";



    //modifica mal
    $(document).on('click', '.modifica-btn', function () {
        let malfunzionamento = $(this).closest('.malfunzionamento-singolo');
        let descrizione = malfunzionamento.find('.descrizione-area');
        let soluzione = malfunzionamento.find('.soluzione-area');

        descOriginaria = descrizione.text();
        solOriginaria = soluzione.text();

        // Trasformo Descrizione in Textarea
        let descText = $('<textarea>', {
            name: 'descrizione',
            rows: 6,
            class: 'descrizione-area',
            style: styleTextArea
        }).val(descrizione.text());

        // Trasformo Soluzione in Textarea
        let solText = $('<textarea>', {
            name: 'soluzione',
            rows: 6,
            class: 'soluzione-area',
            style: styleTextArea
        }).val(soluzione.text());

        descrizione.replaceWith(descText);
        soluzione.replaceWith(solText);

        malfunzionamento.find('.sb-edit-btn').css('display', 'flex');
        malfunzionamento.find('.edit-btn-container').hide();
    });


    $(document).on('submit', '.edit-mal-form', function (e) {
        e.preventDefault();
        let malfunzionamento = $(this).closest('.malfunzionamento-singolo');

        // Pulisci errori precedenti su questa riga
        malfunzionamento.find('.ajax-error').hide().text('');

        let formData = $(this).serialize();
        let url = $(this).attr('action');

        $.ajax({
            url: url,
            type: 'post',
            data: formData,
            success: function () {
                // Successo: ripristiniamo la vista usando i nuovi valori (modificato = true)
                ripristinaVista(malfunzionamento, true);
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, messages) {
                        // Cerchiamo il contenitore dell'errore specifico in questa riga
                        malfunzionamento.find('.error-' + key).text(messages[0]).show();
                    });
                } else {
                    alert("Si è verificato un errore durante il salvataggio.");
                }
            }
        });
    });


    $(document).on('click', '.annulla-btn', function () {
        let malfunzionamento = $(this).closest('.malfunzionamento-singolo');
        ripristinaVista(malfunzionamento, false);
    });


    // Funzione per tornare ai <p> originali
    function ripristinaVista(malfunzionamento, modificato) {
        let descTArea = malfunzionamento.find('.descrizione-area');
        let solTArea = malfunzionamento.find('.soluzione-area');

        let descP = $('<p>', {
            class: 'descrizione-area',
            style: styleP
        }).text(modificato ? descTArea.val() : descOriginaria);

        let solP = $('<p>', {
            class: 'soluzione-area',
            style: styleP
        }).text(modificato ? solTArea.val() : solOriginaria);

        descTArea.replaceWith(descP);
        solTArea.replaceWith(solP);

        malfunzionamento.find('.sb-edit-btn').hide();
        malfunzionamento.find('.edit-btn-container').show();
    }









    //creazione mal
    $(document).on('submit', '#create-mal', function (e) {
        e.preventDefault();

        // fa si che se si fanno piu submit non rimangano gli errori
        $('.ajax-error').hide().text('');

        let formData = $(this).serialize();
        let url = $(this).attr('action');
        let form = $(this);

        $.ajax({
            url: url,
            type: 'post',
            data: formData,
            success: function (response) {
                $('#search-results').html(response.view);
                form[0].reset();
                let vista = form.closest('.malfunzionamento-vista');
                vista.slideUp();
                vista.prev('.malfunzionamento-btn').find('i').removeClass('rotated');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function (key, messages) {
                        $('#error-' + key).text(messages[0]).show();
                    });
                }
            }
        });
    });



    //per visualizzare i mal
    $(document).on('click', '.malfunzionamento-btn', function (e) {
        e.preventDefault();
        $(this).next('.malfunzionamento-vista').slideToggle(300);
        $(this).find('i').toggleClass('rotated');
    });



    //per eliminare i mal
    $(document).on('submit', '.delete-btn', function (e) {
        e.preventDefault();

        let url = $(this).attr('action');
        let formData = $(this).serialize();

        $.ajax({
            url: url,
            type: 'post',
            data: formData,
            success: function (response) {
                $('#search-results').html(response.view);
            }
        });
    });
});
