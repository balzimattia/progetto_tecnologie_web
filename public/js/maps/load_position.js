$(document).ready(function () {
    $('.card-trigger').on('click', function (e) {
        e.preventDefault()

        let id = $(this).data('id');
        let popup = $('.popup-container[data-id="' + id + '"]');

        var mapElement = popup.find('#map');
        if (mapElement.length === 0) return;

        var map = L.map(mapElement[0]).setView([41.8719, 12.5674], 6);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var query = mapElement.data('indirizzo');
        var nome = mapElement.data('nome');

        //fa si che la ricerca avvenga sull'indirizzo, in modo da caricare le coordinate, tanto l'indirizzo viene salvato allo stesso modo
        if (query) {
            $.getJSON('https://nominatim.openstreetmap.org/search?format=json&q=' + encodeURIComponent(query) + '&limit=1', function (data) {
                if (data.length > 0) {
                    var lat = data[0].lat;
                    var lon = data[0].lon;

                    // Sposta la mappa e aggiunge il marker sul primo risultato
                    map.setView([lat, lon], 16);
                    L.marker([lat, lon]).addTo(map)
                        .bindPopup("<b>" + nome + "</b><br>" + query)
                        .openPopup();
                }
            });
        }
    });
});
