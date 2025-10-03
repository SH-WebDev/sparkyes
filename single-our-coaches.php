<?php get_header(); ?>
<section class="banner min-h-[800px] content-center" style="background: linear-gradient(0deg, rgba(4, 8, 12, 0.50) 0%, rgba(4, 8, 12, 0.50) 100%), url('<?= get_field(get_the_ID(), 'background_image'); ?>') lightgray 50% / cover no-repeat;">
    <div class="wrapper">
        <div class="content">
            <h1 class="text-white"><?= the_title(); ?></h1>
            <p class="!text-white !mb-[60px]"><?= the_content(); ?></p>
        </div>
    </div>
</section>F
<?php get_footer(); ?>