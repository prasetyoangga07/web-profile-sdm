import "./bootstrap";

// Import Swiper CSS and JS
import "swiper/swiper-bundle.css";
import Swiper from "swiper/bundle";

// Initialize Swiper when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    const swiper = new Swiper(".mySwiper", {
        loop: true,
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
    });
});
