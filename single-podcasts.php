<?php get_header();
$img_path = get_template_directory_uri() . "/assets/img/about_us/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
];
get_template_part('template/banner', null, $banner_data);
?>
<?= get_template_part('template/flexible-content', null, ['post_id' => get_the_ID()]);
$args = [
    'bg_color' => '#FFFAF5',
    'main_content_class' => 'bg-white content',
];
get_template_part('template/last_section', null, $args) ?>
<?php get_footer(); ?>
.