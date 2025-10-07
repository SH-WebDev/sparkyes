<?php
$img_src    = $args['img_src'] ?? '';
$img_alt    = $args['img_alt'] ?? '';
$img_class  = $args['img_class'] ?? '';
$title      = $args['title'] ?? '';
$desc       = $args['desc'] ?? '';
$is_html = ($desc !== strip_tags($desc));
$link       = $args['link'] ?? '';
$link_text  = $args['link_text'] ?? '';
$class = $args['class'] ?? '';
?>

<article class="item p-[30px] my-[10px] shadow-[0px_4px_15px_0px_rgba(0,0,0,0.05)] bg-white <?= esc_attr($class) ?>">
    <div class="content">
        <div class="svg mb-[20px] bg-[#FF43140D] w-[40px] h-[40px] flex items-center justify-center rounded-[2px]">
            <?php
            get_template_part('template/image', null, [
                'src'   => $img_src,
                'alt'   => $img_alt,
                'class' => $img_class
            ]);
            ?>
        </div>
        <h3 class="mb-[20px]"><?= $title ?></h3>
        <?= $is_html ? "<p class=\"\">$desc</p>" : "<p class=\"\">" . esc_html($desc) . "</p>"; ?>
    </div>
    <?php if (!empty($link) || !empty($link_text)) : ?>
        <a href="<?= esc_url($link) ?>"
            aria-label="<?= esc_attr($link_text) ?>"
            class="red_btn mt-[30px]">
            <?= esc_html($link_text) ?>
        </a>
    <?php endif; ?>
</article>