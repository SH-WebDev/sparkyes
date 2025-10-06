<?php get_header(); ?>
<section class="banner min-h-[600px] content-center" style="background: linear-gradient(0deg, rgba(4, 8, 12, 0.50) 0%, rgba(4, 8, 12, 0.50) 100%), url('<?php if (function_exists('get_field')) {
                                                                                                                                                            echo esc_url(get_field('background_image', get_the_ID()));
                                                                                                                                                        } ?>') lightgray 50% / cover no-repeat;">
    <div class="wrapper">
        <div class="max-w-[776px]" id="banner_content">
            <h1 class="text-white">
                <?= the_title(); ?>
            </h1>
            <p class="!text-white !mb-[60px]">
                <?= esc_html(get_the_content()); ?>
            </p>
        </div>
    </div>
</section>

<?= get_template_part('template/flexible-content', null, ['post_id' => get_the_ID()]); ?>

<?php get_footer(); ?>