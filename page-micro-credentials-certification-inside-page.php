<?php get_header(); 
//Template Name: Micro Credentials Certification Inside Page
$img_path = get_template_directory_uri() . "/assets/img/micro_credentials_certification_inside/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
    'banner_content' => 'my-[100px] max-w-[776px]'
];
get_template_part('template/banner', null, $banner_data);
?>

<?php get_footer(); ?>