(function($) {
    "use strict";
    // ==== Testimonial ====
    var WidgetFeedbackCarouselHandler = function($scope, $) {
        var $carouselElem = $scope.find('.tpc-feedback_wrapper').eq(0);
        var settings = $carouselElem.data('settings');
        var autoPlay = settings['autoplay'];
        var autoplaySpeed = parseInt(settings['autoplay_speed']) || 3000;
        var infiniteLoop = settings['infinite_loop'];
        var transition_effect = settings['transition_effect'];
        var transition_speed = parseInt(settings['transition_speed']) || 300;
        var centerSlides = settings['center_slides'];
        var displayColumns = settings['display_columns'] || 2;
        var itemGap = parseInt(settings['item_gap']) || 20;
        var pauseOnHover = settings['pause_on_hover'];
        var pauseOnInteraction = settings['pause_on_interaction'];
        const tabletBreakpoint = parseInt(settings['tablet_breakpoint']) || 992;
        var displayColumnsTablet = settings['display_columns_tablet'] || 2;
        var tabletItemGap = parseInt(settings['tablet_item_gap']) || 20;
        var centerSlidesTab = settings['center_slides_tablet'];
        const mobileBreakpoint = parseInt(settings['mobile_breakpoint']) || 575;
        var displayColumnsMobile = settings['display_columns_mobile'] || 1;
        var mobileItemGap = parseInt(settings['mobile_item_gap']) || 0;
        var centerSlidesMobile = settings['center_slides_mobile'];
        var autoplayOptions = autoPlay ? {
            delay: autoplaySpeed,
            pauseOnMouseEnter: pauseOnHover,
            disableOnInteraction: pauseOnInteraction,
        } : false;
        // console.log(mobileBreakpoint, tabletBreakpoint)
        var swiperParams = {
            effect: transition_effect,
            ...(transition_effect === 'coverflow' && {
                coverflowEffect: {
                    rotate: 0,
                    stretch: 80,
                    depth: 500,
                    modifier: 1,
                    slideShadows: false,
                }
            }),
            speed: transition_speed,
            spaceBetween: itemGap,
            slidesPerView: displayColumns,
            loop: infiniteLoop,
            centeredSlides: centerSlides,
            pagination: {
                el: $carouselElem.find('.testi-pagination')[0], // Using [0] to get the DOM element
                clickable: true,
            },
            navigation: {
                nextEl: $carouselElem.find('.testi-button-next')[0],
                prevEl: $carouselElem.find('.testi-button-prev')[0],
            },
            autoplay: autoplayOptions,
            breakpoints: {
                0: {
                    slidesPerView: displayColumnsMobile,
                    spaceBetween: mobileItemGap,
                    centeredSlides: centerSlidesMobile,
                },
                [mobileBreakpoint]: {
                    slidesPerView: displayColumnsTablet,
                    spaceBetween: tabletItemGap,
                    centeredSlides: centerSlidesTab,
                },
                [tabletBreakpoint]: {
                    slidesPerView: displayColumns,
                    centeredSlides: centerSlides,
                },
            }
        };
        // Generate a unique selector for the Swiper container
        var $swiperContainer = $carouselElem.find('.tpc_feedback');
        var uniqueId = 'swiper-container-' + Math.random().toString(36).substr(2, 9);
        $swiperContainer.addClass(uniqueId);
        new Swiper('.' + uniqueId, swiperParams);
    };
    // ==== Marquee ====
    var WidgetMarqueeHandler = function($scope, $) {
        var $marqueeContainer = $scope.find(".tpc-content-marquee-container");
        if (!$marqueeContainer.length) {
            return;
        }
        var marqueeId = $marqueeContainer.attr("data-id"); // Get unique ID
        var $marqueeElement = $("#" + marqueeId); // Target specific element using ID    
        const scroll_direction = $marqueeElement.attr("data-direction");
        const drag = $marqueeElement.attr("data-drag") === "true"; // Ensure boolean
        const HoverStop = $marqueeElement.attr("data-hoverstop") === "true";
        const ScrollAmount = parseInt($marqueeElement.attr("data-scrollamount"), 10) || 50;
        const ScrollDelay = parseInt($marqueeElement.attr("data-scrolldelay"), 10) || 85;
        const marqueeSettings = {
            direction: scroll_direction,
            dragAndDrop: drag,
            scrollAmount: ScrollAmount,
            scrollDelay: ScrollDelay,
            hoverStop: HoverStop,
            circular: true,
            startShow: true
        };
        $marqueeElement.liMarquee(marqueeSettings);
    };

       // ==== Accordion ====

    var WidgetAccordionsMapHandler = function($scope, $) {
        // Getting Accordion id
        var accordion_element = $scope.find('.accordion').eq(0);
        var settings = accordion_element.data('settings');
        var close_all = accordion_element.data('close-all');
        var open_item = accordion_element.data('open-item');
        var elem_id = settings['accordion_id'];
    
        // Define scoped selectors
        var header_class = ".demo-accordion-header" + elem_id;
        var content_class = ".accordion-body" + elem_id;
        var icon_class = ".demo-icon" + elem_id;
        var speed = 400;
    
        // Scoped selection of elements within the current accordion
        const questions = $scope.find(header_class);
        const acc_content = $scope.find(content_class);
    

        if(close_all === true){
            // Initially close all accordion bodies and remove 'active' class from headers
            acc_content.hide();  // Hide all accordion bodies
            questions.removeClass('active'); // Remove 'active' class from all headers
        }else{
            // Initially close all accordion bodies except the n one
            acc_content.hide().eq(open_item).show();  // Hide all, then show the n
            questions.removeClass('active').eq(open_item).addClass('active'); // Remove 'active' class from all, then add it to the n
        }
    
    
        questions.each(function(index, element) {
            $(element).on("click", function() {
                var $this = $(this);
                var nextBox = $this.next();
    
                // Toggle the clicked accordion
                $this.toggleClass('active');
                nextBox.slideToggle(speed);
    
                // Close all other accordion bodies and remove 'active' class from other headers
                acc_content.not(nextBox).slideUp(speed);
                questions.not($this).removeClass('active');
            });
        });
    };


    var start = 0;
    var speed = 100;
    $(document).ready(function () {
        go();
        setInterval(function () {
            go();
        }, speed);
    });
    function go() {
    var val = start.toFixed(0);
        $("#section-bg-img-scroll").css("background-position-x", val+"px");
        start += 1;
    }

       var WidgetIsotope = function($scope, $) {
        var $grid = $('.item-grid-wrapper').isotope({
            itemSelector: '.element-item',
            layoutMode: 'masonry',
            transitionDuration: '0.6s',
            hiddenStyle: {
                opacity: 0,
                transform: 'translateY(40px)'
            },
            visibleStyle: {
                opacity: 1,
                transform: 'translateY(0)'
            }
        });

        $grid.imagesLoaded().progress(function () {
            $grid.isotope('layout');
        });

        // Window resize  Isotope layout 
        $(window).on('resize', function() {
            $grid.isotope('layout');
        });

        $('.btn-group-inner').on('click', '.filter-btn', function() {
            var filterValue = $(this).attr('data-filter');
            $grid.isotope({ filter: filterValue });
        });

        $(".btn-group-inner > .filter-btn").on('click', function() {
            $(".btn-group-inner > .filter-btn").removeClass("active");
            $(this).addClass("active");
        });

        $(document).ready(function() {
            $("#active").trigger('click');
        });
    };
        // ==== Animation Addon ====
        var WidgetAnimationHandler = function($scope, $) {

            var dept_selector = $( ".demo-animation-widget" ).attr( "id" );

            var value =  $( dept_selector  ).attr("data-depth");

            $( ".demo-mouse-track-item" ).each( function () {
                var parallaxInstance = new Parallax(this);
        
                parallaxInstance.scalar(value, value);
            });
            
        }

    // Widgets init
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-feedback-addons.default', WidgetFeedbackCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-content-marquee-addons.default', WidgetMarqueeHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-accordion.default', WidgetAccordionsMapHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-filter-addons.default', WidgetIsotope);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-animation.default', WidgetAnimationHandler);

    });
    
})(jQuery);