// accordion


$(document).ready(function () {
  // Initialize the Owl Carousel
  var owl = $(".owl-carousel").owlCarousel({
      items: 1,                // Number of items displayed
      loop: true,              // Infinite loop
      margin:10,
      autoplay: true,          // Auto play the carousel
      autoplayTimeout: 3000,   // Delay between transitions (in ms)
      smartSpeed: 1000,        // Smooth transition speed
      nav: false,              // Hide default nav
      dots: false,             // Hide default dots
  });

  // Custom Navigation Buttons
  $("#prevButton").click(function () {
      owl.trigger('prev.owl.carousel'); // Move to previous slide
  });

  $("#nextButton").click(function () {
      owl.trigger('next.owl.carousel'); // Move to next slide
  });
});

    document.addEventListener('DOMContentLoaded', function() {
      const accordionItems = document.querySelectorAll('.accordion-item');
      const accordionImage = document.getElementById('accordionImage');
      let currentImageSrc = accordionImage.src;
  
      function changeImage(newSrc) {
          // Slide the current image down and fade it out
          accordionImage.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
          accordionImage.style.transform = 'translateY(-100%)';
          accordionImage.style.opacity = '0';
  
          setTimeout(() => {
              // Change image source and reset position
              accordionImage.src = newSrc;
              accordionImage.style.transition = 'none'; // Disable transition temporarily to reset the position
              accordionImage.style.transform = 'translateY(100%)';
              accordionImage.style.opacity = '0';
  
              // Small delay to ensure the new image is in place before starting the transition
              requestAnimationFrame(() => {
                  // Slide the new image up from the bottom and fade it in
                  setTimeout(() => {
                      accordionImage.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
                      accordionImage.style.transform = 'translateY(0)';
                      accordionImage.style.opacity = '1';
                  }, 50); // Allow time for the reset to complete
              });
          }, 500); // Match the transition duration
      }
  
      // Add click event listeners to all accordion items
      accordionItems.forEach(item => {
          item.addEventListener('click', function() {
              // Remove active class from all items
              accordionItems.forEach(i => i.classList.remove('active'));
  
              // Add active class to clicked item
              this.classList.add('active');
  
              // Get new image source from data attribute
              const newImageSrc = this.getAttribute('data-image');
  
              // Only change if it's a different image
              if (newImageSrc !== currentImageSrc) {
                  changeImage(newImageSrc);
                  currentImageSrc = newImageSrc;
              }
          });
      });
  });
  



    document.addEventListener('DOMContentLoaded', () => {
      // Select the toggle button and the mobile menu
      const toggleButton = document.querySelector('[data-collapse-toggle="mobile-menu"]');
      const mobileMenu = document.getElementById('mobile-menu');
  
      if (toggleButton && mobileMenu) {
          // Add click event listener to the toggle button
          toggleButton.addEventListener('click', () => {
              // Toggle aria-expanded attribute
              const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';
              toggleButton.setAttribute('aria-expanded', !isExpanded);
  
              // Toggle the 'hidden' class on the mobile menu
              mobileMenu.classList.toggle('hidden');
          });
      }
  });
  
