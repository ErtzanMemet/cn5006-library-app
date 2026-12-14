/**
 * @file Χάρτης Leaflet στη δημόσια σελίδα.
 *
 * Οι συντεταγμένες και η διεύθυνση έρχονται από data,
 * ώστε η τοποθεσία να ορίζεται σε ένα μόνο σημείο.
 */
'use strict';

/**
 * Δημιουργεί τον χάρτη με πλακίδια OpenStreetMap και marker στη βιβλιοθήκη.
 *
 * @param {HTMLElement} element Το στοιχείο που περιέχει τον χάρτη.
 * @returns {L.Map|null} Ο χάρτης Leaflet, ή null αν δεν φορτώθηκε το Leaflet.
 */
function initLibraryMap(element) {
    if (typeof L === 'undefined') {
        return null;
    }

    const lat = parseFloat(element.dataset.lat);
    const lng = parseFloat(element.dataset.lng);
    const zoom = 16;

    element.innerHTML = '';
    const map = L.map(element, { scrollWheelZoom: false }).setView([lat, lng], zoom);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Φτιάχνουμε το popup με DOM text nodes, όχι με strings HTML.
    const popup = document.createElement('div');
    const name = document.createElement('strong');
    name.textContent = element.dataset.name;
    popup.appendChild(name);
    popup.appendChild(document.createElement('br'));
    popup.appendChild(document.createTextNode(element.dataset.address));

    L.marker([lat, lng], { title: element.dataset.name })
        .addTo(map)
        .bindPopup(popup)
        .openPopup();

    return map;
}

document.addEventListener('DOMContentLoaded', function () {
    const element = document.getElementById('library-map');
    if (element) {
        initLibraryMap(element);
    }
});
