// Lazy load hero images
(function() {
    const heroImages = document.querySelectorAll('.hero-image[data-bg]');
    
    if (heroImages.length > 0) {
        // Первое изображение загружаем сразу (critical)
        const firstImage = heroImages[0];
        if (firstImage) {
            const bgUrl = firstImage.getAttribute('data-bg');
            if (bgUrl) {
                const img = new Image();
                img.onload = function() {
                    firstImage.style.backgroundImage = `url('${bgUrl}')`;
                    firstImage.classList.add('loaded');
                };
                img.src = bgUrl;
            }
        }
        
        // Остальные изображения загружаем через Intersection Observer (lazy)
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const bgUrl = element.getAttribute('data-bg');
                    if (bgUrl) {
                        const img = new Image();
                        img.onload = function() {
                            element.style.backgroundImage = `url('${bgUrl}')`;
                            element.classList.add('loaded');
                        };
                        img.src = bgUrl;
                        observer.unobserve(element);
                    }
                }
            });
        }, {
            rootMargin: '50px'
        });
        
        // Наблюдаем за всеми кроме первого
        heroImages.forEach((img, index) => {
            if (index > 0) {
                imageObserver.observe(img);
            }
        });
    }
})();

// Testimonials Carousel
(function() {
    const carousel = document.querySelector('.testimonials-carousel');
    const prevBtn = document.querySelector('.testimonials-nav-prev');
    const nextBtn = document.querySelector('.testimonials-nav-next');
    const cards = document.querySelectorAll('.testimonial-card');
    const carouselWrapper = document.querySelector('.testimonials-carousel-wrapper');
    const clientImage = carousel ? carousel.getAttribute('data-client-image') : null;
    
    if (!carousel || !prevBtn || !nextBtn || cards.length === 0) return;
    
    let currentIndex = 0;
    let hoverOverlay = null;
    
    // Get card dimensions
    function getCardDimensions() {
        if (cards.length === 0) return { width: 332.8, gap: 10 };
        const firstCard = cards[0];
        const cardStyle = window.getComputedStyle(firstCard);
        const cardRect = firstCard.getBoundingClientRect();
        const cardWidth = cardRect.width || parseFloat(cardStyle.width) || 332.8;
        // Get gap from carousel computed style
        const carouselStyle = window.getComputedStyle(carousel);
        const gap = parseFloat(carouselStyle.gap) || 10;
        return { width: cardWidth, gap: gap };
    }
    
    // Calculate visible cards
    function getVisibleCards() {
        const wrapperWidth = carouselWrapper.offsetWidth;
        const { width, gap } = getCardDimensions();
        return Math.floor(wrapperWidth / (width + gap));
    }
    
    // Update carousel position
    function updateCarousel() {
        const { width, gap } = getCardDimensions();
        const translateX = -currentIndex * (width + gap);
        carousel.style.transform = `translateX(${translateX}px)`;
        
        // Update button states
        const visibleCards = getVisibleCards();
        const maxIndex = Math.max(0, cards.length - visibleCards);
        
        prevBtn.disabled = currentIndex === 0;
        nextBtn.disabled = currentIndex >= maxIndex;
        
        if (prevBtn.disabled) {
            prevBtn.style.opacity = '0.5';
            prevBtn.style.cursor = 'not-allowed';
        } else {
            prevBtn.style.opacity = '1';
            prevBtn.style.cursor = 'pointer';
        }
        
        if (nextBtn.disabled) {
            nextBtn.style.opacity = '0.5';
            nextBtn.style.cursor = 'not-allowed';
        } else {
            nextBtn.style.opacity = '1';
            nextBtn.style.cursor = 'pointer';
        }
    }
    
    // Navigation handlers
    prevBtn.addEventListener('click', function(e) {
        e.preventDefault();
        if (currentIndex > 0) {
            currentIndex--;
            updateCarousel();
        }
    });
    
    nextBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const visibleCards = getVisibleCards();
        const maxIndex = Math.max(0, cards.length - visibleCards);
        if (currentIndex < maxIndex) {
            currentIndex++;
            updateCarousel();
        }
    });
    
    // Hover effect is now handled by CSS for .testimonial-card-video-hover
    
    // Initialize
    updateCarousel();
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            const visibleCards = getVisibleCards();
            const maxIndex = Math.max(0, cards.length - visibleCards);
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
            updateCarousel();
        }, 250);
    });
})();

