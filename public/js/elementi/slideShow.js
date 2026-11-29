var slideIndex = 1; // inizia a 1
var slidesWrapper, slides, timer;

document.addEventListener("DOMContentLoaded", function () {
    initSlides();
});

function initSlides() {
    slidesWrapper = document.querySelector(".slides-wrapper");
    slides = document.getElementsByClassName("mySlides");

    if (slides.length > 0) {
        showSlides(slideIndex);
    }
}

// Funzione per la navigazione manuale e automatica
function plusSlides(n) {
    clearTimeout(timer);
    showSlides(slideIndex += n);
}

function showSlides(n) {
    if (n > slides.length) { slideIndex = 1 }
    if (n < 1) { slideIndex = slides.length }

    // Muove le slide
    if (slidesWrapper) {
        slidesWrapper.style.transform = "translateX(" + (-(slideIndex - 1) * 100) + "%)";
    }

    // Auto avanzamento
    timer = setTimeout(function () {
        plusSlides(1);
    }, 4000); // Change image every 4 seconds
}
