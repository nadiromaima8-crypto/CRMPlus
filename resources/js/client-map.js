import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

document.addEventListener('DOMContentLoaded', () => {
    const mapEl = document.getElementById('client-map');

    if (!mapEl) {
        return;
    }

    const lat = parseFloat(mapEl.dataset.lat);
    const lng = parseFloat(mapEl.dataset.lng);
    const name = mapEl.dataset.name || 'Client';

    const map = L.map(mapEl).setView([lat, lng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    L.marker([lat, lng]).addTo(map).bindPopup(name).openPopup();

    setTimeout(() => map.invalidateSize(), 100);
});

window.addEventListener('open-view-modal', (event) => {
    const fields = event.detail.fields;
    if (!fields || !fields.has_coordinates) return;

    setTimeout(() => {
        const mapEl = document.getElementById('client-modal-map');
        if (!mapEl) return;

        if (window.clientModalMap) {
            window.clientModalMap.remove();
        }

        const lat = parseFloat(fields.latitude);
        const lng = parseFloat(fields.longitude);
        const name = fields.fullName || 'Client';

        const map = L.map(mapEl).setView([lat, lng], 14);
        window.clientModalMap = map;

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(map);

        L.marker([lat, lng]).addTo(map).bindPopup(name).openPopup();

        setTimeout(() => map.invalidateSize(), 100);
    }, 200);
});