// About Hero Slider - Auto Slide
(function() {
    // Wait for DOM to be fully loaded
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAutoSlider);
    } else {
        initAutoSlider();
    }
    
    function initAutoSlider() {
        const slider = document.querySelector('#aboutHeroSlider');
        const slides = document.querySelectorAll('.about-hero-slide');
        
        if (!slider || slides.length === 0) return;
        
        let currentIndex = 0;
        const totalSlides = slides.length;
        let autoSlideInterval = null;
        const slideInterval = 4000; // 4 seconds
        
        // Get gap from slider
        function getGap() {
            const sliderStyle = window.getComputedStyle(slider);
            const gapValue = sliderStyle.gap || sliderStyle.columnGap || '18px';
            return parseFloat(gapValue) || 18;
        }
        
        // Calculate total width up to a certain index
        function calculateTranslateX(index) {
            let translateX = 0;
            const gap = getGap();
            
            for (let i = 0; i < index && i < slides.length; i++) {
                const slide = slides[i];
                if (!slide) continue;
                
                const slideRect = slide.getBoundingClientRect();
                const slideWidth = slideRect.width || 0;
                
                // Fallback to computed style if getBoundingClientRect fails
                if (slideWidth === 0) {
                    const style = window.getComputedStyle(slide);
                    const width = parseFloat(style.width) || 700;
                    translateX += width + gap;
                } else {
                    translateX += slideWidth + gap;
                }
            }
            
            return -translateX;
        }
        
        // Get maximum scrollable index (show 3 slides at a time on desktop, 1 on mobile)
        function getMaxIndex() {
            if (window.innerWidth <= 544) {
                return totalSlides - 1; // Mobile: show 1 slide
            } else {
                return totalSlides - 3; // Desktop: show 3 slides
            }
        }
        
        // Update slider position
        function updateSlider() {
            // Force a reflow to ensure dimensions are correct
            void slider.offsetHeight;
            
            const translateX = calculateTranslateX(currentIndex);
            slider.style.transform = `translateX(${translateX}px)`;
        }
        
        // Move to next slide
        function nextSlide() {
            const maxIndex = getMaxIndex();
            currentIndex = (currentIndex + 1) % (maxIndex + 1);
            updateSlider();
        }
        
        // Start auto slide
        function startAutoSlide() {
            stopAutoSlide(); // Clear any existing interval
            autoSlideInterval = setInterval(nextSlide, slideInterval);
        }
        
        // Stop auto slide
        function stopAutoSlide() {
            if (autoSlideInterval) {
                clearInterval(autoSlideInterval);
                autoSlideInterval = null;
            }
        }
        
        // Pause on hover
        slider.addEventListener('mouseenter', stopAutoSlide);
        slider.addEventListener('mouseleave', startAutoSlide);
        
        // Initialize with a small delay to ensure rendering
        setTimeout(function() {
            updateSlider();
            startAutoSlide();
        }, 500);
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', function() {
            stopAutoSlide();
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const maxIndex = getMaxIndex();
                if (currentIndex > maxIndex) {
                    currentIndex = 0;
                }
                updateSlider();
                startAutoSlide();
            }, 250);
        });
    }
})();

