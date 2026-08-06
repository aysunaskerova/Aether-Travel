document.addEventListener("DOMContentLoaded", function () {
    let heroIndex = 0;

    let heroSlides = document.getElementsByClassName("hero-slide");
    if (heroSlides.length === 0) return;

    showHeroSlides();

    function showHeroSlides() {
        for (let i = 0; i < heroSlides.length; i++) {
            heroSlides[i].style.display = "none";
        }
        heroIndex++;
        if (heroIndex > heroSlides.length) heroIndex = 1;
        heroSlides[heroIndex - 1].style.display = "flex";
        setTimeout(showHeroSlides, 3000);
    }

    function createPlane() {
        const plane = document.createElement('i');
        plane.classList.add('fa-solid', 'fa-plane');
        const size = Math.random() * 30 + 15;
        const top = Math.random() * 80 + 5;
        const duration = Math.random() * 6 + 7;
        const delay = Math.random() * 10;
        plane.style.cssText = `
            position: fixed;
            font-size: ${size}px;
            top: ${top}%;
            left: -100px;
            color: rgba(255,255,255,0.2);
            z-index: 0;
            pointer-events: none;
            animation: fly ${duration}s ${delay}s linear infinite;
        `;
        document.body.appendChild(plane);
    }

    for (let i = 0; i < 10; i++) {
        createPlane();
    }
});
