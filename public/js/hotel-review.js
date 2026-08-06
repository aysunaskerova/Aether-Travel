function toggleHotelText(d) {
    d.preventDefault();
    const text = document.getElementById('hotelLocation');
    const btn = document.getElementById('readLocationBtn');

    if (text.classList.contains('detailhotel-location-short')) {
        text.classList.remove('detailhotel-location-short');
        text.classList.add('detailhotel-location-full');
        btn.textContent = 'Daha az oxu';
    } else {
        text.classList.remove('detailhotel-location-full');
        text.classList.add('detailhotel-location-short');
        btn.textContent= 'Ətraflı oxu';
    }
}
