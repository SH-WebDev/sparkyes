<?php get_header();
//Template Name: Corporate Training Programs Philippines
$img_path = get_template_directory_uri() . "/assets/img/corporate_training_programs_philippines/";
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
<section id="what_are_corporate_training">
    <div class="wrapper">
        <div class="content text-center mx-auto max-w-[1106px]">
            <h2>What are Corporate Training Programs</h2>
            <p>Corporate training programs are structured learning initiatives that enhance employee skills, mindsets, and overall effectiveness within an organization. At Spark PH, we specialize in corporate training programs in the Philippines that go beyond conventional learning—we focus on practical, values-driven development tailored to your company’s unique context.</p>
            <p>Our programs are led by certified coaches and JCI Manila members with diverse experience in enterprise, startups, academe, and development work. We design tailored learning experiences that build technical skills and holistic growth, reinforced by interactive sessions, real-world practice, and ongoing coaching for lasting impact.</p>
        </div>
    </div>
</section>
<section class="bg-gradient-to-b from-white to-orange-50" id="why_corporate_training_programs_are_important_in_the_workplace">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-[calc(50%-12px)] hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Corporate Training Programs are Important in the Workplace.jpg',
                        'alt' => 'Why Corporate Training Programs are Important in the Workplace',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-[calc(50%-12px)]">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Why Corporate Training Programs are Important in the Workplace</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Corporate Training Programs are Important in the Workplace.jpg',
                        'alt' => 'Why Corporate Training Programs are Important in the Workplace',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>Lorem ipsum dolor sit amet consectetur. Cursus est euismod consectetur enim aliquam ornare consequat fermentum. Amet malesuada ullamcorper tellus nulla. Augue morbi sagittis non in id facilisis in vitae tortor. Ut sit viverra sed pulvinar semper lobortis cras ultrices vitae.</p>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Stronger Leadership at Every Level',
                        'img_src' => $img_path . 'Stronger Leadership at Every Level.png',
                        'desc' => 'Leadership isn’t instinct—it’s developed. Training builds essential skills like strategic thinking, emotional intelligence, and sound decision-making to help leaders guide their teams with confidence.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'A More Aligned Organizational Culture',
                        'img_src' => $img_path . 'A More Aligned Organizational Culture.png',
                        'desc' => 'Culture influences how people work and interact. Training reinforces company values and creates consistency in communication, behavior, and execution across teams.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Higher Productivity and Employee Retention',
                        'img_src' => $img_path . 'Higher Productivity and Employee Retention.png',
                        'desc' => 'When people have the right tools and knowledge, they work smarter and stay longer. Well-designed training boosts performance, engagement, and morale by demonstrating that growth is a shared priority.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Greater Agility in a Shifting Landscape',
                        'img_src' => $img_path . 'Greater Agility in a Shifting Landscape.png',
                        'desc' => 'As industries evolve, so should your teams. Ongoing learning ensures your workforce can quickly adapt to new technologies, systems, and market demands.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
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

