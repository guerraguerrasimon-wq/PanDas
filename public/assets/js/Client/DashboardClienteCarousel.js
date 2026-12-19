(function () {
  "use strict";

  const track = document.querySelector("#promo-track");
  const controls = document.querySelector("#promo-dots");
  if (!track || !controls) return;

  const slides = Array.from(track.children);
  const buttons = Array.from(controls.querySelectorAll("button"));
  if (!slides.length || slides.length !== buttons.length) return;

  let frame = 0;
  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");

  function updateActiveSlide() {
    frame = 0;
    const trackCenter = track.getBoundingClientRect().left + track.clientWidth / 2;
    let activeIndex = 0;
    let nearestDistance = Infinity;

    slides.forEach((slide, index) => {
      const rect = slide.getBoundingClientRect();
      const distance = Math.abs(rect.left + rect.width / 2 - trackCenter);
      if (distance < nearestDistance) {
        nearestDistance = distance;
        activeIndex = index;
      }
    });

    buttons.forEach((button, index) => {
      const active = index === activeIndex;
      button.classList.toggle("on", active);
      button.setAttribute("aria-pressed", String(active));
    });
  }

  track.addEventListener("scroll", () => {
    if (frame) return;
    frame = window.requestAnimationFrame(updateActiveSlide);
  }, { passive: true });

  buttons.forEach((button, index) => {
    button.addEventListener("click", () => {
      const slide = slides[index];
      const left = slide.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
      track.scrollTo({ left, behavior: reducedMotion.matches ? "auto" : "smooth" });
    });
  });

  window.addEventListener("resize", updateActiveSlide, { passive: true });
  updateActiveSlide();
})();
