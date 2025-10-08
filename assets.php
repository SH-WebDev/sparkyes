<?php

function theme_enqueue_all_assets()
{
    $theme_dir = get_template_directory_uri();
    $css_path = $theme_dir . '/inc/css';

    // ✅ Enqueue final Tailwind build (output.css)
    wp_enqueue_style(
        'main-css',
        $theme_dir . '/src/output.css',
        array(),
        file_exists(get_template_directory() . '/src/output.css') ? filemtime(get_template_directory() . '/src/output.css') : null
    );

    // Local stylesheets
    wp_enqueue_style('header-css', $css_path . '/header.css', array(), null);
    wp_enqueue_style('footer-css', $css_path . '/footer.css', array(), null);
    wp_enqueue_style('global-css', $css_path . '/global.css', array(), null);

    // Preload global.css for faster styling
    add_action('wp_head', function () use ($css_path) {
        echo '<link rel="preload" as="style" href="' . $css_path . '/global.css" />';
    }, 1);

    // Font stylesheet
    wp_enqueue_style('mark-font-css', $theme_dir . '/assets/fonts/Mark/stylesheet.css', array(), null);

    // ✅ jQuery (local version to avoid conflicts)
    wp_enqueue_script(
        'custom-jquery',
        $theme_dir . '/inc/js/jquery.min.js',
        array(),
        null,
        true
    );

    // ✅ Functions.js (depends on custom jQuery)
    wp_enqueue_script(
        'custom-functions',
        $theme_dir . '/inc/js/functions.js',
        array('custom-jquery'),
        null,
        true
    );

    // ✅ Flowbite JS
    wp_enqueue_script(
        'flowbite-js',
        $theme_dir . '/inc/js/flowbite.js',
        array(),
        '2.3.0',
        true
    );

    // ✅ Front Page Specific Assets
    if (is_front_page()) {
        wp_enqueue_style('index-css', $css_path . '/index.css', array(), null);
    }

    // ✅ Owl Carousel (for homepage, home, and about-us pages)
    if (is_front_page() || is_home() || is_page('about-us')) {
        // Owl Carousel CSS
        wp_enqueue_style(
            'owl-carousel-css',
            $css_path . '/owl.carousel.min.css',
            array(),
            '2.3.4'
        );
        wp_enqueue_style(
            'owl-theme-default-css',
            $css_path . '/owl.theme.default.css',
            array('owl-carousel-css'),
            '2.3.4'
        );

        // Owl Carousel JS
        wp_enqueue_script(
            'owl-carousel-js',
            $theme_dir . '/inc/js/owl.carousel.min.js',
            array('custom-jquery'),
            '2.3.4',
            true
        );
    }
}

// Set priority to 1 to load before other enqueued assets
add_action('wp_enqueue_scripts', 'theme_enqueue_all_assets', 1);
