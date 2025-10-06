<?php
function enqueue_custom_theme_scripts()
{
    // It's generally recommended to use the jQuery version bundled with WordPress.
    // However, to enqueue the specific files requested:

    // Enqueue custom jQuery. Note: This can cause conflicts with plugins.
    // A better approach is to use wp_deregister_script('jquery') and then wp_register_script()
    // if you must use a different version.
    wp_enqueue_script(
        'custom-jquery',
        get_stylesheet_directory_uri() . '/inc/js/jquery.min.js',
        array(),
        null, // No version number
        true  // Load in footer
    );

    // Enqueue custom functions.js, dependent on your custom jQuery
    wp_enqueue_script(
        'custom-functions',
        get_stylesheet_directory_uri() . '/inc/js/functions.js',
        array('custom-jquery'), // Depends on the custom jQuery enqueued above
        null, // No version number
        true  // Load in footer
    );

    // Enqueue Flowbite CSS
    // wp_enqueue_style(
    //     'flowbite-css',
    //     'https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css',
    //     array(),
    //     '2.3.0',
    //     'all'
    // );

    // Enqueue Flowbite JS
    wp_enqueue_script(
        'flowbite-js',
        get_stylesheet_directory_uri() . '/inc/js/flowbite.js',
        array(),
        '2.3.0',
        true
    );
}

function enqueue_owl_carousel()
{
    // Enqueue Owl Carousel on homepage and about-us page where logo carousel is used
    if (is_front_page() || is_home() || is_page('about-us')) {
        // Enqueue Owl Carousel CSS
        wp_enqueue_style(
            'owl-carousel-css',
            get_template_directory_uri() . '/inc/css/owl.carousel.min.css',
            array(),
            '2.3.4',
            'all'
        );
        wp_enqueue_style(
            'owl-theme-default-css',
            get_template_directory_uri() . '/inc/css/owl.theme.default.css',
            array('owl-carousel-css'),
            '2.3.4',
            'all'
        );

        // Enqueue Owl Carousel JS
        wp_enqueue_script(
            'owl-carousel-js',
            get_template_directory_uri() . '/inc/js/owl.carousel.min.js',
            array('custom-jquery'), // Use the custom jQuery to ensure proper order
            '2.3.4',
            true // Load script in the footer
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_owl_carousel');

add_action('wp_enqueue_scripts', 'enqueue_custom_theme_scripts');