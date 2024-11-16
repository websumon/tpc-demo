(function($) {
    "use strict";
    var WidgetTestimonialCarouselHandler = function($scope, $) {
        var carousel_elem = $scope.find('.tpc-testimonial_wrapper').eq(0);
        var settings = carousel_elem.data('settings');
        var autoPlay = settings['autoplay'];
        var autoplay_speed = parseInt(settings['autoplay_speed']) || 3000;
        var infiniteLoop = settings['infinite_loop'];
        var centerSlides = settings['center_slides'];
        var display_columns = settings['display_columns'] || 2;
        var item_gap = parseInt(settings['item_gap']) || 20;
        var pauseOnHover = settings['pause_on_hover'];
        var pauseOnInteraction = settings['pause_on_interaction'];
        // Tablet Device Settings
        //var tablet_width = parseInt(settings['tablet_breakpoint']) || 992;
        var display_columns_tablet = settings['display_columns_tablet'] || 2;
        var tablet_item_gap = parseInt(settings['tablet_item_gap']) || 20;
        var centerSlidesTab = settings['center_slides_tablet'];
        // Mobile Device Settings
        //var mobile_width = parseInt(settings['mobile_breakpoint']) || 576;
        var display_columns_mobile = settings['display_columns_mobile'] || 1;
        var mobile_item_gap = parseInt(settings['mobile_item_gap']) || 0;
        var centerSlidesMobile = settings['center_slides_mobile'];


        var autoplayOptions = autoPlay ? { delay: autoplay_speed,  pauseOnMouseEnter: pauseOnHover, disableOnInteraction: pauseOnInteraction, } : false;
        var swiperParams = {
            spaceBetween: item_gap,
            slidesPerView: display_columns,
            loop: infiniteLoop,
            centeredSlides: centerSlides,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: autoplayOptions,
            breakpoints: {
                0: {
                    slidesPerView: display_columns_mobile,
                    spaceBetween: mobile_item_gap,
                    centeredSlides: centerSlidesMobile,
                },
                575: {
                    slidesPerView: display_columns_tablet,
                    spaceBetween: tablet_item_gap,
                    centeredSlides: centerSlidesTab,
                },
                992: {
                    slidesPerView: display_columns,
                    centeredSlides: centerSlides,
                },
            }
        };
        var mySwiper = new Swiper('.tpc_testimonial', swiperParams);
    }
    // Testimonial end
    // Category Carousel
    var WidgetCategoryCarouselHandler = function($scope, $) {
        var cat_carousel_elem = $scope.find('.tpc-category-carousel-wrapper').eq(0);
        var settings = cat_carousel_elem.data('settings');
        var autoPlay = settings['autoplay'];
        var autoplay_speed = parseInt(settings['autoplay_speed']) || 30000000;
        var infiniteLoop = settings['infinite_loop'];
        var centerSlides = settings['center_slides'];
        var display_columns = settings['display_columns'] || 2;
        var item_gap = parseInt(settings['item_gap']) || 20;
        var pauseOnHover = settings['pause_on_hover'];
        var pauseOnInteraction = settings['pause_on_interaction'];
        // Tablet Device Settings
        var tablet_width = parseInt(settings['tablet_breakpoint']) || 992;
        var display_columns_tablet = settings['display_columns_tablet'] || 2;
        var tablet_item_gap = parseInt(settings['tablet_item_gap']) || 20;
        var centerSlidesTab = settings['center_slides_tablet'];
        // Mobile Device Settings
        var mobile_width = parseInt(settings['mobile_breakpoint']) || 576;
        var display_columns_mobile = settings['display_columns_mobile'] || 1;
        var mobile_item_gap = parseInt(settings['mobile_item_gap']) || 0;
        var centerSlidesMobile = settings['center_slides_mobile'];
        var myswiperParams = {
            spaceBetween: item_gap,
            slidesPerView: display_columns,
            loop: infiniteLoop,
            centeredSlides: centerSlides,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: autoplay_speed,
                pauseOnMouseEnter: pauseOnHover,
                disableOnInteraction: pauseOnInteraction,
            },
            breakpoints: {
                0: {
                    slidesPerView: display_columns_mobile,
                    spaceBetween: mobile_item_gap,
                    centeredSlides: centerSlidesMobile,
                },
                575: {
                    slidesPerView: display_columns_tablet,
                    spaceBetween: tablet_item_gap,
                    centeredSlides: centerSlidesTab,
                },
                992: {
                    slidesPerView: display_columns,
                    centeredSlides: centerSlides,
                },
            }
        };
        var swiper = new Swiper('.tpc-cat-carousel', myswiperParams);
    }
    // category carousel end
    //Counter
    var WidgetCounterHandler = function($scope, $) {
        var count_elem = $scope.find('.eb_counting').eq(0);
        count_elem.counterUp({
            delay: 10,
            time: 1000,
        });
    }
    // Accordion One
    var WidgetAccordionsMapHandler = function($scope, $) {
        // Getting Accordion id
        var accordion_element = $scope.find('.accordion').eq(0);
        var settings = accordion_element.data('settings');
        var elem_id = settings['accordion_id'];
        var header_class = ".demo-accordion-header" + elem_id;
        var icon_class = ".demo-icon" + elem_id;
        var header_active_class = ".demo-accordion-header" + elem_id + ".active";
        const questions = document.querySelectorAll(header_class);
        questions.forEach((element) => {
            element.addEventListener("click", () => {
                const nextBox = element.nextElementSibling;
                const currentBox = document.querySelector(header_class);
                const icons = element.querySelector(icon_class);
                icons.style.transition = "0.5s linear";
                if (nextBox.classList.contains("active")) {
                    nextBox.classList.remove("active");
                    currentBox.classList.remove("active");
                    icons.style.transform = "rotate(0deg)";
                } else {
                    document.querySelectorAll(header_active_class).forEach((nextBox) => nextBox.classList.remove("active"));
                    document.querySelectorAll(".accordion-body.active").forEach((nextBox) => nextBox.classList.remove("active"));
                    document.querySelectorAll(icon_class).forEach((normal) => (normal.style.transform = "rotate(0deg)"));
                    icons.style.transform = "rotate(180deg)";
                    nextBox.classList.add("active");
                    currentBox.classList.add("active");
                }
            });
        });
    }

     //===== Grid view/List view
    var WidgetCourseFilter = function($scope, $) {
       
  //===== Grid view/List view
    const grid_btn = document.querySelector(".tpc-grid-filter-trigger");
    const list_btn = document.querySelector(".tpc-list-filter-trigger");
    const grid_elem = document.querySelector(".display-layout-grid");
    const list_elem = document.querySelector(".display-layout-list");
    $(function() {
        $('.tpc-grid-filter-trigger').click(function() {
            grid_btn.classList.add("active");
            grid_elem.classList.add("active");
            if (list_btn.classList.contains("active")) {
                list_btn.classList.remove("active");
                list_elem.classList.remove("active");
            }
        });
        $('.tpc-list-filter-trigger').click(function() {
            list_btn.classList.add("active");
            list_elem.classList.add("active");
            if (grid_btn.classList.contains("active")) {
                grid_btn.classList.remove("active");
                grid_elem.classList.remove("active");
            }
        });
    })
    
    }

    //Countdown Handler
    var WidgetCountdown = function($scope, $) {
       
        var accordion_element = $scope.find('.demo-countdown-timer-widget').eq(0);
        var settings = accordion_element.data('settings');
        var elem_id = settings['countdown_id'];
        
        //date id with id prefix for multiple elementor element in same page
        var days_id = "days"+elem_id;
        var hours_id = "hours"+elem_id;
        var minutes_id = "minutes"+elem_id;
        var seconds_id = "seconds"+elem_id;
        var countdown_id = "countdown"+elem_id;
        var label_id = "ctw-label"+elem_id;

        var date = settings['countdown_date'];

        const second = 1000,
                minute = second * 60,
                hour = minute * 60,
                day = hour * 24;

            var d = date;
            d = d.split(' ')[0];
        const countDown = new Date(d).getTime(),
            x = setInterval(function() {    


                const now = new Date().getTime(),
                    distance = countDown - now;

                document.getElementById(days_id).innerText = Math.floor(distance / (day)),
                document.getElementById(hours_id).innerText = Math.floor((distance % (day)) / (hour)),
                document.getElementById(minutes_id).innerText = Math.floor((distance % (hour)) / (minute)),
                document.getElementById(seconds_id).innerText = Math.floor((distance % (minute)) / second);

                //do something later when date is reached
                if (distance < 0) {
                document.getElementById(countdown_id).style.display = "none";
                document.getElementById(label_id).style.display = "block";
                clearInterval(x);
                }
                //seconds
            }, 0)
           

    }

   

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-testimonial-addons.default', WidgetTestimonialCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-testimonial-addons-2.default', WidgetTestimonialCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-category-carousel-addons.default', WidgetCategoryCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-counter.default', WidgetCounterHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-accordion.default', WidgetAccordionsMapHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-countdown.default', WidgetCountdown);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-course-filter.default', WidgetCourseFilter);
    });
})(jQuery);