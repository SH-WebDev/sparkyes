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

<?php
// Check if ACF flexible content field exists and has rows
if (function_exists('have_rows') && have_rows('main_content')) :
    $layout_count = 0;
    while (have_rows('main_content')) : the_row();
        $layout_count++;

        // Get the image content group fields
        $image_content_group = get_sub_field('image_content');
        $content = $image_content_group['content'] ?? '';
        $image = $image_content_group['image'] ?? '';
        $social_media = $image_content_group['social_media'] ?? array();

        // Determine layout direction (alternate between left-right and right-left)
        $is_reverse = ($layout_count % 2 == 0);
?>
        <?php
        // Get total number of layouts to identify the last one
        $total_layouts = count(get_field('main_content'));
        $is_last_section = ($layout_count === $total_layouts);
        ?>
        <section class="main_content <?= $is_last_section ? 'bg-[#FFFAF5]' : '' ?>">
            <div class="wrapper">
                <div class="flex justify-between items-center flex-wrap <?= $is_reverse ? 'flex-row-reverse' : '' ?> gap-y-[50px]">
                    <div class="w-full lg:w-6/12">
                        <div class="content lg:max-w-[650px] <?= $is_reverse ? 'ml-auto lg:pl-10' : 'mr-auto' ?>">
                            <?= $content; ?>

                            <?php if (!empty($social_media)) : ?>
                                <p class="mb-[15px] !font-bold mt-[30px] mb:mt-[40px] lg:mt-[60px]">Follow Me on My Socials</p>
                                <ul class="!p-0 flex items-center gap-x-[15px]">
                                    <?php foreach ($social_media as $social) :
                                        $social_url = $social['social_media_links'] ?? '';
                                        if (!empty($social_url)) :
                                            // Determine social media type from URL
                                            $social_type = '';
                                            $icon_svg = '';

                                            if (strpos($social_url, 'facebook.com') !== false) {
                                                $social_type = 'Facebook';
                                                $icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="24" viewBox="0 0 13 24" fill="none"><path d="M8.66667 13.8H11.7619L13 9H8.66667V6.6C8.66667 5.364 8.66667 4.2 11.1429 4.2H13V0.168C12.5964 0.1164 11.0723 0 9.46276 0C6.10133 0 3.71429 1.9884 3.71429 5.64V9H0V13.8H3.71429V24H8.66667V13.8Z" fill="#FF4314" /></svg>';
                                            } elseif (strpos($social_url, 'linkedin.com') !== false) {
                                                $social_type = 'LinkedIn';
                                                $icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none"><path d="M5.24659 2.66785C5.24624 3.37506 4.96953 4.05316 4.47732 4.55298C3.98511 5.05279 3.31772 5.33339 2.62198 5.33304C1.92624 5.33268 1.25914 5.05141 0.767418 4.55109C0.275701 4.05077 -0.000347542 3.37239 3.28386e-07 2.66519C0.000348199 1.95798 0.277064 1.27988 0.769273 0.780063C1.26148 0.280243 1.92887 -0.000353269 2.62461 3.33797e-07C3.32035 0.000353936 3.98746 0.281629 4.47917 0.781948C4.97089 1.28227 5.24694 1.96065 5.24659 2.66785ZM5.32529 7.30759H0.0786991V24H5.32529V7.30759ZM13.6149 7.30759H8.39454V24H13.5624V15.2405C13.5624 10.3608 19.819 9.90745 19.819 15.2405V24H25V13.4273C25 5.20104 15.7398 5.50769 13.5624 9.54747L13.6149 7.30759Z" fill="#FF4314" /></svg>';
                                            } elseif (strpos($social_url, 'instagram.com') !== false) {
                                                $social_type = 'Instagram';
                                                $icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M11.9789 7.76367C10.8555 7.76367 9.77815 8.20994 8.98379 9.0043C8.18943 9.79865 7.74316 10.876 7.74316 11.9994C7.74316 13.1228 8.18943 14.2002 8.98379 14.9946C9.77815 15.7889 10.8555 16.2352 11.9789 16.2352C13.1023 16.2352 14.1797 15.7889 14.974 14.9946C15.7684 14.2002 16.2147 13.1228 16.2147 11.9994C16.2147 10.876 15.7684 9.79865 14.974 9.0043C14.1797 8.20994 13.1023 7.76367 11.9789 7.76367Z" fill="#FF4314" /><path fill-rule="evenodd" clip-rule="evenodd" d="M5.16373 0.3764C9.69408 -0.125467 14.266 -0.125467 18.7963 0.3764C21.2713 0.652701 23.2667 2.60115 23.5573 5.08526C24.0942 9.67899 24.0942 14.3196 23.5573 18.9134C23.2667 21.3975 21.2713 23.3459 18.7976 23.6235C14.2669 24.1255 9.69451 24.1255 5.16373 23.6235C2.68874 23.3459 0.693378 21.3975 0.40274 18.9147C-0.134247 14.3205 -0.134247 9.67942 0.40274 5.08526C0.693378 2.60115 2.68874 0.652701 5.16373 0.3764ZM18.4966 4.17946C18.1509 4.17946 17.8194 4.31677 17.575 4.56119C17.3306 4.8056 17.1933 5.13711 17.1933 5.48277C17.1933 5.82842 17.3306 6.15993 17.575 6.40434C17.8194 6.64876 18.1509 6.78607 18.4966 6.78607C18.8422 6.78607 19.1737 6.64876 19.4182 6.40434C19.6626 6.15993 19.7999 5.82842 19.7999 5.48277C19.7999 5.13711 19.6626 4.8056 19.4182 4.56119C19.1737 4.31677 18.8422 4.17946 18.4966 4.17946ZM5.78932 11.9993C5.78932 10.3574 6.44155 8.7828 7.60254 7.62181C8.76352 6.46083 10.3382 5.80859 11.98 5.80859C13.6219 5.80859 15.1965 6.46083 16.3575 7.62181C17.5185 8.7828 18.1708 10.3574 18.1708 11.9993C18.1708 13.6412 17.5185 15.2158 16.3575 16.3768C15.1965 17.5378 13.6219 18.19 11.98 18.19C10.3382 18.19 8.76352 17.5378 7.60254 16.3768C6.44155 15.2158 5.78932 13.6412 5.78932 11.9993Z" fill="#FF4314" /></svg>';
                                            } elseif (strpos($social_url, 'twitter.com') !== false || strpos($social_url, 'x.com') !== false) {
                                                $social_type = 'Twitter/X';
                                                $icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" fill="#FF4314"/></svg>';
                                            } else {
                                                $social_type = 'Website';
                                                $icon_svg = '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.94-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z" fill="#FF4314"/></svg>';
                                            }
                                    ?>
                                            <li class="!list-none">
                                                <a href="<?= esc_url($social_url); ?>" target="_blank" rel="noopener noreferrer" title="<?= esc_attr($social_type); ?>">
                                                    <?= $icon_svg; ?>
                                                </a>
                                            </li>
                                    <?php endif;
                                    endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="w-full lg:w-6/12">
                        <div class="image">
                            <?php if (!empty($image)) : ?>
                                <?php
                                get_template_part('template/image', null, [
                                    'src' => $image,
                                    'alt' => 'Coach Image',
                                    'class' => 'w-full object-cover'
                                ]);
                                ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php
    endwhile;
else :
    // Fallback content if no ACF data
    ?>
    <section class="main_content">
        <div class="wrapper">
            <div class="content text-center">
                <p>No content available. Please add content through the admin panel.</p>
            </div>
        </div>
    </section>
<?php
endif;
?>

<?php get_footer(); ?>