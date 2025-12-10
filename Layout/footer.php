<?php
require_once __DIR__ . '/../components/Image.php';
?>
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-main">
                    <div class="footer-left">
                        <div class="footer-logo">
                            <?php echo Image::render('/assets/images/footer_logo.svg'); ?>
                        </div>
                        <div class="footer-newsletter">
                            <h3 class="footer-newsletter-title">Abonnieren Sie unseren Newsletter.</h3>
                            <form class="footer-newsletter-form" action="#" method="POST">
                                <input type="email" class="footer-newsletter-input" placeholder="Geben Sie Ihre E-Mail-Adresse ein" required>
                                <button type="submit" class="footer-newsletter-button">Abonnieren!</button>
                            </form>
                        </div>
                    </div>
                    <div class="footer-right">
                        <h3 class="footer-nav-title">Seiten</h3>
                        <div class="footer-nav-links">
                            <div class="footer-nav-column">
                                <a href="/" class="footer-nav-link">Startseite</a>
                                <a href="/ueber-uns/" class="footer-nav-link">Über uns</a>
                                <a href="/services/" class="footer-nav-link">Services</a>
                            </div>
                            <div class="footer-nav-column">
                                <a href="/einzugsgebiete/" class="footer-nav-link">Standorte</a>
                                <a href="/kontakt/" class="footer-nav-link">Kontakt</a>
                                <a href="/datenschutz/" class="footer-nav-link">Datenschutzerklärung</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="footer-divider"></div>
                <div class="footer-bottom">
                    <div class="footer-copyright">
                        <span>Gestaltet von </span>
                        <a href="https://webestica.com" target="_blank" rel="noopener">Webestica</a>
                        <span>, unterstützt von </span>
                        <a href="https://webflow.com" target="_blank" rel="noopener">Webflow</a>
                        <span> Entwickelt von </span>
                        <?php echo Image::render('/assets/images/develop.svg', '', ['class' => 'footer-develop-logo']); ?>
                        <a href="https://sykors.media" target="_blank" rel="noopener">Sykors Media</a>
                    </div>
                    <div class="footer-social">
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/facebook.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>Facebook</span>
                        </a>
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/linkedin.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>LinkedIn</span>
                        </a>
                        <a href="#" class="footer-social-link" target="_blank" rel="noopener">
                            <?php echo Image::render('/assets/images/twitter.svg', '', ['class' => 'footer-social-icon']); ?>
                            <span>Twitter</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <script>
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
    </script>
</body>
</html>
