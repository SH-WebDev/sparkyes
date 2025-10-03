<?php get_header();
//Template Name: Our Coaches
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
];
get_template_part('template/banner', null, $banner_data);
?>
<section class="our_coaches">
    <div class="wrapper">
        <div class="header">
            <h2 class="text-center">Lorem ipsum dolor sit amet </h2>
            <p class="text-center">Lorem ipsum dolor sit amet consectetur. Faucibus porttitor nisl mattis mi. Aliquam morbi ultrices lectus leo pharetra orci.</p>
        </div>
        <div class="grid_box_3 gap-[24px] w-full">
            <?php
            $args = [
                'post_type' => 'our-coaches',
                'posts_per_page' => 6,
                'post_status' => 'publish',
            ];
            $query = new WP_Query($args);
            $excluded_post = [];
            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $excluded_post[] = get_the_ID();
                    $blog_card_data = [
                        'title' => get_the_title(),
                        'link' => get_permalink(),
                        'excerpt' => wpautop(get_the_excerpt()),
                        'img' => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: get_template_directory_uri() . '/assets/images/placeholder.png',
                        'class_main_content' => 'bg-white shadow-[0_4px_15px_0_rgba(0,0,0,0.05)]',
                        'class_blog_content' => 'rounded-[2px] shadow-[0_4px_15px_0_rgba(0,0,0,0.05)]',
                    ];
                    get_template_part('template/blog_cards', null, $blog_card_data);
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No Coaches Found</p>';
            endif;
            ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>