function setEqualHeightForSection(sectionSelector, secondSelector, groupSizeBreakpoints) {
    var elementsToResize = $(sectionSelector).find(secondSelector);
    elementsToResize.css('height', 'auto'); // Reset height to auto first

    var windowWidth = $(window).width();
    var groupSize = 1; // default

    // Use provided breakpoints or fallback to defaults
    var breakpoints = groupSizeBreakpoints || [
        { min: 1200, size: 5 },
        { min: 992, size: 4 },
        { min: 768, size: 3 },
        { min: 480, size: 2 },
        { min: 0, size: 1 }
    ];

    for (var b = 0; b < breakpoints.length; b++) {
        if (windowWidth >= breakpoints[b].min) {
            groupSize = breakpoints[b].size;
            break;
        }
    }

    for (var i = 0; i < elementsToResize.length; i += groupSize) {
        var tallestHeight = 0;
        var group = elementsToResize.slice(i, i + groupSize);

        group.each(function () {
            var height = $(this).outerHeight();
            if (height > tallestHeight) {
                tallestHeight = height;
            }
        });

        group.height(tallestHeight);
    }
}

function initLogoCarousel(selector, extraOptions = {}) {
    $(selector).owlCarousel(Object.assign({
        loop: true,
        autoWidth: true,
        items: 9,
        margin: 60,
        nav: false,
        dots: false,
        autoplay: true,
        autoplaySpeed: 4200,
        autoplayTimeout: 4200,
        slideTransition: 'linear',
        mouseDrag: false,
    }, extraOptions));
}


$(document).ready(function () {
    $(window).on('load', function () {

    });

    $('img[loading="lazy"]').each(function () {
        var $img = $(this);
        var originalSrc = $img.attr('data-src') || $img.attr('src');
        if (originalSrc) {
            function setImageSource(imgElem, src) {
                $(imgElem).attr('src', src);
            }

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries, observer) {
                    entries.forEach(function (entry) {
                        if (entry.isIntersecting) {
                            var img = entry.target;
                            setImageSource(img, originalSrc);
                            observer.unobserve(img);
                        }
                    });
                });
                observer.observe(this);
            } else {
                setImageSource($img, originalSrc);
            }
            $img.on('load', function () {
                var width = $img.width();
                var height = $img.height();
                $img.attr({
                    'width': width,
                    'height': height
                });
            }).attr({
                'data-src': originalSrc,
                'decoding': 'async'
            });
        }
    });
    // Tailwind breakpoints: sm: 640px, md: 768px, lg: 1024px, xl: 1280px
    var commonBreakpoints_4_cards = [
        { min: 1280, size: 4 }, // xl
        { min: 1024, size: 3 }, // lg
        { min: 768, size: 2 },  // md
        { min: 0, size: 1 }     // base
    ];
    setEqualHeightForSection('section.blogs', 'h3', commonBreakpoints_4_cards);
    setEqualHeightForSection('section.core_programs', 'h3', commonBreakpoints_4_cards);
    setEqualHeightForSection('section.how_we_spark', 'h3', commonBreakpoints_4_cards);

    var commonBreakpoints_3_cards = [
        { min: 1024, size: 3 }, // lg
        { min: 768, size: 2 },  // md
        { min: 0, size: 1 }     // base
    ];
    setEqualHeightForSection('section.why_hire_another_company', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.some_blogs', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.other_blogs', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.related_blogs', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.search_results', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.our_coaches', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.podcast_content', 'h3', commonBreakpoints_3_cards);
    setEqualHeightForSection('section.why_hire_another_company', 'h3', commonBreakpoints_3_cards);


    var $header = $("header#mainHeader");
    var $toggle = $("button#navbarToggle");

    // Handle toggle click
    $toggle.click(function (e) {
        e.preventDefault();
        $header.toggleClass("menu-open"); // Add a state-tracking class

        updateHeaderBackground();
    });

    // Handle scroll
    window.addEventListener('scroll', updateHeaderBackground);

    // Central function for managing background state
    function updateHeaderBackground() {
        var scrolled = window.scrollY > 0;
        var isMenuOpen = $header.hasClass("menu-open");

        if (scrolled || isMenuOpen) {
            $header.addClass("bg-black");
        } else {
            $header.removeClass("bg-black");
        }
    }



    var interactiveSelectors = 'a, button, input, textarea, select, [tabindex]';
    var tabIndexCounter = 0;
    $(interactiveSelectors).each(function () {
        // Only add tabindex if element is visible and not disabled
        var $el = $(this);
        if ($el.is(':visible') && !$el.is(':disabled')) {
            $el.attr('tabindex', tabIndexCounter++);
        }
    });

    $("#closeButton").click(function (e) {
        var $video = $("#dialog video, #dialog iframe");
        $video.each(function () {
            // For <video> tags
            if (this.tagName.toLowerCase() === "video") {
                this.pause();
                this.currentTime = 0;
            }
            // For <iframe> (e.g., YouTube/Vimeo embeds)
            if (this.tagName.toLowerCase() === "iframe") {
                var src = $(this).attr("src");
                $(this).attr("src", src); // Reloads the iframe to stop playback
            }
        });
    });


    // Only initialize logo carousel if the elements exist on the page
    if ($('#logos_first_row').length > 0) {
        initLogoCarousel('#logos_first_row');
    }
    if ($('#logos_second_row').length > 0) {
        initLogoCarousel('#logos_second_row', { rtl: true }); // Enable right-to-left animation for second row
    }

    // Trigger refresh only if carousels exist
    if ($('#logos_first_row, #logos_second_row').length > 0) {
        $('#logos_first_row, #logos_second_row').trigger('refresh.owl.carousel');
    }

    $("#banner_content").css('padding-top', $('header#mainHeader').outerHeight() + 'px');

});