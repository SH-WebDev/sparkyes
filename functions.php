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


// --- Ajax: fetch Spotify album tracks via server (keeps secrets safe)
add_action('wp_ajax_get_spotify_tracks', 'theme_get_spotify_tracks');
add_action('wp_ajax_nopriv_get_spotify_tracks', 'theme_get_spotify_tracks');

function theme_get_spotify_tracks()
{
    $album_id = isset($_GET['album_id']) ? sanitize_text_field($_GET['album_id']) : '';
    $page    = max(1, intval($_GET['page'] ?? 1));
    $limit   = min(50, max(1, intval($_GET['limit'] ?? 9)));
    $market  = sanitize_text_field($_GET['market'] ?? 'US');
    if (!$album_id) wp_send_json_error(['message' => 'Missing album_id'], 400);

    // get cached app token
    $token = get_transient('spotify_app_token');
    if (!$token) {
        $response = wp_remote_post('https://accounts.spotify.com/api/token', [
            'headers' => ['Content-Type' => 'application/x-www-form-urlencoded'],
            'body'    => [
                'grant_type'    => 'client_credentials',
                'client_id'     => SPOTIFY_CLIENT_ID,
                'client_secret' => SPOTIFY_CLIENT_SECRET,
            ],
            'timeout' => 20,
        ]);
        if (is_wp_error($response)) wp_send_json_error(['message' => $response->get_error_message()], 500);
        $data = json_decode(wp_remote_retrieve_body($response), true);
        if (empty($data['access_token'])) wp_send_json_error(['message' => 'Token failure'], 500);
        $token = $data['access_token'];
        set_transient('spotify_app_token', $token, intval($data['expires_in'] ?? 3600) - 30);
    }

    $offset = ($page - 1) * $limit;
    $url = add_query_arg([
        'limit'  => $limit,
        'offset' => $offset,
        'market' => $market,
    ], "https://api.spotify.com/v1/albums/{$album_id}/tracks");

    $rsp = wp_remote_get($url, ['headers' => ['Authorization' => "Bearer $token"], 'timeout' => 20]);
    if (is_wp_error($rsp)) wp_send_json_error(['message' => $rsp->get_error_message()], 500);

    $json = json_decode(wp_remote_retrieve_body($rsp), true);
    if (empty($json['items'])) wp_send_json_success(['items' => [], 'total' => 0, 'page' => $page, 'limit' => $limit]);

    // Get album info for image
    $album_url = "https://api.spotify.com/v1/albums/{$album_id}";
    $album_response = wp_remote_get($album_url, ['headers' => ['Authorization' => "Bearer $token"], 'timeout' => 20]);
    $album_data = json_decode(wp_remote_retrieve_body($album_response), true);
    $album_image = $album_data['images'][0]['url'] ?? '';
    
    $items = array_map(function ($track) use ($album_image, $album_data) {
        return [
            'id' => $track['id'],
            'name' => $track['name'],
            'description' => 'Artist: ' . implode(', ', array_column($track['artists'], 'name')),
            'image' => $album_image,
            'audio_preview_url' => $track['preview_url'] ?? '',
            'external_url' => $track['external_urls']['spotify'] ?? '',
            'release_date' => $album_data['release_date'] ?? '',
            'duration_ms' => intval($track['duration_ms'] ?? 0),
        ];
    }, $json['items']);

    wp_send_json_success([
        'items' => $items,
        'total' => intval($json['total'] ?? count($items)),
        'page'  => $page,
        'limit' => $limit,
    ]);
}

// --- Enqueue the frontend script and pass ajax url
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_script('podcast-grid', get_template_directory_uri() . '/inc/js/podcast-grid.js', [], null, true);
    wp_localize_script('podcast-grid', 'PodcastGrid', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
    ]);
});


/**
 * Redirects attachment pages to a post or page with the same slug if one exists.
 *
 * This prevents WordPress from showing an attachment page when a post or page
 * shares the same URL slug as an uploaded image.
 * 
 * TEMPORARILY DISABLED - causing conflicts with custom post types
 */
function custom_redirect_attachment_to_post()
{
    // Disabled to prevent conflicts
    return;
    
    // Only run this for attachment pages, not for posts/pages
    if (is_attachment()) {
        global $post;
        if (isset($post->post_name)) {
            // Get all public post types
            $post_types = get_post_types(array('public' => true), 'names');
            // Remove 'attachment' from the list to avoid conflicts
            unset($post_types['attachment']);
            
            $args = array(
                'name'           => $post->post_name,
                'post_type'      => array_values($post_types),
                'post_status'    => 'publish',
                'posts_per_page' => 1
            );
            $post_query = new WP_Query($args);
            if ($post_query->have_posts()) {
                $post_query->the_post();
                wp_redirect(get_permalink(), 301);
                exit;
            }
            wp_reset_postdata();
        }
    }
}
add_action('template_redirect', 'custom_redirect_attachment_to_post');