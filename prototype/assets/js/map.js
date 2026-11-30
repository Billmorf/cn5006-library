document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('map');
    if (!mapElement) {
        return;
    }

    const libraryLocation = [38.0423, 23.5395];
    const map = L.map('map').setView(libraryLocation, 16);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    L.marker(libraryLocation)
        .addTo(map)
        .bindPopup('<strong>Βιβλιοθήκη Ελευσίνας</strong><br>Ελευσίνα')
        .openPopup();
})