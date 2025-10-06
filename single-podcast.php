<?php get_header();
$img_path = get_template_directory_uri() . "/assets/img/about_us/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
];
get_template_part('template/banner', null, $banner_data);
?>

<?php get_footer(); ?>
.
