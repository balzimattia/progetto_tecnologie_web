//gestione paginazione ajax
$(document).on('click', '.ajax-pagination a', function (e) {
    e.preventDefault();
    let url = $(this).attr('href');

    $.ajax({
        url: url,
        type: 'GET',
        success: function (response) {
            $('#search-results').html(response.view);
            window.history.replaceState(null, '', url);
        }
    });
});
