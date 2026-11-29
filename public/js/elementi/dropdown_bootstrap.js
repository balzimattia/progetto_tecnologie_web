$(document).ready(function () {
    //effetto slide
    $('.dropdown-toggle').on('click', function (e) {
        e.stopPropagation();
        let dropdown = $(this).closest('.dropdown');
        let menu = $(this).siblings('.dropdown-menu');

        // Chiude gli altri dropdown
        $('.dropdown').not(dropdown).removeClass('is-open').find('.dropdown-menu').slideUp(200);

        dropdown.toggleClass('is-open');
        menu.slideToggle(200);
    });

    // Chiude cliccando fuori
    $(document).on('click', function () {
        $('.dropdown').removeClass('is-open');
        $('.dropdown-menu').not('.datepicker').slideUp(200);
    });

    //evita si chiuda cliccando dentro il menu, permette la selezione se clicchi un item
    $('.dropdown-menu').on('click', function (e) {
        if ($(e.target).closest('.dropdown-item').length === 0) {
            e.stopPropagation();
        }
    });

    //cambia valore nel pulsante del dropdown
    $(document).on('click', '.dropdown-item', function (e) {
        e.preventDefault();

        let nome = $(this).text().trim();
        let id = $(this).data('id');
        let dropdown = $(this).closest('.dropdown');

        dropdown.find('.dropdown-toggle .selected-text').text(nome);

        dropdown.find('input[type="hidden"]').val(id);
    });
})
