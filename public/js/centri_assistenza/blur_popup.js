$(document).ready(function () {
    const mainContent = $('#main-content');
    let popup
    const closeIcon = $('.close-icon');

    $('.card-trigger').on('click', function () {
        let id = $(this).data('id');
        popup = $('.popup-container[data-id="' + id + '"]');

        mainContent.addClass('main-blurred');
        popup.addClass('active');
    });

    closeIcon.on('click', function () {
        mainContent.removeClass('main-blurred');
        popup.removeClass('active');
    });

    $(document).on('click', function (e) {
        if (popup.hasClass('active') && !$(e.target).closest('.popup-container').length && !$(e.target).closest('.card-trigger').length) {
            closeIcon.click();
        }
    });

    // previene l'apertura del popup quando si clicca su un pulsante
    $('.card-trigger').on('click', '.btn', function (e) {
        e.stopPropagation();
    });
});


