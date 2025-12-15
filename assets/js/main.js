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
    const pagination = document.querySelector('.umzug-testimonials-pagination');
    
    if (!carouselWrapper || !carousel || cards.length === 0 || !pagination) return;
    
    let currentIndex = 0; // индекс первой видимой карточки
    let visibleCards = 1; // сколько карточек влезает в видимую область
    let totalPages = 1;   // сколько всего "страниц" (точек)
    let dots = [];        // актуальный список точек
    
    // Получаем размеры карточки и gap между ними
    function getCardDimensions() {
        if (cards.length === 0) return { width: 403.85, gap: 24.23 };
        
        const firstCard = cards[0];
        const cardRect = firstCard.getBoundingClientRect();
        let cardWidth = cardRect.width;
        
        if (!cardWidth || cardWidth === 0) {
            const cardStyle = window.getComputedStyle(firstCard);
            cardWidth = parseFloat(cardStyle.width) || 403.85;
        }
        
        const carouselStyle = window.getComputedStyle(carousel);
        const gap = parseFloat(carouselStyle.gap) || 24.23;
        
        return { width: cardWidth, gap };
    }
    
    // Пересчитываем, сколько карточек умещается в видимую область
    function updateVisibleCards() {
        const { width, gap } = getCardDimensions();
        const wrapperWidth = carouselWrapper.clientWidth || carouselWrapper.getBoundingClientRect().width;
        
        if (!wrapperWidth || !width) {
            visibleCards = 1;
            return;
        }
        
        const perView = Math.floor(wrapperWidth / (width + gap));
        visibleCards = Math.max(1, perView);
    }
    
    // Пересчитываем количество страниц (точек) и пересобираем пагинацию
    function rebuildDots() {
        updateVisibleCards();
        
        // Рассчитываем количество страниц
        // Максимальный индекс, с которого можно начать показ (чтобы последняя карточка была видна)
        const maxStartIndex = Math.max(0, cards.length - visibleCards);
        
        // Если все карточки помещаются на одном слайде, нужна только одна точка
        if (maxStartIndex === 0) {
            totalPages = 1;
        } else if (maxStartIndex < visibleCards) {
            // Если maxStartIndex меньше visibleCards, нам нужны 2 страницы:
            // одна начинается с 0, другая с maxStartIndex
            totalPages = 2;
        } else {
            // Количество страниц = сколько раз мы можем сдвинуть на visibleCards позиций,
            // пока не достигнем maxStartIndex
            totalPages = Math.floor(maxStartIndex / visibleCards) + 1;
            
            // Проверяем: если последняя страница начинается строго после maxStartIndex, она избыточна
            const lastPageStartIndex = (totalPages - 1) * visibleCards;
            if (lastPageStartIndex > maxStartIndex) {
                totalPages = Math.max(1, totalPages - 1);
            }
        }
        
        // Очищаем существующие точки и создаём новые
        pagination.innerHTML = '';
        dots = [];
        
        for (let i = 0; i < totalPages; i++) {
            const dot = document.createElement('button');
            dot.className = 'umzug-pagination-dot' + (i === 0 ? ' umzug-pagination-dot-active' : '');
            dot.setAttribute('data-index', String(i));
            
            dot.addEventListener('click', function() {
                // При клике переходим на соответствующую "страницу"
                const pageIndex = i;
                const maxStartIndex = Math.max(0, cards.length - visibleCards);
                currentIndex = Math.min(pageIndex * visibleCards, maxStartIndex);
                updateCarouselPositionAndDots();
            });
            
            pagination.appendChild(dot);
            dots.push(dot);
        }
        
        // Актуализируем currentIndex после изменения числа страниц
        const currentPage = Math.floor(currentIndex / visibleCards);
        if (currentPage >= totalPages) {
            const maxStartIndex = Math.max(0, cards.length - visibleCards);
            currentIndex = maxStartIndex;
        }
    }
    
    // Обновляем transform и активную точку
    function updateCarouselPositionAndDots() {
        const { width, gap } = getCardDimensions();
        const translateX = -currentIndex * (width + gap);
        carousel.style.transform = `translateX(${translateX}px)`;
        
        const activePage = Math.floor(currentIndex / visibleCards);
        
        dots.forEach((dot, index) => {
            if (index === activePage) {
                dot.classList.add('umzug-pagination-dot-active');
            } else {
                dot.classList.remove('umzug-pagination-dot-active');
            }
        });
    }
    
    // Обработка ресайза: пересчёт видимых карточек и точек
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            const prevVisibleCards = visibleCards;
            rebuildDots();
            
            // После пересчёта следим, чтобы currentIndex был валидным
            const maxStartIndex = Math.max(0, cards.length - visibleCards);
            if (currentIndex > maxStartIndex) {
                currentIndex = maxStartIndex;
            }
            
            // Если количество видимых карточек изменилось, то currentIndex уже учитывает пересчёт в rebuildDots
            if (visibleCards !== prevVisibleCards) {
                const currentPage = Math.floor(currentIndex / visibleCards);
                currentIndex = Math.min(currentPage * visibleCards, maxStartIndex);
            }
            
            updateCarouselPositionAndDots();
        }, 250);
    });
    
    // Автоскролл
    let autoSlideInterval = null;
    function startAutoSlide() {
        if (autoSlideInterval) return;
        
        autoSlideInterval = setInterval(function() {
            if (totalPages <= 1) return;
            
            const currentPage = Math.floor(currentIndex / visibleCards);
            const nextPage = (currentPage + 1) % totalPages;
            const maxStartIndex = Math.max(0, cards.length - visibleCards);
            currentIndex = Math.min(nextPage * visibleCards, maxStartIndex);
            updateCarouselPositionAndDots();
        }, 5000);
    }
    
    function stopAutoSlide() {
        if (autoSlideInterval) {
            clearInterval(autoSlideInterval);
            autoSlideInterval = null;
        }
    }
    
    // Пауза при наведении
    carouselWrapper.addEventListener('mouseenter', stopAutoSlide);
    carouselWrapper.addEventListener('mouseleave', startAutoSlide);
    
    // Инициализация
    rebuildDots();
    currentIndex = 0;
    updateCarouselPositionAndDots();
    startAutoSlide();
})();

