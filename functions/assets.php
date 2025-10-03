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
}
add_action('wp_enqueue_scripts', 'enqueue_custom_theme_scripts');

function enqueue_owl_carousel_for_about_us()
{
    // Use is_page() with the page slug, title, or ID.
    // Using the slug 'about-us' is a common and reliable method.
    if (is_page('about-us')) {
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
            array('jquery'), // Owl Carousel depends on jQuery
            '2.3.4',
            true // Load script in the footer
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_owl_carousel_for_about_us');
