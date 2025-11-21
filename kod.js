//blur header slike kroz skrolanje
window.addEventListener('scroll', function () {
    var skrol = window.scrollY;
    var headerStudio = document.querySelector('.header .studio');
    if (headerStudio) {
        var headerStudioHeight = headerStudio.clientHeight;
        if (skrol > headerStudioHeight * 0.3) {
            headerStudio.classList.add('blur');
        } else {
            headerStudio.classList.remove('blur');
        }
    }

    var carouselSlide = document.querySelector('.carousel.slide');
    if (carouselSlide) {
        var carouselSlideHeight = carouselSlide.clientHeight;
        if (skrol > carouselSlideHeight * 0.3) {
            carouselSlide.classList.add('blur');
        } else {
            carouselSlide.classList.remove('blur');
        }
    }
});






//menjanje logo slika
document.addEventListener("DOMContentLoaded", function () {
    const logo = document.getElementById("logo");
    const slike = ["slike/logo1.png", "slike/logo2.png", "slike/logo3.png", "slike/logo4.png", "slike/logo5.png", "slike/logo6.png"];
    let currentIndex = 0;

    function preloadImages() {
        for (let i = 0; i < slike.length; i++) {
            const slicica = new Image();
            slicica.src = slike[i];
        }
    }

    function cycleImages() {
        currentIndex = (currentIndex + 1) % slike.length;
        logo.src = slike[currentIndex];
    }

    preloadImages();
    setInterval(cycleImages, 400);
});






//navbar sticky i logo shuffle
window.addEventListener('scroll', function () {
    var skrol = window.scrollY;
    var navbar = document.querySelector('.navbar');
    var logoContainer = document.querySelector('.logo-container');

    if (skrol > 100) {
        navbar.classList.add('sticky');
        logoContainer.classList.add('hide-logo');
    } else {
        navbar.classList.remove('sticky');
        logoContainer.classList.remove('hide-logo');
    }
});




// style za kruzic na kursoru
window.addEventListener('mousemove', function () {
    var checkbox = document.querySelector('.form-check-input');
    var circles = document.querySelectorAll('.circle');

    circles.forEach(function(circle) {
        if (checkbox.checked) {
            circle.style.backgroundColor = 'white';
        } else {
            circle.style.backgroundColor = 'black';
        }
    });
});





