<?php

/**
 * Theme setup and customization functions.
 *
 * - Adds theme support for post thumbnails, post formats, WooCommerce, and product gallery features.
 * - Registers primary and secondary navigation menus.
 * - Removes <br> tags from Contact Form 7 forms and disables automatic <p> tag wrapping.
 * - Replaces the default excerpt meta box with a TinyMCE (WYSIWYG) editor for excerpts.
 * - Saves a list of active plugins (including network-activated plugins in multisite) to a file named 'plugin.txt' in the theme directory.
 *
 * Hooks and Filters:
 * - after_setup_theme: Initializes theme features and menus.
 * - wpcf7_form_elements: Filters Contact Form 7 form HTML to remove <br> tags.
 * - wpcf7_autop_or_not: Disables automatic <p> tag wrapping in Contact Form 7 forms.
 * - add_meta_boxes: Replaces the excerpt meta box with a WYSIWYG editor.
 * - admin_init: Saves the list of active plugins to a file.
 */

if (! function_exists('theme_setup')) :
    function theme_setup_setup()
    {
        add_theme_support('post-thumbnails');
        add_theme_support('post-formats', array('aside', 'gallery', 'quote', 'image', 'video'));
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');

        register_nav_menus(array(
            'primary' => __('Primary Menu', 'theme_setup'),
            'quick-links' => __('Quick Links', 'theme_setup'),
            'core-programs' => __('Core Programs', 'theme_setup'),
        ));
    }
    add_action('after_setup_theme', 'theme_setup_setup');
endif;

function remove_br_from_cf7_form($form)
{

    $form = str_replace('<br>', '', $form);
    $form = str_replace('<br />', '', $form);
    return $form;
}
add_filter('wpcf7_form_elements', 'remove_br_from_cf7_form');

// Remove <br> tags from the_content output
function remove_br_from_content($content)
{
    $content = str_replace('<br>', '', $content);
    $content = str_replace('<br />', '', $content);
    return $content;
}
add_filter('the_content', 'remove_br_from_content');

// disable wrapper of cf7 p tag
add_filter('wpcf7_autop_or_not', '__return_false');






require_once get_template_directory() . '/assets.php';
require_once get_template_directory() . '/functions/save_active_plugins_list.php';
require_once get_template_directory() . '/functions/wysiwyg_excerpt_meta_box_callback.php';
require_once get_template_directory() . '/functions/dequeue_wp_block_library_css.php';
require_once get_template_directory() . '/functions/minify_html_output.php';
require_once get_template_directory() . '/functions/assets.php';

