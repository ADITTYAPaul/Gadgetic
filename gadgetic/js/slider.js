
let currentIndex = 0;


const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');

// Total number of slides
const totalSlides = slides.length;

// Function to show a specific slide
function showSlide(index) {
    // Hide all slides first
    slides.forEach(slide => {
        slide.classList.remove('active');
    });
    
    // Remove active class from all dots
    dots.forEach(dot => {
        dot.classList.remove('active');
    });
    
    // If index is greater than total slides, go back to first slide
    if (index >= totalSlides) {
        currentIndex = 0;
    }
    
    // If index is less than 0, go to last slide
    if (index < 0) {
        currentIndex = totalSlides - 1;
    }
    
    // Show the current slide
    slides[currentIndex].classList.add('active');
    
    // Highlight the current dot
    dots[currentIndex].classList.add('active');
}

// Function to change slide (Next or Previous)
function changeSlide(direction) {
    currentIndex += direction;
    showSlide(currentIndex);
}

// Function to go to specific slide when dot is clicked
function goToSlide(index) {
    currentIndex = index;
    showSlide(currentIndex);
}

// Auto play slider every 5 seconds
let autoPlayInterval = setInterval(function() {
    currentIndex++;
    showSlide(currentIndex);
}, 5000);

// Stop auto play when user clicks on buttons
function stopAutoPlay() {
    clearInterval(autoPlayInterval);
}

// Restart auto play after 10 seconds
function restartAutoPlay() {
    stopAutoPlay();
    autoPlayInterval = setInterval(function() {
        currentIndex++;
        showSlide(currentIndex);
    }, 5000);
}

// When page loads, show first slide
window.addEventListener('load', function() {
    showSlide(0);
});