<section class="bg-gradient-to-b from-[#fff8ee] to-[#FFF3E5]" id="our_signature_team_building_program">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-[calc(50%-12px)]">
                <div class="content lg:max-w-[650px] mr-auto lg:pr-10">
                    <h2 class="max-[991px]:!mb-[20px]">Our Signature Corporate Training Programs in the Philippines</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Our Signature Corporate Training Programs in the Philippines.jpg',
                        'alt' => 'Our Signature Corporate Training Programs in the Philippines',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>At Spark PH, our corporate training programs tackle real workplace challenges and strengthen leadership, culture, and team performance. We help organizations across the Philippines build future-ready, high-impact teams.</p>
                </div>
            </div>
            <div class="w-full lg:w-[calc(50%-12px)] hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Our Signature Corporate Training Programs in the Philippines.jpg',
                        'alt' => 'Our Signature Corporate Training Programs in the Philippines',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Spark the Future: Leadership and Development Program',
                        'img_src' => $img_path . 'Stronger Leadership at Every Level.png',
                        'desc' => 'Spark the Future: Leadership and Development Program is one of Spark’s flagship corporate training programs in the Philippines, designed for organizations that believe true leadership starts with empathy, accountability, and purpose. This program equips individuals with the tools to inspire teams, build trust, and lead with clarity in today’s fast-changing work environment.<br/><br/>Through engaging workshops, coaching sessions, and practical leadership strategies, Spark PH helps you develop leaders who not only adapt to change but drive it.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Spark the Flame: Culture Building Program',
                        'img_src' => $img_path . 'A More Aligned Organizational Culture.png',
                        'desc' => 'This reflects Spark’s dedication to purposeful team development and corporate training programs in the Philippines. It’s designed to help organizations build a culture that is inclusive, values-driven, and positioned for sustainable growth. By aligning teams around shared values, enhancing collaboration, and reinforcing behaviors that promote innovation and long-term success, the program lays a strong foundation for lasting impact.<br/><br/>Through interactive seminars and tailored team activities, Spark PH empowers leaders and teams to align with a shared purpose, ensuring your organization doesn’t just adapt to change but leads with it.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Spark the Change: People Empowerment Program',
                        'img_src' => $img_path . 'Higher Productivity and Employee Retention.png',
                        'desc' => 'Looking to foster meaningful, people-centered growth within your organization? This empowerment program offers targeted workshops that build personal leadership, strengthen communication, and enhance adaptability—ideal for both individual contributors and emerging people managers.<br/><br/>Participants explore key topics such as self-management, growth mindset, workplace agility, and ownership through responsibility. Designed for companies that value sustainable development, this program helps cultivate motivated, resilient teams ready to take initiative and lead from where they are.',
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


<section id="companies">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-[calc(50%-12px)] hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Companies We’ve Worked With.jpg',
                        'alt' => 'Companies We’ve Worked With',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-[calc(50%-12px)]">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Companies We’ve Worked With</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Companies We’ve Worked With.jpg',
                        'alt' => 'Companies We’ve Worked With',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>With years of experience as a team building facilitator in the Philippines, Spark PH has built lasting partnerships with respected brands, institutions, and organizations across various industries. These collaborations reflect the quality, relevance, and measurable impact of our programs in developing stronger and more high-performing teams.</p>
                    <ul class="columns-1 sm:columns-2 gap-x-[40px]">
                        <?php
                        $companies = [
                            'Zoup Corporation',
                            'Eleksis Marketing (exclusive distributor of Bose in the Philippines)',
                            'JET Enterprises',
                            'De La Salle Philippines',
                            'La Salle Green Hills',
                            'Department of Education',
                            'Workscale Resources',
                            'BuildHub PH',
                            'Sunlight Air',
                            'SM Savemore',
                            'Golfx Sports Hub',
                            'Vans',
                            'Cogent',
                            'AY Foundation',
                            'Thaison Builder & Developer Inc.',
                            'Foton',
                            'Bragais',
                            'Autokid Truck Solutions',
                            'PTAA',
                            'Kraut',
                            'Enviro Scope Synergy Inc.',
                            'Pacific Union',
                            'F.R. Sevilla Industrial and Development Corporation',
                            'Vteco Computer Solutions',
                            'Exypnox',
                            'RCD Land Inc.',
                            '1 Life',
                            'Tangere',
                        ];

                        foreach ($companies as $company) {
                            echo "<li>{$company}</li>";
                        }
                        ?>
                    </ul>

                </div>
            </div>
        </div>
    </div>
</section>
<?php
$args = [
    'main_content_class' => 'bg-white content',
    'header' => 'Be the Spark of Change Your Company Needs—Get in Touch With Our Consultants!',
    'content' => '<p class="text-center">Ready to elevate your leaders, strengthen your culture, and empower your teams? Collaborate with Spark PH and experience corporate training programs in the Philippines designed to spark authentic, visible change.</p><p class="text-center">Connect with our consultants today and let’s start building a journey towards your organization’s ultimate growth!</p>',
    'content_width' => 'max-w-[969px]'
];
get_template_part('template/last_section', null, $args);
get_footer(); ?>