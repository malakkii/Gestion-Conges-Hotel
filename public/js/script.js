function startSlideshow() {
  const images = document.querySelectorAll('.slideshow img');
  let currentImageIndex = 0;

  setInterval(() => {
    images[currentImageIndex].classList.remove('active');
    currentImageIndex = (currentImageIndex + 1) % images.length;
    images[currentImageIndex].classList.add('active');
  }, 1000); // Change the duration (in milliseconds) between transitions as needed
}

startSlideshow();
