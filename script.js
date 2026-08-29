
// // <!-- JS for dropdown toggle -->

// document.addEventListener("DOMContentLoaded", () => {
//       const dropdownToggle = document.querySelector(".dropdown-toggle");
//       const dropdownMenu = document.querySelector(".dropdown-menu");

//       // Toggle dropdown on click
//       dropdownToggle.addEventListener("click", (e) => {
//         e.preventDefault();
//         dropdownMenu.classList.toggle("show");
//       });

//       // Close dropdown if clicked outside
//       document.addEventListener("click", (e) => {
//         if (!e.target.closest(".dropdown")) {
//           dropdownMenu.classList.remove("show");
//         }
//       });

//       // Also show dropdown on hover (desktop)
//       const dropdown = document.querySelector(".dropdown");
//       dropdown.addEventListener("mouseenter", () => {
//         dropdownMenu.classList.add("show");
//       });
//       dropdown.addEventListener("mouseleave", () => {
//         dropdownMenu.classList.remove("show");
//       });
//     });

// -----------------------------------------------
const slide = document.getElementById('slide');
const nextBtn = document.getElementById('next');
const prevBtn = document.getElementById('prev');

function nextSlide() {
  let lists = document.querySelectorAll('.item');
  slide.appendChild(lists[0]);
}

function prevSlide() {
  let lists = document.querySelectorAll('.item');
  slide.prepend(lists[lists.length - 1]);
}


// Button clicks
nextBtn.onclick = () => {
  nextSlide();
  resetAutoSlide();
};
prevBtn.onclick = () => {
  prevSlide();
  resetAutoSlide();
};

// Auto slide every 0.5s
let autoSlide = setInterval(nextSlide, 6000);

// Reset when clicking buttons (so it feels smooth)
function resetAutoSlide() {
  clearInterval(autoSlide);
  autoSlide = setInterval(nextSlide, 6000);
}

//--------------- partners -----------

document.addEventListener("DOMContentLoaded", () => {
    const testimonials = document.querySelectorAll('.testimonial-card');
    let index = 0;

    const showTestimonial = (i) => {
        testimonials.forEach((t, idx) => {
            t.classList.toggle('active', idx === i);
        });
    };

    document.getElementById('next-testimonial').onclick = () => {
        index = (index + 1) % testimonials.length;
        showTestimonial(index);
    };

    document.getElementById('prev-testimonial').onclick = () => {
        index = (index - 1 + testimonials.length) % testimonials.length;
        showTestimonial(index);
    };

    // Auto slide every 7 seconds
    setInterval(() => {
        index = (index + 1) % testimonials.length;
        showTestimonial(index);
    }, 7000);

    showTestimonial(index);
});

//-------------- customer testimonial 

  document.addEventListener("DOMContentLoaded", () => {
    const track = document.querySelector(".carousel__track");
    const cards = document.querySelectorAll(".testimonial-card");


    const cardCount = cards.length;
    const angle = 360 / cardCount;
    let index = 0;

    // Position cards in 3D circle
    cards.forEach((card, i) => {
      const rotation = angle * i;
      card.style.transform = `rotateY(${rotation}deg) translateZ(500px)`;
    });

    function updateActiveCard() {
      cards.forEach((c, i) => {
        c.classList.remove("active");
        if (i === index) c.classList.add("active");
      });
    }

    function rotateCarousel() {
      const rotation = -angle * index;
      track.style.transform = `translateZ(-500px) rotateY(${rotation}deg)`;
      updateActiveCard();
    }

    // Auto rotate every 6 seconds
    setInterval(() => {
      index = (index + 1) % cardCount;
      rotateCarousel();
    }, 4000);

    updateActiveCard();
  });

//--------------- Back to Top button
document.addEventListener("DOMContentLoaded", () => {
    const backToTop = document.getElementById("backToTop");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 300) {
            backToTop.style.display = "block";
        } else {
            backToTop.style.display = "none";
        }
    });

    backToTop.addEventListener("click", () => {
        window.scrollTo({
            top: 0,
            behavior: "smooth"
        });
    });
});

// Scroll reveal animations
document.addEventListener("DOMContentLoaded", () => {
  const revealElements = document.querySelectorAll(
    ".services, .featured-cars, .testimonials, .partners, .footer"
  );

  const revealOnScroll = () => {
    const triggerBottom = window.innerHeight * 0.85;

    revealElements.forEach((el) => {
      const boxTop = el.getBoundingClientRect().top;
      if (boxTop < triggerBottom) {
        el.classList.add("show");
      }
    });
  };

  window.addEventListener("scroll", revealOnScroll);
  revealOnScroll();
});
 

  //------------------------- home ends here---------------
  //                                                       // 
  //                                                       //
  //                                                       //  
  //                                                       // 
  //                                                       //  
  //                                                       // 
  //                                                       //  
  //                                                       // 
  //                                                       //  
  //                                                       // 
  //----------------------------ABout starts here------------
  
 document.addEventListener("DOMContentLoaded", () => {
  const statsSection = document.querySelector(".stats");
  const counters = document.querySelectorAll(".counter");

  if (!statsSection || !counters.length) return;

  // Counter animation function
  function animateCounter(counter, duration = 2000) {
    const target = +counter.getAttribute("data-target");
    const start = 0;
    let startTime = null;

    function update(timestamp) {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      counter.textContent = Math.floor(progress * (target - start) + start);

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        counter.textContent = target; // ensure exact number at end
      }
    }

    requestAnimationFrame(update);
  }

  // Use IntersectionObserver to trigger animation once when visible
  const observer = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          counters.forEach(counter => {
            if (!counter.dataset.animated) {
              animateCounter(counter, 2000); // 2s animation
              counter.dataset.animated = "true";
            }
          });
          observer.unobserve(statsSection); // run only once
        }
      });
    },
    { threshold: 0.3 } // 30% of section visible = trigger
  );

  observer.observe(statsSection);
});
