<?php get_header(); ?>
<style>
    blockquote {
        padding: 30px;
        border-radius: 2px;
        background: #FFFAF5;
        box-shadow: 0 4px 15px 0 rgba(0, 0, 0, 0.05);
        margin-bottom: 60px;

        @media (width < 991px) {
            margin-bottom: 50px;
        }

        @media (width < 767px) {
            margin-bottom: 30px;
        }
    }

    section.main_content h2:last-of-type {
        margin: 60px 0 15px 0;

        @media (width < 991px) {
            margin: 50px 0 15px 0;
        }

        @media (width < 767px) {
            margin: 30px 0 15px 0;
        }
    }

    section.main_content a {
        font-weight: 700;
        color: #FF4314;
        text-decoration: underline;
    }
</style>
<section class="banner min-h-[800px] content-center" style="background: linear-gradient(0deg, rgba(4, 8, 12, 0.50) 0%, rgba(4, 8, 12, 0.50) 100%), url('<?= get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>') lightgray 50% / cover no-repeat;">
    <div class="wrapper">
        <div class="content">
            <h1 class="text-white"><?= the_title(); ?></h1>
            <p class="!text-white !mb-[60px]"><?= esc_html(get_the_excerpt()); ?></p>
            <?php
            // Get author information
            $author_id = get_the_author_meta('ID');
            $author_name = get_the_author_meta('display_name');
            $author_img = get_avatar_url($author_id, ['size' => 96]);
            ?>
            <?php
            $author_bio = get_the_author_meta('description', $author_id);
            $author_link = get_author_posts_url($author_id);
            ?>
            <div class="author-container relative group w-fit">
                <div class="author flex items-center gap-x-[10px]">
                    <div class="image">
                        <?php
                        get_template_part('template/image', null, [
                            'src' => $author_img,
                            'alt' => $author_name,
                            'class' => 'inline-block w-12 h-12 rounded-full mr-2 align-middle',
                            'width' => 48,
                            'height' => 48,
                        ]);
                        ?>
                    </div>
                    <p class="name !text-white">Written by <span class="underline font-[700]"><?= esc_html($author_name); ?></span></p>
                </div>

                <div class="author-tooltip absolute w-fit left-auto right-0 top-0 bg-white rounded-lg shadow-lg p-8 text-center opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10">
                    <img src="<?= esc_url($author_img); ?>" alt="<?= esc_attr($author_name); ?>" class="w-24 h-24 rounded-full mx-auto mb-4">
                    <span class="text-sm text-gray-500">Author</span>
                    <h4 class="text-xl font-bold text-black mt-1 mb-4"><?= esc_html($author_name); ?></h4>
                    <?php if ($author_bio) : ?>
                        <p class="text-gray-700 mb-6"><?= esc_html($author_bio); ?></p>
                    <?php endif; ?>
                    <a href="<?= esc_url($author_link); ?>" class="inline-block bg-[#FF4314] text-white font-bold py-3 px-6 rounded no-underline hover:bg-opacity-90 transition-colors">Read More</a>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="main_content">
    <div class="wrapper">
        <div class="content">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            else :
                echo '<p>No content found</p>';
            endif;
            ?>
            <div class="share flex items-center gap-x-[15px] mb:mt-[30px] lg:mt-[50px] mt-[65px]">
                <span class="text-[#FF4314]">Share</span>
                <div class="icons flex items-center gap-x-[10px]">
                    <a href="http://www.facebook.com/sharer/sharer.php?u=<?= urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="8" height="16" viewBox="0 0 8 16" fill="none">
                            <path d="M5.25 9.125H7.125L7.875 6.125H5.25V4.625C5.25 3.8525 5.25 3.125 6.75 3.125H7.875V0.605C7.6305 0.57275 6.70725 0.5 5.73225 0.5C3.696 0.5 2.25 1.74275 2.25 4.025V6.125H0V9.125H2.25V15.5H5.25V9.125Z" fill="#FF4314" />
                        </svg>
                    </a>
                    <a href="http://www.twitter.com/share?url=<?= urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="16" viewBox="0 0 18 16" fill="none">
                            <path d="M13.9449 0.5L9.75248 5.29245L6.12731 0.5H0.875L7.14941 8.70364L1.20311 15.5H3.74913L8.3385 10.2552L12.3497 15.5H17.4702L10.9298 6.85329L16.4893 0.5H13.9449ZM13.0521 13.9769L3.84731 1.94252H5.36031L14.4619 13.9761L13.0521 13.9769Z" fill="#FF4314" />
                        </svg>
                    </a>
                    <a href="http://www.linkedin.com/shareArticle?mini=true&url=<?= urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="linkedin">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                            <path d="M3.80385 2.16741C3.80363 2.60941 3.62783 3.03322 3.31513 3.34561C3.00243 3.658 2.57845 3.83337 2.13644 3.83315C1.69444 3.83293 1.27063 3.65713 0.958242 3.34443C0.645855 3.03173 0.470482 2.60774 0.470703 2.16574C0.470924 1.72374 0.646721 1.29993 0.959421 0.987539C1.27212 0.675152 1.69611 0.499779 2.13811 0.5C2.58011 0.500221 3.00393 0.676018 3.31631 0.988718C3.6287 1.30142 3.80407 1.7254 3.80385 2.16741ZM3.85385 5.06725H0.520701V15.5H3.85385V5.06725ZM9.12022 5.06725H5.80374V15.5H9.08689V10.0253C9.08689 6.97547 13.0617 6.69216 13.0617 10.0253V15.5H16.3532V8.89203C16.3532 3.75065 10.4701 3.94231 9.08689 6.46717L9.12022 5.06725Z" fill="#FF4314" />
                        </svg>
                    </a>
                    <a href="http://" target="_blank" rel="noopener noreferrer" class="copy_link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="16" viewBox="0 0 14 16" fill="none">
                            <path d="M11.6025 15.5C10.9775 15.5 10.4463 15.2812 10.0088 14.8438C9.57129 14.4062 9.35254 13.875 9.35254 13.25C9.35254 13.175 9.37129 13 9.40879 12.725L4.14004 9.65C3.94004 9.8375 3.70879 9.9845 3.44629 10.091C3.18379 10.1975 2.90254 10.2505 2.60254 10.25C1.97754 10.25 1.44629 10.0312 1.00879 9.59375C0.571289 9.15625 0.352539 8.625 0.352539 8C0.352539 7.375 0.571289 6.84375 1.00879 6.40625C1.44629 5.96875 1.97754 5.75 2.60254 5.75C2.90254 5.75 3.18379 5.80325 3.44629 5.90975C3.70879 6.01625 3.94004 6.163 4.14004 6.35L9.40879 3.275C9.38379 3.1875 9.36829 3.10325 9.36229 3.02225C9.35629 2.94125 9.35304 2.8505 9.35254 2.75C9.35254 2.125 9.57129 1.59375 10.0088 1.15625C10.4463 0.71875 10.9775 0.5 11.6025 0.5C12.2275 0.5 12.7588 0.71875 13.1963 1.15625C13.6338 1.59375 13.8525 2.125 13.8525 2.75C13.8525 3.375 13.6338 3.90625 13.1963 4.34375C12.7588 4.78125 12.2275 5 11.6025 5C11.3025 5 11.0213 4.94675 10.7588 4.84025C10.4963 4.73375 10.265 4.587 10.065 4.4L4.79629 7.475C4.82129 7.5625 4.83704 7.647 4.84354 7.7285C4.85004 7.81 4.85304 7.9005 4.85254 8C4.85204 8.0995 4.84904 8.19025 4.84354 8.27225C4.83804 8.35425 4.82229 8.4385 4.79629 8.525L10.065 11.6C10.265 11.4125 10.4963 11.2657 10.7588 11.1597C11.0213 11.0537 11.3025 11.0005 11.6025 11C12.2275 11 12.7588 11.2188 13.1963 11.6562C13.6338 12.0938 13.8525 12.625 13.8525 13.25C13.8525 13.875 13.6338 14.4062 13.1963 14.8438C12.7588 15.2812 12.2275 15.5 11.6025 15.5Z" fill="#FF4314" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="related_blogs bg-[#FFFAF5]">
    <div class="wrapper">
        <div class="header max-w-[650px] flex-col !items-start !ms-0">
            <h2>Related Blogs</h2>
            <p>Lorem ipsum dolor sit amet consectetur. Mauris habitant ac consequat risus urna ut quisque rhoncus. Tristique diam vitae mattis diam nunc vitae tincidunt donec diam.</p>
        </div>
        <div class="grid_box_3 gap-[24px] w-full">
            <?php
            $args = [
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post_status' => 'publish',
            ];
            $query = new WP_Query($args);
            $excluded_post = [];
            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post();
                    $excluded_post[] = get_the_ID();
                    $blog_card_data = [
                        'title' => get_the_title(),
                        'link' => get_permalink(),
                        'date' => get_the_date(),
                        'excerpt' => wpautop(get_the_excerpt()),
                        'img' => get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: get_template_directory_uri() . '/assets/images/placeholder.png',
                        'date' => get_the_date(),
                        'class_main_content' => 'bg-white shadow-[0_4px_15px_0_rgba(0,0,0,0.05)]',
                        'author' => get_the_author(),
                    ];
                    get_template_part('template/blog_cards', null, $blog_card_data);
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>No blog posts found.</p>';
            endif;
            ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>