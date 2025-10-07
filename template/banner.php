<?php
$banner_data = isset($args) ? $args : [];
$banner_margin = isset($args['banner_margin']) ? $args['banner_margin'] : '';
$banner_content = isset($args['banner_content']) ? $args['banner_content'] : 'max-w-[776px]';
?>
<section class="banner min-h-[600px] content-center" style="background: url('<?= esc_attr($banner_data['background_image'] ?? '') ?>')no-repeat center center/cover">
    <div class="wrapper">
        <div class="flex flex-wrap">
            <div class="<?= esc_attr($banner_content) ?>" id="banner_content">
                <?php if (!empty($banner_data['header'])): ?>
                    <h1 class="text-white mb-[15px]"><?= esc_html($banner_data['header']) ?></h1>
                <?php endif; ?>
                <?php
                if (!empty($banner_data['content'])) {
                    // Add class to <p> tags in the content
                    echo preg_replace(
                        '/<p(\s+[^>]*)?>/',
                        '<p$1 class="!text-white">',
                        $banner_data['content']
                    );
                }
                ?>
            </div>
        </div>
    </div>
</section>