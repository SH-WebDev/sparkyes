<?php get_header();
//Template Name: Micro Credential Certification
$img_path = get_template_directory_uri() . "/assets/img/micro_credential_certification/";
$img_path_home = get_template_directory_uri() . '/assets/img/homepage/';
$home_url = get_home_url();
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
    'banner_content' => 'my-[100px] max-w-[1096px]'
];
get_template_part('template/banner', null, $banner_data);
?>
<section class="why_hire_another_company">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'left_image.jpg',
                        'alt' => 'Lorem ipsum dolor sit amet consectetur.',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Lorem ipsum dolor sit amet consectetur.</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'left_image.jpg',
                        'alt' => 'Lorem ipsum dolor sit amet consectetur.',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>Lorem ipsum dolor sit amet consectetur. Cursus est euismod consectetur enim aliquam ornare consequat fermentum. Amet malesuada ullamcorper tellus nulla. Augue morbi sagittis non in id facilisis in vitae tortor. Ut sit viverra sed pulvinar semper lobortis cras ultrices vitae.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="why_hire_another_company bg-gradient-to-b from-white to-orange-50">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] mr-auto lg:pr-10">
                    <h2 class="max-[991px]:!mb-[20px]">Lorem ipsum dolor sit amet consectetur.</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'right_image.jpg',
                        'alt' => 'Lorem ipsum dolor sit amet consectetur.',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>Lorem ipsum dolor sit amet consectetur. Cursus est euismod consectetur enim aliquam ornare consequat fermentum. Amet malesuada ullamcorper tellus nulla. Augue morbi sagittis non in id facilisis in vitae tortor. Ut sit viverra sed pulvinar semper lobortis cras ultrices vitae.</p>
                </div>
            </div>
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'right_image.jpg',
                        'alt' => 'Lorem ipsum dolor sit amet consectetur.',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Communication Skills for Business',
                        'img_src' => $img_path . 'Communication Skills for Business.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Entrepreneurship and Small Business',
                        'img_src' => $img_path . 'Entrepreneurship and Small Business.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'IC3 Digital Literacy Certification',
                        'img_src' => $img_path . 'IC3 Digital Literacy Certification.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'IT Specialist Certification',
                        'img_src' => $img_path . 'IT Specialist Certification.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Meta Certification',
                        'img_src' => $img_path . 'Meta Certification.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Microsoft Certified Fundamentals',
                        'img_src' => $img_path . 'Microsoft Certified Fundamentals.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Microsoft Office Specialist Program',
                        'img_src' => $img_path . 'Microsoft Office Specialist Program.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Microsoft Certified Educator Program',
                        'img_src' => $img_path . 'Microsoft Certified Educator Program.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'PMI Project Management Ready Certification',
                        'img_src' => $img_path . 'PMI Project Management Ready Certification.png',
                        'desc' => 'Lorem ipsum dolor sit amet consectetur. Rhoncus imperdiet et purus at malesuada. Aliquam lobortis sed morbi integer.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                ];


                foreach ($how_we_spark_cards as $card) :
                    get_template_part('template/cards', null, $card);
                endforeach;
                ?>
            </div>
        </div>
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