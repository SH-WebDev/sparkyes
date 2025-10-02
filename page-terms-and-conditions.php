<?php get_header(); ?>
<section class="banner h-full max-h-[600px] content-center" style="background: url(<?= get_stylesheet_directory_uri() ?>/assets/img/terms_and_conditions/banner.jpg)no-repeat center center/cover;">
    <div class="wrapper">
        <div class="content">
            <h1>Lorem ipsum dolor sit amet consectetur.</h1>
            <p class="!text-white">Lorem ipsum dolor sit amet consectetur. Non a molestie risus euismod risus rhoncus ut sollicitudin.</p>
        </div>
    </div>
</section>
<section class="main_content">
    <div class="wrapper">
        <div class="content">
            <?= the_content(); ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>