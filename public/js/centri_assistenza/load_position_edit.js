$(document).ready(function () {

    var mapElement = $(this).find('#map');

    if (mapElement.length === 0) return;
    var map = L.map(mapElement[0]).setView([41.8719, 12.5674], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var query = mapElement.data('indirizzo');

    var marker;
    var searchTimeout;

    //fa si che la ricerca avvenga sull'indirizzo, in modo da caricare le coordinate, tanto l'indirizzo viene salvato allo stesso modo
    if (query) {
        $.getJSON('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query) + '&limit=1', function (data) {
            if (data.length > 0) {
                var lati = data[0].lat;
                var long = data[0].lon;

                // Sposta la mappa e aggiunge il marker sul primo risultato
                map.setView([lati, long], 16);
                marker = L.marker([lati, long]).addTo(map);
            }
        });
    }

    $('#autocomplete').on('input', function () {
        query = $(this).val();

        clearTimeout(searchTimeout);
        if (query.length < 3) {
            $('#autocomplete-results').hide();
            return;
        }

        searchTimeout = setTimeout(function () {
            // Use Nominatim API to search streets
            $.getJSON('https://nominatim.openstreetmap.org/search?format=json&q=' + query + '&limit=5', function (data) {
                var resultsDiv = $('#autocomplete-results');
                resultsDiv.empty();

                if (data.length > 0) {
                    data.forEach(function (item) {
                        var div = $('<div class="result-item"></div>').text(item.display_name);
                        div.on('click', function () {
                            var lat = item.lat;
                            var lon = item.lon;

                            // Move the map and add/update marker
                            map.setView([lat, lon], 16);
                            if (marker) {
                                marker.setLatLng([lat, lon]);
                            } else {
                                marker = L.marker([lat, lon]).addTo(map);
                            }

                            $('#autocomplete').val(item.display_name);
                            //da valore all'input hidden
                            $('input[name="indirizzo"]').val(item.display_name);
                            resultsDiv.hide();
                        });
                        resultsDiv.append(div);
                    });
                    resultsDiv.show();
                } else {
                    resultsDiv.hide();
                }
            });
        }, 300);
    });

    // Hide results on outside click
    $(document).on('click', function (e) {
        if (!$(e.target).closest('#autocomplete, #autocomplete-results').length) {
            $('#autocomplete-results').hide();
        }
    });
});
