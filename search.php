<?php get_header();
global $wp_query;
$s = sanitize_text_field(get_query_var('s'));

// Get search context to determine what to search
$search_context = isset($_GET['search_context']) ? sanitize_text_field($_GET['search_context']) : 'all';

// Set post type based on context
$post_type = 'post';

// Prepare additional query arguments based on context
$additional_args = [];

// Add category filtering based on search context
if ($search_context === 'post') {
    // Option 1: If you have a specific category for blogs
    $blog_category = get_category_by_slug('post'); // or 'blog'
    if ($blog_category) {
        $additional_args['cat'] = $blog_category->term_id;
    }
    // Option 2: Exclude news category from blogs
    $news_category = get_category_by_slug('news');
    if ($news_category) {
        $additional_args['cat'] = '-' . $news_category->term_id; // Exclude news
    }
    $search_title = 'Blog';
} elseif ($search_context === 'news') {
    // Search only in news category
    $news_category = get_category_by_slug('news');
    if ($news_category) {
        $additional_args['cat'] = $news_category->term_id;
    }
    $search_title = 'News';
} else {
    $search_title = 'All Posts';
}

$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
$args = array_merge([
    's' => $s,
    'paged' => $paged,
    'posts_per_page' => 9,
    'post_type' => $post_type,
    'post_status' => 'publish',
], $additional_args);

$search_query = new WP_Query($args);
?>
<section class="banner min-h-[600px] content-center" style="background: url('<?= get_stylesheet_directory_uri(); ?>/assets/img/search/banner.jpg') no-repeat center center / cover;">
    <div class="wrapper">
        <h1 class="text-white"><?= $search_title ?> Search Results for: "<?= esc_html(get_search_query()); ?>"</h1>
    </div>
</section>
<section class="search_results">
    <div class="wrapper">
        <?php if ($search_query->have_posts()) : ?>
            <div class="grid_box_3 gap-[24px] w-full mb-60">
                <?php while ($search_query->have_posts()) : $search_query->the_post(); ?>
                    <?php
                    $blog_card_data = [
                        'title' => get_the_title(),
                        'link' => get_permalink(),
                        'excerpt' => wpautop(get_the_excerpt()),
                        'img' => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: get_template_directory_uri() . '/assets/images/placeholder.png',
                        'date' => get_the_date(),
                        'author' => get_the_author(),
                    ];
                    get_template_part('template/blog_cards', null, $blog_card_data);
                    ?>
                <?php endwhile; ?>
            </div>
            <div class="pagination flex items-center gap-x-[17px] mx-auto justify-center">
                <?php
                // Pagination logic
                $total_pages = $search_query->max_num_pages;
                if ($total_pages > 1) {
                    $current_page = max(1, get_query_var('paged'));
                    $links = paginate_links([
                        'total' => $total_pages,
                        'current' => $current_page,
                        'prev_text' => '&laquo; Previous',
                        'next_text' => 'Next &raquo;',
                        'type' => 'array'
                    ]);
                    if ($links) {
                        foreach ($links as $link) {
                            echo '<div class="pagination-item">' . $link . '</div>';
                        }
                    }
                }
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <div class="no-results text-center py-20">
                <h2>No <?= strtolower($search_title) ?> found</h2>
                <p>Sorry, no <?= strtolower($search_title) ?> match your search criteria. Please try different keywords.</p>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>