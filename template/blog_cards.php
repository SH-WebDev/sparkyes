<?php
$title = isset($args['title']) ? $args['title'] : '';
$link = isset($args['link']) ? $args['link'] : '';
$excerpt = isset($args['excerpt']) ? $args['excerpt'] : '';
$img = isset($args['img']) ? $args['img'] : '';
$date = isset($args['date']) ? $args['date'] : '';
$class_main_content = isset($args['class_main_content']) ? $args['class_main_content'] : 'bg-[#FFFCEE]';
$author_img = isset($args['author_img']) ? $args['author_img'] : '';
$class_blog_content = isset($args['class_blog_content']) ? $args['class_blog_content'] : '';
?>
<div class="blog_content <?= $class_blog_content; ?>" onclick="window.location.href='<?= $link ?>'">
    <div class="image relative">
        <?php
        get_template_part('template/image', null, [
            'src' => $img,
            'alt' => $title,
            'class' => 'min-h-[350px] w-full object-cover',
        ]);
        ?>
        <?php if (isset($args['author'])) : ?>
            <div class="flex items-center absolute bottom-[30px] right-[30px] bg-white px-[10px] py-[5px] rounded-[2px] gap-x-[10px]">
                <div class="image">
                    <?php
                    $author_id = get_post_field('post_author', get_the_ID());
                    $author_name = get_the_author_meta('display_name', $author_id);
                    $author_img = get_avatar_url($author_id, ['size' => 96]);
                    get_template_part('template/image', null, [
                        'src' => $author_img,
                        'alt' => $author_name,
                        'class' => 'w-[30px] h-[30px] rounded-full m-0',
                        'width' => 30,
                        'height' => 30,
                    ]);
                    ?>
                </div>
                <p class="text-[14px]"><?= esc_html($args['author']) ?></p>
            </div>
        <?php endif; ?>
    </div>
    <div class="main_content p-[30px] <?= $class_main_content; ?>">
        <?php
        if ($date) : ?>
            <p class="mb-[10px] text-[14px]"><?= $date; ?></p>
        <?php endif; ?>
        <h3 class=""><?= $title ?></h3>
        <?= $excerpt ?>
        <a href="<?= $link ?>" target="_blank" rel="noopener noreferrer" class="red_btn mt-[30px]">Read More</a>
    </div>
</div>