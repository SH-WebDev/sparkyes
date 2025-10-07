<?php get_header();
//Template Name: Core Programs
$img_path = get_template_directory_uri() . "/assets/img/core_programs/";
$img_path_home = get_template_directory_uri() . '/assets/img/homepage/';
$home_url = get_home_url();
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
];
get_template_part('template/banner', null, $banner_data);
?>
<section class="core_programs bg-gradient-to-b from-white to-orange-50">
    <div class="wrapper">
        <div class="flex">
            <div class="header mx-auto max-w-[798px] mb-60">
                <h2 class="text-center">Core Programs</h2>
                <p class="text-center">Our core programs are designed to address real-world challenges in leadership, collaboration, and professional growth. Each offering is built on experiential learning principles, ensuring relevance, engagement, and long-term impact for individuals and organizations.</p>
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-[24px]">
            <?php
            $cards = [
                [
                    'img_src' => $img_path_home . 'Team Building Activities.png',
                    'img_alt' => 'Team Building Activities',
                    'img_class' => '',
                    'title' => 'Team Building <br class="d-none d-sm-block"> Activities',
                    'desc' => 'Designing interactive, results-oriented experiences that strengthen communication, trust, and alignment within teams.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
                [
                    'img_src' => $img_path_home . 'Organizational Development.png',
                    'img_alt' => 'Organizational Development',
                    'img_class' => '',
                    'title' => 'Organizational Development',
                    'desc' => 'Helping organizations improve structures, systems, and culture through data-informed strategies and facilitated change.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
                [
                    'img_src' => $img_path_home . 'Micro-Credentials Certification.png',
                    'img_alt' => 'Micro-Credentials Certification',
                    'img_class' => '',
                    'title' => 'Micro-Credentials Certification',
                    'desc' => 'Offering industry-relevant certifications for individuals and teams seeking formal recognition of specialized skills.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
                [
                    'img_src' => $img_path_home . 'Culture and Leadership Formation.png',
                    'img_alt' => 'Culture and Leadership Formation',
                    'img_class' => '',
                    'title' => 'Culture and Leadership Formation',
                    'desc' => 'Developing values-based leadership and intentional workplace culture through immersive, reflective training experiences.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
                [
                    'img_src' => $img_path_home . 'Continuing Professional Development.png',
                    'img_alt' => 'Continuing Professional Development',
                    'img_class' => '',
                    'title' => 'Continuing Professional <br class="d-none d-sm-block"> Development',
                    'desc' => 'Providing accredited learning pathways that support lifelong growth and professional relevance.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
                [
                    'img_src' => $img_path_home . 'Youth Development.png',
                    'img_alt' => 'Youth Development',
                    'img_class' => '',
                    'title' => 'Youth Development',
                    'desc' => 'Empowerment-focused programs that equip young people with skills for leadership, resilience, and future readiness.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],

                [
                    'img_src' => $img_path_home . 'Personal Development Training.png',
                    'img_alt' => 'Personal Development Training',
                    'img_class' => '',
                    'title' => 'Personal Development <br class="d-none d-sm-block"> Training',
                    'desc' => 'Training sessions designed to build confidence, self-awareness, and essential life skills for personal and professional success.',
                    'link' => $home_url . '/',
                    'link_text' => 'Learn More',
                    'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] xl:w-[calc(25%-18px)]'
                ],
            ];

            foreach ($cards as $card) : ?>
                <?php get_template_part('template/cards', null, $card); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="how_we_spark !pt-0 bg-orange-50">
    <div class="wrapper">
        <div class="flex">
            <div class="header mx-auto max-w-[742px]">
                <h2 class="text-center">Here’s How We Spark Positive Change</h2>
                <p class="text-center">Lorem ipsum dolor sit amet consectetur. Ullamcorper integer mauris donec tellus aliquam. Vestibulum vitae praesent eu nulla fermentum nec quam massa.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-[24px]">
            <?php
            $how_we_spark_cards = [
                [
                    'title' => 'Tailored Solutions',
                    'img_src' => $img_path . 'Tailored Solutions.png',
                    'desc' => 'We work closely with you to understand your unique needs and challenges. Our programs are not one-size-fits-all. We customize content, activities, and delivery methods to resonate with your team and align with your company goals.',
                    'class' => '!m-0 !bg-none'
                ],
                [
                    'title' => 'Holistic Approach',
                    'img_src' => $img_path . 'Holistic Approach.png',
                    'desc' => 'We go beyond technical skills, focusing on individual well-being, communication, collaboration, and leadership development. Our programs empower employees to thrive personally and professionally, leading to higher engagement and productivity.',
                    'class' => '!m-0 !bg-none'
                ],
                [
                    'title' => 'Experiential Learning',
                    'img_src' => $img_path . 'Experiential Learning.png',
                    'desc' => 'We use interactive workshops, dynamic simulations, and engaging teambuilding activities to make learning fun, memorable, and impactful.',
                    'class' => '!m-0 !bg-none'
                ],
                [
                    'title' => 'Sustainable Results',
                    'img_src' => $img_path . 'Sustainable Results.png',
                    'desc' => "We don't just deliver a program and walk away. We ensure lasting impact through follow-up support, coaching, and resource sharing, helping your team sustain and build upon their newfound skills and mindset.",
                    'class' => '!m-0 !bg-none'
                ],
            ];

            foreach ($how_we_spark_cards as $card) :
                get_template_part('template/cards', null, $card);
            endforeach;
            ?>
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