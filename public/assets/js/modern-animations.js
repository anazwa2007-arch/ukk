/**
 * Modern Animations & Interactive Effects
 * Enhances user experience with smooth animations
 */

(function ($) {
    'use strict';

    // ============================================
    // 1. SCROLL TO TOP BUTTON
    // ============================================
    function initScrollToTop() {
        // Create scroll to top button
        if ($('.scroll-to-top').length === 0) {
            $('body').append('<div class="scroll-to-top"><i class="fa fa-arrow-up"></i></div>');
        }

        // Show/hide on scroll
        $(window).scroll(function () {
            if ($(this).scrollTop() > 300) {
                $('.scroll-to-top').addClass('show');
            } else {
                $('.scroll-to-top').removeClass('show');
            }

            // Add shadow to header on scroll
            if ($(this).scrollTop() > 50) {
                $('.header').addClass('scrolled');
            } else {
                $('.header').removeClass('scrolled');
            }
        });

        // Smooth scroll to top
        $('.scroll-to-top').click(function () {
            $('html, body').animate({ scrollTop: 0 }, 800);
            return false;
        });
    }

    // ============================================
    // 2. FADE IN ON SCROLL ANIMATION
    // ============================================
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe elements
        const elementsToAnimate = document.querySelectorAll(
            '.product__item, .categories__item, .testimonial__item, .blog__item, .team__item'
        );

        elementsToAnimate.forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });
    }

    // ============================================
    // 3. PRODUCT CARD HOVER EFFECTS
    // ============================================
    function initProductHoverEffects() {
        $('.product__item').hover(
            function () {
                $(this).find('.product__item__pic').css('transform', 'scale(1.05)');
            },
            function () {
                $(this).find('.product__item__pic').css('transform', 'scale(1)');
            }
        );
    }

    // ============================================
    // 4. CART ANIMATION
    // ============================================
    function initCartAnimation() {
        $('.cart_add button, .cart_add a').click(function (e) {
            const $btn = $(this);
            const $cart = $('.header__top__right__cart a img');

            // Add ripple effect
            const ripple = $('<span class="ripple"></span>');
            $btn.append(ripple);

            setTimeout(() => ripple.remove(), 600);

            // Animate cart icon
            $cart.addClass('pulse');
            setTimeout(() => $cart.removeClass('pulse'), 600);
        });
    }

    // ============================================
    // 5. SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function (e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 100
                }, 800);
            }
        });
    }

    // ============================================
    // 6. PARALLAX EFFECT FOR HERO (DISABLED)
    // ============================================
    function initParallaxEffect() {
        // Parallax effect disabled for better carousel experience
        // If you want to enable it, uncomment the code below:
        /*
        $(window).scroll(function() {
            const scrolled = $(window).scrollTop();
            $('.hero__item').css('transform', 'translateY(' + (scrolled * 0.5) + 'px)');
        });
        */
    }

    // ============================================
    // 7. NUMBER COUNTER ANIMATION
    // ============================================
    function initCounterAnimation() {
        $('.counter').each(function () {
            const $this = $(this);
            const countTo = $this.attr('data-count');

            $({ countNum: $this.text() }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'linear',
                step: function () {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function () {
                    $this.text(this.countNum);
                }
            });
        });
    }

    // ============================================
    // 8. LOADING ANIMATION
    // ============================================
    function initLoadingAnimation() {
        $(window).on('load', function () {
            $('#preloder').delay(300).fadeOut('slow');
        });
    }

    // ============================================
    // 9. FORM VALIDATION EFFECTS
    // ============================================
    function initFormEffects() {
        $('input, textarea, select').on('focus', function () {
            $(this).parent().addClass('focused');
        }).on('blur', function () {
            if ($(this).val() === '') {
                $(this).parent().removeClass('focused');
            }
        });

        // Add floating label effect
        $('input, textarea').each(function () {
            if ($(this).val() !== '') {
                $(this).parent().addClass('focused');
            }
        });
    }

    // ============================================
    // 10. IMAGE LAZY LOADING
    // ============================================
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    // ============================================
    // 11. TOAST NOTIFICATIONS
    // ============================================
    function showToast(message, type = 'success') {
        const toast = $(`
            <div class="custom-toast ${type}">
                <i class="fa fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `);

        $('body').append(toast);

        setTimeout(() => {
            toast.addClass('show');
        }, 100);

        setTimeout(() => {
            toast.removeClass('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ============================================
    // 12. CATEGORY HOVER EFFECT
    // ============================================
    function initCategoryEffects() {
        $('.categories__item').hover(
            function () {
                $(this).addClass('float-animation');
            },
            function () {
                $(this).removeClass('float-animation');
            }
        );
    }

    // ============================================
    // 13. SEARCH BAR ANIMATION
    // ============================================
    function initSearchAnimation() {
        $('.search-switch').click(function (e) {
            e.preventDefault();
            $('.search-model').fadeIn(400);
        });

        $('.search-close-switch').click(function () {
            $('.search-model').fadeOut(400);
        });
    }

    // ============================================
    // 14. QUANTITY BUTTON EFFECTS
    // ============================================
    function initQuantityButtons() {
        $('.pro-qty').on('click', '.qtybtn', function () {
            const $button = $(this);
            const $input = $button.parent().find('input');
            const oldValue = parseFloat($input.val());
            let newVal;

            if ($button.hasClass('inc')) {
                newVal = oldValue + 1;
            } else {
                newVal = oldValue > 1 ? oldValue - 1 : 1;
            }

            $input.val(newVal);

            // Add animation
            $input.addClass('pulse');
            setTimeout(() => $input.removeClass('pulse'), 300);
        });
    }

    // ============================================
    // 15. TESTIMONIAL SLIDER ENHANCEMENT
    // ============================================
    function enhanceTestimonialSlider() {
        $('.testimonial__slider').on('changed.owl.carousel', function (event) {
            $('.testimonial__item').removeClass('active');
            setTimeout(() => {
                $('.owl-item.active .testimonial__item').addClass('active');
            }, 100);
        });
    }

    // ============================================
    // 16. ADD TO CART SUCCESS ANIMATION
    // ============================================
    window.addToCartSuccess = function (productName) {
        showToast(`${productName} berhasil ditambahkan ke keranjang!`, 'success');

        // Update cart count with animation
        const $cartCount = $('.header__top__right__cart span');
        const currentCount = parseInt($cartCount.text()) || 0;
        $cartCount.text(currentCount + 1).addClass('pulse');
        setTimeout(() => $cartCount.removeClass('pulse'), 600);
    };

    // ============================================
    // 17. RATING STARS ANIMATION
    // ============================================
    function initRatingAnimation() {
        $('.rating-stars').each(function () {
            const rating = $(this).data('rating');
            const $stars = $(this).find('.fa-star');

            $stars.each(function (index) {
                if (index < rating) {
                    setTimeout(() => {
                        $(this).addClass('active');
                    }, index * 100);
                }
            });
        });
    }

    // ============================================
    // 18. MODAL ANIMATIONS
    // ============================================
    function initModalAnimations() {
        $('.modal').on('show.bs.modal', function () {
            $(this).find('.modal-dialog').addClass('fade-in');
        });

        $('.modal').on('hidden.bs.modal', function () {
            $(this).find('.modal-dialog').removeClass('fade-in');
        });
    }

    // ============================================
    // 19. PRICE ANIMATION
    // ============================================
    function animatePrice() {
        $('.product__item__price').each(function () {
            const $this = $(this);
            const price = $this.text().replace(/[^0-9]/g, '');

            $({ val: 0 }).animate({ val: price }, {
                duration: 1000,
                step: function () {
                    $this.text('Rp ' + Math.floor(this.val).toLocaleString('id-ID'));
                }
            });
        });
    }

    // ============================================
    // 20. MODERN NAVBAR ENHANCEMENTS
    // ============================================
    function initModernNavbar() {
        // Add entrance animation to navbar items
        $('.modern-nav-menu li').each(function (index) {
            $(this).css({
                'opacity': '0',
                'transform': 'translateY(-20px)'
            });

            setTimeout(() => {
                $(this).css({
                    'transition': 'all 0.5s ease',
                    'opacity': '1',
                    'transform': 'translateY(0)'
                });
            }, 100 * index);
        });

        // Logo animation on page load
        $('.logo-link img').css({
            'opacity': '0',
            'transform': 'scale(0.8)'
        });

        setTimeout(() => {
            $('.logo-link img').css({
                'transition': 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)',
                'opacity': '1',
                'transform': 'scale(1)'
            });
        }, 200);

        // Add ripple effect to modern buttons
        $('.modern-btn, .modern-nav-menu a').on('click', function (e) {
            const $this = $(this);
            const offset = $this.offset();
            const x = e.pageX - offset.left;
            const y = e.pageY - offset.top;

            const ripple = $('<span class="ripple-modern"></span>');
            ripple.css({
                'left': x + 'px',
                'top': y + 'px'
            });

            $this.append(ripple);

            setTimeout(() => ripple.remove(), 600);
        });

        // Cart badge pulse animation
        const $cartBadge = $('.cart-badge');
        if ($cartBadge.length) {
            setInterval(() => {
                $cartBadge.addClass('pulse-badge');
                setTimeout(() => $cartBadge.removeClass('pulse-badge'), 1000);
            }, 5000);
        }

        // Mobile menu toggle
        $('.modern-mobile-toggle').on('click', function () {
            $(this).toggleClass('active');
            $('.mobile-menu').toggleClass('active');
            $('body').toggleClass('menu-open');
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.header').length && $('.mobile-menu').hasClass('active')) {
                $('.modern-mobile-toggle').removeClass('active');
                $('.mobile-menu').removeClass('active');
                $('body').removeClass('menu-open');
            }
        });

        // Navbar scroll effect with smooth transition
        let lastScroll = 0;
        $(window).on('scroll', function () {
            const currentScroll = $(this).scrollTop();

            if (currentScroll > 50) {
                $('.header.modern-navbar').addClass('scrolled');
            } else {
                $('.header.modern-navbar').removeClass('scrolled');
            }

            lastScroll = currentScroll;
        });

        // Icon hover effects
        $('.modern-cart-icon, .modern-order-icon').hover(
            function () {
                $(this).find('i').css('transform', 'scale(1.2) rotate(5deg)');
            },
            function () {
                $(this).find('i').css('transform', 'scale(1) rotate(0deg)');
            }
        );
    }

    // ============================================
    // 21. INITIALIZE ALL FUNCTIONS
    // ============================================
    $(document).ready(function () {
        initScrollToTop();
        initScrollAnimations();
        initProductHoverEffects();
        initCartAnimation();
        initSmoothScroll();
        initParallaxEffect();
        initLoadingAnimation();
        initFormEffects();
        initLazyLoading();
        initCategoryEffects();
        initSearchAnimation();
        initQuantityButtons();
        enhanceTestimonialSlider();
        initRatingAnimation();
        initModalAnimations();
        initModernNavbar();

        // Add custom CSS for animations
        if ($('#custom-animation-styles').length === 0) {
            $('head').append(`
                <style id="custom-animation-styles">
                    .ripple {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        width: 100px;
                        height: 100px;
                        margin-top: -50px;
                        margin-left: -50px;
                        animation: ripple-effect 0.6s;
                        pointer-events: none;
                    }
                    
                    @keyframes ripple-effect {
                        from {
                            opacity: 1;
                            transform: scale(0);
                        }
                        to {
                            opacity: 0;
                            transform: scale(2);
                        }
                    }
                    
                    .pulse {
                        animation: pulse 0.6s;
                    }
                    
                    .custom-toast {
                        position: fixed;
                        top: 20px;
                        right: -300px;
                        background: white;
                        padding: 15px 25px;
                        border-radius: 12px;
                        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.16);
                        display: flex;
                        align-items: center;
                        gap: 10px;
                        z-index: 9999;
                        transition: right 0.3s ease;
                    }
                    
                    .custom-toast.show {
                        right: 20px;
                    }
                    
                    .custom-toast.success {
                        border-left: 4px solid #28C76F;
                    }
                    
                    .custom-toast.error {
                        border-left: 4px solid #f5576c;
                    }
                    
                    .custom-toast i {
                        font-size: 20px;
                    }
                    
                    .custom-toast.success i {
                        color: #28C76F;
                    }
                    
                    .custom-toast.error i {
                        color: #f5576c;
                    }
                    
                    .focused {
                        position: relative;
                    }
                    
                    .focused::after {
                        content: '';
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        width: 100%;
                        height: 2px;
                        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        transform: scaleX(0);
                        transition: transform 0.3s ease;
                    }
                    
                    .focused input:focus + ::after {
                        transform: scaleX(1);
                    }
                    
                    .ripple-modern {
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        width: 20px;
                        height: 20px;
                        margin-left: -10px;
                        margin-top: -10px;
                        animation: ripple-modern-effect 0.6s ease-out;
                        pointer-events: none;
                    }
                    
                    @keyframes ripple-modern-effect {
                        to {
                            transform: scale(15);
                            opacity: 0;
                        }
                    }
                    
                    .pulse-badge {
                        animation: pulse-badge-effect 1s ease-in-out;
                    }
                    
                    @keyframes pulse-badge-effect {
                        0%, 100% {
                            transform: scale(1);
                        }
                        50% {
                            transform: scale(1.2);
                        }
                    }
                    
                    .mobile-menu.active {
                        display: block !important;
                        animation: slideDown 0.3s ease-out;
                    }
                    
                    @keyframes slideDown {
                        from {
                            opacity: 0;
                            transform: translateY(-20px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                    
                    .modern-mobile-toggle.active i {
                        transform: rotate(90deg);
                        transition: transform 0.3s ease;
                    }
                    
                    body.menu-open {
                        overflow: hidden;
                    }
                    
                    .modern-cart-icon i,
                    .modern-order-icon i {
                        transition: transform 0.3s ease;
                    }
                </style>
            `);
        }

        console.log('🎨 Modern animations initialized successfully!');
        console.log('✨ Modern navbar effects loaded!');
    });

})(jQuery);
