<?php get_header();
//Template Name: Organizational Development
$img_path = get_template_directory_uri() . "/assets/img/organizational_development/";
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
                        'title' => 'Organizational Need Analysis',
                        'img_src' => $img_path . 'Organizational Need Analysis.png',
                        'desc' => 'Unlock your organization\'s full potential with Spark’s Organizational Needs Analysis. Our expert-led assessment identifies performance gaps, strategic challenges, and development opportunities across teams, systems, and processes. We deliver actionable insights tailored to your goals—empowering smarter decisions, improved efficiency, and sustainable growth.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Employee Engagement Survey',
                        'img_src' => $img_path . 'Employee Engagement Survey.png',
                        'desc' => 'Spark’s Employee Engagement Survey helps you understand what truly drives your people. Through data-driven insights and confidential feedback, we measure morale, motivation, and workplace culture—empowering you to take meaningful action that boosts retention, performance, and employee satisfaction.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Competency Mapping',
                        'img_src' => $img_path . 'Competency Mapping.png',
                        'desc' => 'Competency Mapping service offered by Spark identifies the key skills, behaviors, and attributes needed for success in every role. By aligning talent capabilities with business goals, we help you build targeted development plans, strengthen performance, and drive strategic growth from within.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Performance Management',
                        'img_src' => $img_path . 'Performance Management.png',
                        'desc' => 'Spark’s Performance Management solutions help organizations build a culture of accountability and growth. From goal setting to continuous feedback and performance reviews, we provide tools and frameworks that align individual contributions with business objectives—driving productivity, development, and results.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Organizational Structure Assessment',
                        'img_src' => $img_path . 'Organizational Structure Assessment.png',
                        'desc' => 'An Organizational Structure Assessment evaluates the effectiveness of your current setup to ensure it supports your strategy, people, and growth. Spark identifies inefficiencies, clarify roles, and recommend structure improvements that enhance agility, collaboration, and overall performance.',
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