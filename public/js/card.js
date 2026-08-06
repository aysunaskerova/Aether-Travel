document.querySelectorAll('.card-slider').forEach(function(slider) {
    let slideIndex = 0;
    let slides = slider.querySelectorAll('.slide');

    slider.querySelector('.next').addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        slides[slideIndex].classList.remove('active');
        slideIndex = (slideIndex + 1) % slides.length;
        slides[slideIndex].classList.add('active');
    });

    slider.querySelector('.prev').addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        slides[slideIndex].classList.remove('active');
        slideIndex = (slideIndex - 1 + slides.length) % slides.length;
        slides[slideIndex].classList.add('active');
    });
});

function openVideo(e) {
    e.preventDefault();
    let modal = document.getElementById('videoModal');
    let frame = document.getElementById('videoFrame');
    frame.src = "https://www.youtube.com/embed/RBwqravYIQo?autoplay=1";
    modal.style.display = 'flex';
}

function closeVideo() {
    document.getElementById('videoModal').style.display = 'none';
    document.getElementById('videoFrame').src = "";
}
