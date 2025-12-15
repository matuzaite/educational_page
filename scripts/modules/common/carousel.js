document.addEventListener("DOMContentLoaded", () => {
  let currentIndex = 0;
  const items = document.querySelectorAll(".carousel-item");

  const showCarouselItem = (index) => {
    items.forEach((item, i) => {
      item.classList.remove("active");
      if (i === index) {
        item.classList.add("active");
      }
    });
  };

  const moveCarousel = (step) => {
    currentIndex = (currentIndex + step + items.length) % items.length;
    showCarouselItem(currentIndex);
  };

  // Interval for autoplay every 3 seconds
  const autoplayCarousel = () => {
    setInterval(() => {
      moveCarousel(1);
    }, 3000);
  };

  // Start autoplay
  autoplayCarousel();
});
