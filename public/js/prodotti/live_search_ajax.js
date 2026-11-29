$(document).ready(function () {
    $(document).on('submit', '#search-form', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();
        let url = $(this).attr('action');

        $.ajax({
            url: url,
            type: 'GET',
            data: formData,
            success: function (response) {
                $('#search-results').html(response.view);

                // Aggiorna l'URL
                let newUrl = url + '?' + formData;
                window.history.replaceState(null, '', newUrl);
                $('.filtro').removeClass('selected-filter');
                $('.filtro').first().addClass('selected-filter');
            },
        });
    });


    //funzione per il filtro sul tipo
    $('.filtro').on('click', function (e) {
        e.preventDefault();

        let $this = $(this);
        let url = $this.attr('href');

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#search-results').html(response.view);
                window.history.replaceState(null, '', url);
                $('.filtro').removeClass('selected-filter');
                $this.addClass('selected-filter');
            }
        });
    });
});
