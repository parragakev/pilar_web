document.addEventListener("DOMContentLoaded", () => {
  const slides = document.querySelectorAll(".slide");
  const prevBtn = document.querySelector(".slider-nav.prev");
  const nextBtn = document.querySelector(".slider-nav.next");
  const dotsContainer = document.querySelector(".slider-dots");

  let current = 0;

  // Crear los puntitos
  slides.forEach((_, i) => {
    const dot = document.createElement("button");
    dot.classList.add("dot");
    if (i === 0) dot.classList.add("is-active");
    dot.addEventListener("click", () => goToSlide(i));
    dotsContainer.appendChild(dot);
  });

  const dots = document.querySelectorAll(".dot");

  // Función: mostrar una sola slide
  function showSlide(index) {
    slides.forEach((s, i) => {
      s.classList.toggle("is-active", i === index);
    });
    dots.forEach((d, i) => {
      d.classList.toggle("is-active", i === index);
    });
  }

  // Avanzar / retroceder
  function nextSlide() {
    current = (current + 1) % slides.length;
    showSlide(current);
  }

  function prevSlide() {
    current = (current - 1 + slides.length) % slides.length;
    showSlide(current);
  }

  function goToSlide(index) {
    current = index;
    showSlide(current);
  }

  // Eventos botones
  nextBtn.addEventListener("click", nextSlide);
  prevBtn.addEventListener("click", prevSlide);

  // Auto-play cada 4 segundos
  setInterval(nextSlide, 4000);
});
