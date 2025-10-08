<?php get_header();
// Template Name: About Us
$img_path = get_template_directory_uri() . "/assets/img/about_us/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
    'banner_content' => 'my-[100px] max-w-[776px]'
];
get_template_part('template/banner', null, $banner_data);
?>
<section class="bg-[#FFFEFD]" id="about_us">
    <div class="wrapper">
        <div class="flex items-center flex-wrap">
            <div class="w-6/12 hidden lg:block">
                <div class="image">
                    <?php
                    get_template_part('template/image', null, [
                        'src' => $img_path . 'placeholder.png',
                        'alt' => 'Placeholder Image',
                        'class' => 'object-cover'
                    ]);
                    ?>
                </div>
            </div>
            <div class="lg:w-6/12 w-full lg:ps-10">
                <div class="content lg:max-w-[650px] max-w-full ms-auto me-0">
                    <h2>Lorem ipsum dolor sit amet </h2>
                    <?php
                    get_template_part('template/image', null, [
                        'src' => $img_path . 'placeholder.png',
                        'alt' => 'Placeholder Image',
                        'class' => 'block lg:hidden w-full object-cover'
                    ]);
                    ?>
                    <p>Lorem ipsum dolor sit amet consectetur. Semper venenatis et nisl magna malesuada. Faucibus eu iaculis ultrices gravida platea turpis scelerisque. Ultricies ac sed felis platea leo viverra nisi neque viverra. Id vitae id vitae magna. Sit sed luctus dolor mi. Aenean cursus orci scelerisque lectus et risus ipsum. Orci euismod morbi commodo molestie purus magna quis velit ultricies. Aliquet non vulputate semper viverra porttitor in vivamus ullamcorper. Amet enim et placerat dolor.</p>
                    <p>Ut amet nibh nibh donec quis tempus est tristique. Egestas sit nec massa euismod pulvinar ultrices ipsum sapien sit. Magna quam nisl cursus integer volutpat cras at ligula. Porttitor pretium mi massa nec euismod id eget. Tortor nisl magna orci mauris vitae amet gravida quam amet. Suspendisse vitae egestas ornare interdum. Tortor parturient tortor posuere ultricies. Facilisi erat porttitor elit arcu vel feugiat ac mauris.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mission_vission bg-[linear-gradient(180deg,#FFFEFD_0%,#FFF3E5_100%)] !pb-0">
    <div class="wrapper">
        <div class="flex flex-wrap">
            <div class="header max-w-[640px] mx-auto flex-col items-center">
                <h2 class="text-center">Lorem ipsum dolor sit amet </h2>
                <p class="text-center">Lorem ipsum dolor sit amet consectetur. Faucibus porttitor nisl mattis mi. Aliquam morbi ultrices lectus leo pharetra orci.</p>
            </div>

            <div class="md:grid grid-cols-4 grid-rows-4 gap-[24px] w-full flex flex-col">
                <div class="col-span-2 flex flex-col gap-y-[20px] justify-end row-span-2 box_shadow top_right_bg p-[20px] md:p-[30px]">
                    <?= file_get_contents("{$img_path}/Mission.svg"); ?>
                    <h3>Mission</h3>
                    <p>To spark organizational transformation by empowering a multi-generational workforce for sustainable growth.</p>
                </div>
                <div class="col-span-2 flex flex-col gap-y-[20px] justify-end row-span-2 box_shadow top_right_bg p-[20px] md:p-[30px] col-start-1 row-start-3">
                    <?= file_get_contents("{$img_path}/Vision.svg"); ?>
                    <h3>Vision</h3>
                    <p>To be the first choice for organizations seeking innovative and engaging L&D solutions.</p>
                </div>
                <div class="col-span-2 flex flex-col gap-y-[20px] justify-end row-span-4 col-start-3 row-start-1">
                    <?php
                    get_template_part('template/image', null, [
                        'src' => "{$img_path}placeholder.png",
                        'alt' => 'Placeholder Image',
                        'class' => 'w-full object-cover h-full'
                    ]);
                    ?>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="our_unique_approach bg-[#fff4e7]">
    <div class="wrapper">
        <div class="flex flex-wrap">
            <div class="header mx-auto lg:max-w-[776px] max-full flex-col items-center">
                <h2 class="text-center">Our Unique Approach</h2>
                <p class="text-center">Lorem ipsum dolor sit amet consectetur. Semper venenatis et nisl magna malesuada. Faucibus eu iaculis ultrices gravida platea turpis scelerisque.</p>
            </div>
            <div class="grid_box_4 gap-[24px] w-full mb-60">
                <?php
                $apart_cards = [
                    [
                        'title' => 'Discover',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'img'  => 'Discover.svg',
                        'alt'  => 'Discover',
                    ],
                    [
                        'title' => 'Deepen',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'img'  => 'Deepen.svg',
                        'alt'  => 'Deepen',
                    ],
                    [
                        'title' => 'Define',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'img'  => 'Define.svg',
                        'alt'  => 'Define',
                    ],
                    [
                        'title' => 'Develop',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'img'  => 'Develop.svg',
                        'alt'  => 'Develop',
                    ],
                ];
                foreach ($apart_cards as $card): ?>
                    <div class="grid_box_cards bg-[#FFFCEE] shadow-[0_4px_15px_0_rgba(0,0,0,0.05)]">
                        <div class="icons flex-center-center rounded-[2px] p-[12px] w-fit bg-[#ff43140d] mb-[20px]">
                            <?= file_get_contents("{$img_path}/{$card['img']}"); ?>
                        </div>
                        <h3 class="mb-[20px]"><?= $card['title']; ?></h3>
                        <p><?= $card['desc']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="we_work_width">
    <div class="wrapper">
        <div class="flex flex-col">
            <div class="w-full">
                <div class="header flex-center-center flex-col mx-auto mb-60 max-w-[650px]">
                    <h2 class="text-center">We’ve Worked With</h2>
                    <p class="text-center">SPARK partners with organizations across industries—from corporations and startups to schools and non-profits—to deliver meaningful, results-driven learning experiences. Our growing network of clients reflects our commitment to tailored solutions, long-term collaboration, and sustainable impact.</p>
                </div>
            </div>
            <?= get_template_part('template/logo_carousel') ?>
        </div>
</section>

<?php
$args = [
    'bg_color' => 'white',
    'main_content_class' => 'bg-white content',
    'padding_top' => '!unset',
];
get_template_part('template/last_section', null, $args);
get_footer(); ?>