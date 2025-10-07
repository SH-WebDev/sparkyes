<?php
$bg_color = $args['bg_color'] ?? '';
$padding_top = $args['padding_top'] ?? '!pt-0';
$main_content_class = $args['main_content_class'] ?? '';
$header = $args['header'] ?? 'Lorem ipsum dolor sit ';
$content = $args['content'] ?? 'Lorem ipsum dolor sit amet consectetur. Mauris habitant ac consequat risus urna ut quisque rhoncus. Tristique diam vitae mattis diam nunc vitae tincidunt donec diam.';
$is_html = ($content !== strip_tags($content));
$content_width = $args['content_width'] ??'max-w-[695px]';
?>
<section class="last_section <?= esc_attr($padding_top); ?>" style="<?= $bg_color ? 'background-color:' . esc_attr($bg_color) . ';' : '' ?>">
    <div class="wrapper">
        <div class="<?= esc_attr($main_content_class); ?> md:py-[150px] py-[100px] md:px-[30px] px-[20px] relative shadow-[0_4px_15px_rgba(0,0,0,0.05)]">
            <div class="<?= esc_attr($content_width); ?> mx-auto flex flex-col items-center">
                <h2 class="text-center"><?= esc_html($header); ?></h2>
                <?= $is_html ? "<p class=\"text-center\">$content</p>" : "<p class=\"text-center\">" . esc_html($content) . "</p>"; ?>
                <a href="<?= get_home_url(); ?>/contact-us/" target="_blank" rel="noopener noreferrer" class="red_btn">Contact Us Now</a>
            </div>
        </div>
    </div>
</section>
<style>
    section.last_section .content::before {
        content: '';
        top: 0;
        position: absolute;
        left: 0;
        width: 198px;
        height: 141px;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="198" height="141" viewBox="0 0 198 141" fill="none"><g clip-path="url(%23clip0_269_1603)"><path d="M71.5483 46.0156L-1.37921 0.00182153L198.282 0.00194168L71.5483 46.0156Z" fill="%23FF4314"/><path d="M71.5474 46.0146L-1.38186 70.3748L-1.37955 0.000700801L71.5474 46.0146Z" fill="%23FF9514"/><path d="M-1.38218 70.3761L71.5483 46.016L-1.37915 140.75L-1.38218 70.3761Z" fill="%23FFD114"/></g><defs><clipPath id="clip0_269_1603"><rect width="198" height="141" fill="white"/></clipPath></defs></svg>');
        background-repeat: no-repeat;
        background-size: contain;
    }

    section.last_section .content::after {
        content: '';
        bottom: 0;
        right: 0;
        position: absolute;
        width: 198px;
        height: 141px;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="198" height="141" viewBox="0 0 198 141" fill="none"><g clip-path="url(%23clip0_269_1608)"><path d="M126.452 94.9834L199.379 140.797L-0.282223 140.797L126.452 94.9834Z" fill="%23FF4314"/><path d="M126.453 94.9854L199.382 70.6252L199.38 140.799L126.453 94.9854Z" fill="%23FF9514"/><path d="M199.382 70.6229L126.452 94.9831L199.379 0.248954L199.382 70.6229Z" fill="%23FFD114"/></g><defs><clipPath id="clip0_269_1608"><rect width="198" height="141" fill="white" transform="translate(198 141) rotate(-180)"/></clipPath></defs></svg>');
        background-repeat: no-repeat;
        background-size: contain;
    }
</style>