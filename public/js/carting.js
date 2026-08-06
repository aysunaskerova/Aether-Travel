document.addEventListener("DOMContentLoaded", function () {
    let slideIndex = 0;

    let slides = document.getElementsByClassName("carting-slide");
    if (slides.length === 0) return; //

    showSlides();

    function showSlides() {
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";
        }
        slideIndex++;
        if (slideIndex > slides.length) slideIndex = 1;
        slides[slideIndex - 1].style.display = "flex";
        setTimeout(showSlides, 4000);
    }
});
