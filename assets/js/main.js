document.addEventListener('DOMContentLoaded', function () {
    const mapElement = document.getElementById('campus-map');
    if (mapElement) {
        const campusLat = 37.9042665
        const campusLng = 23.8727924

;

        const map = L.map('campus-map').setView([campusLat, campusLng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([campusLat, campusLng])
            .addTo(map)
            .bindPopup('Metropolitan University Campus')
            .openPopup();
    }
});
