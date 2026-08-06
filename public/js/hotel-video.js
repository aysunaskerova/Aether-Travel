function toggleText(e) {
    e.preventDefault();
    const text = document.getElementById('hotelText');
    const btn = document.getElementById('readMoreBtn');

    if (text.classList.contains('hotel-text-short')) {
        text.classList.remove('hotel-text-short');
        text.classList.add('hotel-text-full');
        btn.textContent = 'Daha az oxu';
    } else {
        text.classList.remove('hotel-text-full');
        text.classList.add('hotel-text-short');
        btn.textContent = 'Ətraflı oxu';
    }
}


function openHotelVideo(b) {
    b.preventDefault();
    let modal = document.getElementById('hotelModal');
    let frame = document.getElementById('hotelFrame');
    frame.src = "https://www.youtube.com/embed/Vd9-TE7bCEY?autoplay=1";
    modal.style.display = 'flex';
}

function closeHotelVideo() {
    document.getElementById('hotelModal').style.display = 'none';
    document.getElementById('hotelFrame').src = "";
}
