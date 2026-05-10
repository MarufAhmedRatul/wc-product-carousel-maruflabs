/**
 * WC Product Carousel MarufLabs - Frontend JS
 */
(function($) {
    'use strict';

    var WCPCML_Carousel = {
        init: function($scope) {
            var $wrapper = $scope.find('.wcpcml-carousel-wrapper');
            if (!$wrapper.length) return;

            var configData = $wrapper.data('config');
            var $container = $wrapper;

            // Adding Splide classes
            $container.addClass('splide');
            var $listWrap = $container.find('ul.products');
            $listWrap.removeClass('grid-cols').addClass('splide__list');
            
            if (!$listWrap.parent().hasClass('splide__track')) {
                $listWrap.wrap('<div class="splide__track"></div>');
            }
            
            var $listItems = $listWrap.find('> li');
            $listItems.addClass('splide__slide');

            // Remove old swiper elements to prevent double rendering
            $container.find('> .swiper-button-next, > .swiper-button-prev, > .swiper-pagination').remove();

            var scrollIsOne = 1;
            var sliderArrows = configData.navigation;
            var sliderDots = configData.pagination;
            var sliderDirection = "ltr";
            var isLoopOrSlide = configData.loop ? 'loop' : 'slide';

            if (document.querySelector('html[dir="rtl"]')) {
                sliderDirection = "rtl";
            } else {
                sliderDirection = "ltr";
            }

            var mobileColumn = configData.slidesPerView_mobile || 2;
            // Handling list layout from config if exists, else fallback to mobile config
            if (configData.product_layout == 'list') {
                mobileColumn = 1;
            }

            var initSplide = function() {
                var splideCarousel = new Splide($container[0], {
                    autoplay: configData.autoplay || false,
                    type: isLoopOrSlide,
                    perPage: configData.slidesPerView || 4,
                    perMove: 1,
                    interval: 7000,
                    speed: 400,
                    arrows: sliderArrows || false,
                    pagination: sliderDots || false,
                    direction: sliderDirection,
                    pauseOnHover: configData.pause_on_hover || false,
                    drag: true,
                    rewind: false,
                    rewindByDrag: false,
                    gap: configData.slide_gap,
                    classes: {
                        arrow: 'splide__arrow',
                        prev: 'splide__arrow--prev',
                        next: 'splide__arrow--next',
                        pagination: 'splide__pagination',
                        page: 'splide__pagination__page',
                    },
                    grid: {
                        dimensions: [[configData.dimensions || 1, 1]], //rows and cols
                        gap: {
                            row: configData.slide_gap,
                            col: configData.slide_gap,
                        }
                    },
                    breakpoints: {
                        540: {
                            perPage: mobileColumn,
                            perMove: scrollIsOne || mobileColumn,
                        },
                        767: {
                            perPage: configData.slidesPerView_mobile || 2,
                            perMove: scrollIsOne || configData.slidesPerView_mobile || 2,
                            gap: configData.slide_gap_mobile,
                            grid: {
                                gap: {
                                    row: configData.slide_gap_mobile,
                                    col: configData.slide_gap_mobile,
                                }
                            },
                        },
                        1024: {
                            perPage: configData.slidesPerView_tablet || 3,
                            perMove: scrollIsOne || configData.slidesPerView_tablet || 3,
                            gap: configData.slide_gap_tablet,
                            grid: {
                                gap: {
                                    row: configData.slide_gap_tablet,
                                    col: configData.slide_gap_tablet,
                                }
                            },
                        },
                        1366: {
                            perPage: configData.slidesPerView || 4,
                            perMove: scrollIsOne || configData.slidesPerView || 4,
                            gap: configData.slide_gap,
                            grid: {
                                gap: {
                                    row: configData.slide_gap,
                                    col: configData.slide_gap,
                                }
                            },
                        },
                    },
                });

                if (configData.dimensions > 1 && window.splide && window.splide.Extensions) {
                    splideCarousel.mount(window.splide.Extensions);
                } else {
                    splideCarousel.mount();
                }
            };

            if (typeof Splide !== 'undefined') {
                initSplide();
            } else {
                var initLoadDelay = setInterval(function() {
                    if (typeof Splide !== 'undefined') {
                        initSplide();
                        clearInterval(initLoadDelay);
                    }
                }, 200);
            }
        }
    };

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/wcpcml-product-carousel.default', function($scope) {
            WCPCML_Carousel.init($scope);
        });
    });

})(jQuery);