// Umzug Testimonials Carousel
(function() {
    const carouselWrapper = document.querySelector('.umzug-testimonials-carousel-wrapper');
    const carousel = document.querySelector('.umzug-testimonials-carousel');
    const cards = document.querySelectorAll('.umzug-testimonial-card');
    const dots = document.querySelectorAll('.umzug-pagination-dot');
    
    if (!carouselWrapper || !carousel || cards.length === 0 || dots.length === 0) return;
    
    let currentIndex = 0; // Start at first card
    let visibleCards = 3;
    
    // Calculate visible cards based on screen size
    function updateVisibleCards() {
        const width = window.innerWidth;
        if (width <= 768) {
            visibleCards = 1; // Mobile: show 1 card
        } else if (width <= 1200) {
            visibleCards = 2; // Tablet: show 2 cards
        } else {
            visibleCards = 3; // Desktop: show 3 cards
        }
    }
    
    // Get card dimensions
    function getCardDimensions() {
        if (cards.length === 0) return { width: 403.85, gap: 24.23 };
        const firstCard = cards[0];
        const cardRect = firstCard.getBoundingClientRect();
        let cardWidth = cardRect.width;
        
        // Fallback to computed style if getBoundingClientRect returns 0
        if (!cardWidth || cardWidth === 0) {
            const cardStyle = window.getComputedStyle(firstCard);
            cardWidth = parseFloat(cardStyle.width) || 403.85;
        }
        
        const carouselStyle = window.getComputedStyle(carousel);
        const gap = parseFloat(carouselStyle.gap) || 24.23;
        return { width: cardWidth, gap: gap };
    }
    
    // Update carousel position
    function updateCarousel() {
        updateVisibleCards();
        const { width, gap } = getCardDimensions();
        
        // On tablet, we want to show 2 cards at a time, starting from currentIndex
        // So translateX should be calculated based on currentIndex
        const translateX = -currentIndex * (width + gap);
        carousel.style.transform = `translateX(${translateX}px)`;
        
        // Update pagination dots
        // Calculate which dot should be active based on current index and visible cards
        let activeDotIndex = 0;
        if (visibleCards === 1) {
            // Mobile: each dot represents one card
            activeDotIndex = currentIndex;
        } else if (visibleCards === 2) {
            // Tablet: show 2 cards at a time, dots represent starting positions
            activeDotIndex = Math.min(currentIndex, dots.length - 1);
        } else {
            // Desktop: all cards visible, but dots still work for navigation
            activeDotIndex = Math.min(currentIndex, dots.length - 1);
        }
        
        dots.forEach((dot, index) => {
            if (index === activeDotIndex) {
                dot.classList.add('umzug-pagination-dot-active');
            } else {
                dot.classList.remove('umzug-pagination-dot-active');
            }
        });
    }
    
    // Pagination dot click handlers
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            updateVisibleCards();
            if (visibleCards === 1) {
                // Mobile: show card at index
                currentIndex = index;
            } else if (visibleCards === 2) {
                // Tablet: show 2 cards starting from index
                // Make sure we don't go beyond available cards (max 2 cards can be shown)
                const maxIndex = Math.max(0, cards.length - visibleCards);
                currentIndex = Math.min(index, maxIndex);
            } else {
                // Desktop: all 3 cards visible, dots just for indication
                currentIndex = 0;
            }
            updateCarousel();
        });
    });
    
    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            updateVisibleCards();
            const maxIndex = Math.max(0, cards.length - visibleCards);
            if (currentIndex > maxIndex) {
                currentIndex = maxIndex;
            }
            updateCarousel();
        }, 250);
    });
    
    // Auto-slide functionality
    let autoSlideInterval = null;
    function startAutoSlide() {
        if (autoSlideInterval) return;
        autoSlideInterval = setInterval(function() {
            updateVisibleCards();
            // Calculate max index based on visible cards
            const maxIndex = visibleCards === 1 ? cards.length - 1 : 
                           visibleCards === 2 ? cards.length - 2 : 
                           0; // Desktop shows all, so no need to slide
            if (maxIndex > 0) {
                currentIndex = (currentIndex + 1) % (maxIndex + 1);
            } else {
                currentIndex = (currentIndex + 1) % dots.length;
            }
            updateCarousel();
        }, 5000);
    }
    
    function stopAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
            autoSlideInterval = null;
        }
    }
    
    // Pause on hover
    if (carouselWrapper) {
        carouselWrapper.addEventListener('mouseenter', stopAutoSlide);
        carouselWrapper.addEventListener('mouseleave', startAutoSlide);
    }
    
    // Initialize
    updateVisibleCards();
    currentIndex = 0; // Reset to first card
    updateCarousel();
    startAutoSlide();
})();

