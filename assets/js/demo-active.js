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
                el: ".testi-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".testi-button-next",
                prevEl: ".testi-button-prev",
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
        var autoplay_speed = parseInt(settings['autoplay_speed']) || 3000;
        var infiniteLoop = settings['infinite_loop'];
        var centerSlides = settings['center_slides'];
        var display_columns = settings['display_columns'] || 3;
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
        var myswiperParams = {
            spaceBetween: item_gap,
            slidesPerView: display_columns,
            loop: infiniteLoop,
            centeredSlides: centerSlides,
            pagination: {
                el: ".category-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".cat-next",
                prevEl: ".cat-prev",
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

     //===== Grid view/List view
    var WidgetCourseFilter = function($scope, $) {
       
        const grid_btn = document.querySelector(".tpc-grid-filter-trigger");
        const list_btn = document.querySelector(".tpc-list-filter-trigger");
        const grid_elem = document.querySelector(".display-layout-grid");
        const list_elem = document.querySelector(".display-layout-list");
        const grid_txt = document.querySelector(".tpc-grid-filter-text");
        const list_txt = document.querySelector(".tpc-list-filter-text");

        $(function() {
            $('.tpc-grid-filter-trigger').click(function() {
                grid_btn.classList.add("active");
                grid_elem.classList.add("active");
                grid_txt.classList.add("active");
                if (list_btn.classList.contains("active")) {
                    list_btn.classList.remove("active");
                    list_elem.classList.remove("active");
                    list_txt.classList.remove("active");
                }
            });
            $('.tpc-list-filter-trigger').click(function() {
                list_btn.classList.add("active");
                list_elem.classList.add("active");
                list_txt.classList.add("active");
                if (grid_btn.classList.contains("active")) {
                    grid_btn.classList.remove("active");
                    grid_elem.classList.remove("active");
                    grid_txt.classList.remove("active");
                }
            });

            $('.widget-course_category > .widget-title').click(function() {
                $(".widget-course_category").toggleClass('collapsed');
                $( ".widget-course_category > .tpc-filter-content" ).toggle({duration:200, easing:"linear"});
            });

            $('.widget-course_tag > .widget-title').click(function() {
                $(".widget-course_tag").toggleClass('collapsed');
                $( ".widget-course_tag > .tpc-filter-content" ).toggle({duration:200, easing:"linear"});
            });

            $('.widget-instructor > .widget-title').click(function() {
                $(".widget-instructor").toggleClass('collapsed');
                $( ".widget-instructor > .tpc-filter-content" ).toggle({duration:200, easing:"linear"});
            });

            $('.widget-lp_level > .widget-title').click(function() {
                $(".widget-lp_level").toggleClass('collapsed');
                $( ".widget-lp_level > .tpc-filter-content" ).toggle({duration:200, easing:"linear"});
            });
            $('.widget-lp_price > .widget-title').click(function() {
                $(".widget-lp_price").toggleClass('collapsed');
                $( ".widget-lp_price > .tpc-filter-content" ).toggle({duration:200, easing:"linear"});
            });

            // Mobile Filter Sidebar
            $('.tpc-course-filter-toggle').click(function() {
                $(".tpc-course-filter-toggle").toggleClass('tpc-filter-activation-key');
                $(".course-filter-form-wrapper").toggleClass('tpc-filter-sidebar-active');
                $('body').toggleClass('tpc-body-filter-sidebar-active');
            });
            $('.demo-filter-close-trigger').click(function() {
                $('.tpc-course-filter-toggle').removeClass('tpc-filter-activation-key');
                $('.course-filter-form-wrapper').removeClass('tpc-filter-sidebar-active');
                $('body').removeClass('tpc-body-filter-sidebar-active');
            });

            $('.demo-filter-active-overlay').click(function() {
                $('.tpc-course-filter-toggle').removeClass('tpc-filter-activation-key');
                $('.course-filter-form-wrapper').removeClass('tpc-filter-sidebar-active');
                $('body').removeClass('tpc-body-filter-sidebar-active');
            });
        });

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

    // Advance Slider Activation
    var WidgetAdvanceSliderHandler = function($scope, $) {
        var slider_elem = $scope.find('.demo-advance-slider-active').eq(0);
        var settings = slider_elem.data('settings');

        var autoPlay = settings['autoplay'];
        var autoplay_speed = parseInt(settings['autoplay_speed']) || 3000;
        var pauseOnHover = settings['pause_on_hover'];
        var pauseOnInteraction = settings['pause_on_interaction'];
        var infiniteLoop = settings['infinite_loop'];
        

        var autoplayOptions = autoPlay ? { delay: autoplay_speed,  pauseOnMouseEnter: pauseOnHover, disableOnInteraction: pauseOnInteraction, } : false;
        var sliderSwiperParams = {
            loop: infiniteLoop,
            slidesPerView: 1,
            effect: "fade",
            pagination: {
                el: ".slider-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".slider-next",
                prevEl: ".slider-prev",
            },
            autoplay: autoplayOptions,
        };
        var swiper = new Swiper('.tpc-slider-carousel', sliderSwiperParams);
    }
    // Advance Slider end

    var WidgetServiceCarouselHandler = function($scope, $) {
        var cat_carousel_elem = $scope.find('.tpc-service-carousel-wrapper').eq(0);
        var settings = cat_carousel_elem.data('settings');
        var autoPlay = settings['autoplay'];
        var autoplay_speed = parseInt(settings['autoplay_speed']) || 3000;
        var infiniteLoop = settings['infinite_loop'];
        var centerSlides = settings['center_slides'];
        var display_columns = settings['display_columns'] || 3;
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
        var myswiperParamsService = {
            spaceBetween: item_gap,
            slidesPerView: display_columns,
            loop: infiniteLoop,
            centeredSlides: centerSlides,
            pagination: {
                el: ".service-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".service-pg-next",
                prevEl: ".service-pg-prev",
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
        var swiper = new Swiper('.demo-service-activation', myswiperParamsService);
    }

    var WidgetAnimationHandler = function($scope, $) {

        var dept_selector = $( ".demo-animation-widget" ).attr( "id" );

        var value =  $( dept_selector  ).attr("data-depth");

        $( ".demo-mouse-track-item" ).each( function () {
            var parallaxInstance = new Parallax(this);
    
            parallaxInstance.scalar(value, value);
        });
    }



    var WidgetNavMenuHandler = function($scope, $) {
        //===== Mobile Menu
        $('.demo-elementor-mobile-hamburger-menu').click(function() {
            $(".demo-elementor-mobile-hamburger-menu > a").toggleClass('demo-mobile-menu-close--active');
            $(".demo-elementor-mobile-menu-nav-wrapper").toggleClass('demo-mobile-menu-visible');
            $('body').toggleClass('demo-mobile-menu-active');
        });
        //===== Mobile Menu Close Button
        $('.demo-elementor-mobile-menu-close > a').click(function() {
            $('.demo-elementor-mobile-hamburger-menu > a').removeClass('demo-mobile-menu-close--active');
            $('.demo-elementor-mobile-menu-nav-wrapper').removeClass('demo-mobile-menu-visible');
            $('body').removeClass('demo-mobile-menu-active');
        });
        //===== Mobile menu close while click outside
        $('.demo-elementor-mobile-menu-overlay').click(function() {
            $('.demo-elementor-mobile-hamburger-menu > a').removeClass('demo-mobile-menu-close--active');
            $('.demo-elementor-mobile-menu-nav-wrapper').removeClass('demo-mobile-menu-visible');
            $('body').removeClass('demo-mobile-menu-active');
        });

        // mav menu and submenu show/hide 
        $.fn.extend({
            accordionMenu: function(options){
                
                // Set the default options
                var defaults = {
                speed: 400
                }
                var options =  $.extend(defaults, options);

                return this.each(function(){
                
                    $(this).addClass('demo-elementor-mobile-menu-item');
                    var menuItems = $(this).children('li');
                    menuItems.find('.demo-elementor-mobile-menu-item > .demo-dropdown-menu').parent().addClass('menu-item-has-children');
                    $('.demo-elementor-mobile-menu-item .menu-item-has-children .demo-dropdown-menu').hide();
                    $('.demo-elementor-mobile-menu-item .menu-item-has-children > a').on('click', function(event) {
                        event.stopPropagation();
                        event.preventDefault();
                        $(this).siblings().slideToggle(options.speed);
                    });
                
                });
            }
        });
        $('#demo-elementor-mobile-menu-item').accordionMenu();
    }


    // var WidgetIsotope = function($scope, $) {
        // init Isotope
        var $grid = $('.item-grid-wrapper').isotope({
 
        });

        // hash of functions that match data-filter values
        var filterFns = {
            // show if number is greater than 50
            numberGreaterThan50: function() {
            // use $(this) to get item element
            var number = $(this).find('.number').text();
            return parseInt( number, 10 ) > 50;
            },
            // show if name ends with -ium
            ium: function() {
            var name = $(this).find('.name').text();
            return name.match( /ium$/ );
            }
        };
        
        // filter items on button click
        $('.btn-group-inner').on( 'click', '.filter-btn', function() {
            var filterValue = $(this).attr('data-filter');
            // use filter function if value matches
            filterValue = filterFns[ filterValue ] || filterValue;
            $grid.isotope({ filter: filterValue });
        });

        // For Active Button
        $(".btn-group-inner > .filter-btn").click(function(){
            $(".btn-group-inner > .filter-btn").removeClass("active");
            $(this).addClass("active");
        });

        // Change Default Active Button
        $(document).ready(function(){
            $("#active").trigger('click'); 
        });
    // }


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

        // $("#section-bg-img-scroll").style(start.toFixed(0));
        start += 1;
    }

    
    var WidgetContentFilter = function($scope, $) {
        $('.content-fade-effect').isotope({
            // disable scale transform transition when hiding
            hiddenStyle: {
              opacity: 0
            },
            visibleStyle: {
              opacity: 1
            }
          })
    };
    var WidgetMarqueeHandler = function($scope, $) {

      
        // var marquee_id = $( ".tpc-content-marquee-container" ).attr( "data-id" );
        const scroll_direction = $( ".tpc-content-marquee-container" ).attr( "data-direction" );
        // var scroll_dr_str = toString(scroll_direction);
        const drag = $( ".tpc-content-marquee-container" ).attr( "data-drag" ) ? true : false;
        const HoverStop = $( ".tpc-content-marquee-container" ).attr( "data-hoverstop" ) ? true : false;
        const ScrollAmount = $( ".tpc-content-marquee-container" ).attr( "data-scrollamount" );
        const ScrollDelay = $( ".tpc-content-marquee-container" ).attr( "data-scrolldelay" );

        // console.log(direction);
        // console.log(drag);
        // console.log(HoverStop);
        // console.log(ScrollAmount);
        // console.log(ScrollDelay);
        // $(window).load(function(){
        const marqueeSettings = {
                direction: scroll_direction,
                dragAndDrop: drag, 	
                scrollAmount : ScrollAmount,
                scrollDelay: ScrollDelay,
                hoverStop: HoverStop,
                circular:true, 
                startShow:true
            }
            
            $('.tpc-content-marquee-container').liMarquee(marqueeSettings);
        //   });

    };

    var WidgetPopUpButtonHandler = function($scope, $) {
        $(function() {
            $("a.bla-1").YouTubePopUp();
            $("a.bla-2").YouTubePopUp({
                autoplay: 0
            }); // Disable autoplay
        });
    };
   

    // Accordion One
    var WidgetAccordionsMapHandler00 = function ($scope, $) {
        // Getting Accordion id
        var accordion_element = $scope.find('.accordion').eq(0);
        var settings = accordion_element.data('settings');
        var elem_id = settings['accordion_id'];
        
        var header_class = ".demo-accordion-header"+elem_id;
        var icon_class = ".demo-icon"+elem_id;
        var header_active_class = ".demo-accordion-header"+elem_id+".active";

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
                    document
                        .querySelectorAll(header_active_class)
                        .forEach((nextBox) => nextBox.classList.remove("active"));
                    document
                        .querySelectorAll(".accordion-body.active")
                        .forEach((nextBox) => nextBox.classList.remove("active"));
                    document
                        .querySelectorAll(icon_class)
                        .forEach((normal) => (normal.style.transform = "rotate(0deg)"));

                    icons.style.transform = "rotate(180deg)";
                    nextBox.classList.add("active");
                    currentBox.classList.add("active");
                }
            });
        });


    }

    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-testimonial-addons.default', WidgetTestimonialCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-testimonial-addons-2.default', WidgetTestimonialCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-icon-category-addons.default', WidgetCategoryCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-counter.default', WidgetCounterHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-accordion.default', WidgetAccordionsMapHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-course-filter.default', WidgetCourseFilter);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-countdown.default', WidgetCountdown);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-slider-addons.default', WidgetAdvanceSliderHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-services-box.default', WidgetServiceCarouselHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-animation.default', WidgetAnimationHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-nav-menu.default', WidgetNavMenuHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-content-filter-addons.default', WidgetContentFilter);


        elementorFrontend.hooks.addAction('frontend/element_ready/demo-content-marquee-addons.default', WidgetMarqueeHandler);
        elementorFrontend.hooks.addAction('frontend/element_ready/demo-button.default', WidgetPopUpButtonHandler);

    });
})(jQuery);