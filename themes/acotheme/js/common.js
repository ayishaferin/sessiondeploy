
/* ================= PANORAMA SLIDER ================= */
(function () {
    'use strict';

    const slider = document.querySelector('.inner-slider');
    const sliderWrapper = document.querySelector('.slider-wrapper');
    const prevBtn = document.getElementById('pano-prev');
    const nextBtn = document.getElementById('pano-next');

    if (!slider || !prevBtn || !nextBtn || !sliderWrapper) return;

    let currentPosition = 0;
    let singleSetWidth = 0;

    function cloneImages() {
        const images = Array.from(slider.children);
        images.forEach(img => slider.appendChild(img.cloneNode(true)));
    }

    function calculateSetWidth() {
        const images = slider.querySelectorAll('img');
        singleSetWidth = 0;
        for (let i = 0; i < images.length / 2; i++) {
            singleSetWidth += images[i].offsetWidth;
        }
    }

    function slideTo(position) {
        currentPosition = position;
        slider.style.transform = `translateX(-${currentPosition}px)`;
        checkLoop();
    }

    function checkLoop() {
        if (currentPosition >= singleSetWidth) currentPosition -= singleSetWidth;
        if (currentPosition < 0) currentPosition += singleSetWidth;
        slider.style.transform = `translateX(-${currentPosition}px)`;
    }

    prevBtn.onclick = () => slideTo(currentPosition - 200);
    nextBtn.onclick = () => slideTo(currentPosition + 200);

    window.addEventListener('load', function () {
        cloneImages();
        setTimeout(function () {
            calculateSetWidth();
            slideTo(0);
        }, 300);
    });

    window.addEventListener('resize', calculateSetWidth);

})();



const track = document.getElementById("carouselTrack");
const prevBtn = document.getElementById("prevBtn");
const nextBtn = document.getElementById("nextBtn");
const cards = document.querySelectorAll(".team-card");

let currentIndex = 0;
let cardsPerView = 4;

function updateCardsPerView() {
  if (window.innerWidth <= 480) {
    cardsPerView = 1;
  } else if (window.innerWidth <= 768) {
    cardsPerView = 2;
  } else if (window.innerWidth <= 1200) {
    cardsPerView = 4; // ✅ laptop also 4
  } else {
    cardsPerView = 4;
  }
}

function updateCarousel() {
  const cardWidth = cards[0].offsetWidth;
  const gap = 30;
  const offset = currentIndex * (cardWidth + gap);
  track.style.transform = `translateX(-${offset}px)`; // ✅ fixed with backticks

  prevBtn.disabled = currentIndex === 0;
  nextBtn.disabled = currentIndex >= cards.length - cardsPerView;
}

prevBtn.addEventListener("click", () => {
  if (currentIndex > 0) {
    currentIndex--;
    updateCarousel();
  }
});

nextBtn.addEventListener("click", () => {
  if (currentIndex < cards.length - cardsPerView) {
    currentIndex++;
    updateCarousel();
  }
});

window.addEventListener("resize", () => {
  updateCardsPerView();
  currentIndex = Math.min(currentIndex, cards.length - cardsPerView);
  updateCarousel();
});

updateCardsPerView();
updateCarousel();












    //
// ____________________________________secion10___________________________________________
const testimonials = [
  {
    img: "https://i.pravatar.cc/60?img=5",
    name: "Sara",
    location: "Homeowner, Hyderabad",
    text: "Working with <a href='#'>YRK Group</a> was one of the best decisions we made. From concept to completion, their team was professional, communicative, and incredibly efficient. The final result exceeded our expectations."
  },
  {
    img: "https://i.pravatar.cc/60?img=6",
    name: "Amit",
    location: "Architect, Delhi",
    text: "The YRK Group team transformed our vision into reality flawlessly. Their professionalism and creativity stood out at every stage of the project. and incredibly efficient. The final result exceeded our expectations."
  },
  {
    img: "https://i.pravatar.cc/60?img=7",
    name: "Riya",
    location: "Designer, Mumbai",
    text: "Exceptional service from start to finish! The YRK Group made everything effortless and delivered beyond what we expected. and incredibly efficient. The final result exceeded our expectations.result exceeded our expectations."
  }
];

let index = 0;
const img = document.getElementById("user-img");
const nameEl = document.getElementById("user-name");
const locationEl = document.getElementById("user-location");
const textEl = document.getElementById("user-text");

document.getElementById("next").addEventListener("click", () => {
  index = (index + 1) % testimonials.length;
  updateTestimonial();
});

document.getElementById("prev").addEventListener("click", () => {
  index = (index - 1 + testimonials.length) % testimonials.length;
  updateTestimonial();
});

function updateTestimonial() {
  img.src = testimonials[index].img;
  nameEl.textContent = testimonials[index].name;
  locationEl.textContent = testimonials[index].location;
  textEl.innerHTML = testimonials[index].text;
}