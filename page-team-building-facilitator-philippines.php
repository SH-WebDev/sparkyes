<?php get_header();
//Template Name: Team Building Facilitator Philippines
$img_path = get_template_directory_uri() . "/assets/img/team_building_facilitator_philippines/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
    'banner_content' => 'my-[100px] max-w-[1096px]'
];
get_template_part('template/banner', null, $banner_data); ?>
<section class="why_hire_another_company">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Hire Another Company as Team Building Facilitators in the Philippines.jpg',
                        'alt' => 'Why Hire Another Company as Team Building Facilitators in the Philippines',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Why Hire Another Company as Team Building Facilitators in the Philippines</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Hire Another Company as Team Building Facilitators in the Philippines.jpg',
                        'alt' => 'Why Hire Another Company as Team Building Facilitators in the Philippines',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>Bringing in an external team building facilitator provides a fresh, objective perspective on your team's dynamics. They're adept at identifying underlying issues, addressing performance barriers, and designing targeted programs to bridge communication and collaboration gaps.</p>
                    <p>Since 2021, Spark PH has been at the forefront of producing experienced team building facilitators in the Philippines. We go beyond traditional activities, delivering structured, purpose-driven experiences designed to yield tangible results. With deep expertise in group dynamics, conflict resolution, and engagement strategies, we help cultivate teams that are more aligned, productive, and committed to achieving shared goals.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="why_companies bg-[#FFFAF5]">
    <div class="wrapper">
        <div class="flex">
            <div class="content text-center max-w-[1106px] mx-auto">
                <h2>Why Companies Need Team Building Programs</h2>
                <p>Team building is essential for improving collaboration, addressing team-specific challenges, and aligning efforts with business goals. Generic activities often fall short, while tailored programs offer targeted solutions to issues like poor communication, low trust, or emerging leadership gaps.</p>
                <p>In the Philippines, investing in team building facilitators gives your company access to professionally designed programs that go beyond surface-level activities. Spark PH team building facilitators deliver structured experiences that promote growth, uncover hidden strengths, and develop resilient, high-performing teams, contributing to long-term success and a stronger organizational culture.</p>
            </div>
        </div>
    </div>
</section>

<section class="why_hire_another_company bg-gradient-to-b from-white to-orange-50">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] mr-auto lg:pr-10">
                    <h2 class="max-[991px]:!mb-[20px]">Why Team Building is Important in the Workplace</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Team Building is Important in the Workplace.jpg',
                        'alt' => 'Why Team Building is Important in the Workplace',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>As one of the leading team building facilitators in the Philippines, Spark PH understands that meaningful team development requires more than just games or social events. Our programs are intentionally designed to deliver lasting impact in the following key areas:</p>
                </div>
            </div>
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Team Building is Important in the Workplace.jpg',
                        'alt' => 'Why Team Building is Important in the Workplace',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Blaze Ahead Program',
                        'img_src' => $img_path . 'Blaze Ahead Program.png',
                        'desc' => 'Clear, open communication is essential to a productive team. When members know how to share ideas, give feedback, and actively listen, collaboration improves and misunderstandings decrease. At Spark PH, every program integrates communication-building activities that foster empathy, clarity, and mutual respect—skills that directly support high-functioning teams.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none'
                    ],
                    [
                        'title' => 'Strengthening Trust and Collaboration',
                        'img_src' => $img_path . 'Strengthening Trust and Collaboration.png',
                        'desc' => 'Trust is the foundation of effective teamwork. Without it, collaboration becomes strained. Spark PH’s programs are designed to nurture trust through structured challenges, group exercises, and reflection. These experiences encourage teammates to rely on one another, recognize each other’s strengths, and work toward shared goals with confidence.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none'
                    ],
                    [
                        'title' => 'Boosting Employee Morale and Engagement',
                        'img_src' => $img_path . 'Boosting Employee Morale and Engagement.png',
                        'desc' => 'When employees feel valued and connected, they’re more motivated and committed to their roles. Our team building sessions are crafted to uplift morale through engaging, inclusive activities that leave participants energized and appreciated, strengthening their emotional investment in the workplace.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none'
                    ],
                    [
                        'title' => 'Improving Problem-Solving and Creativity',
                        'img_src' => $img_path . 'Improving Problem-Solving and Creativity.png',
                        'desc' => 'Innovative thinking thrives in environments that challenge routine. Spark PH integrates problem-solving tasks and creative challenges into each session, encouraging teams to strategize under pressure, adapt quickly, and explore diverse perspectives—skills that translate directly into workplace success.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none'
                    ],
                    [
                        'title' => 'Building a Strong Workplace Culture',
                        'img_src' => $img_path . 'Building a Strong Workplace Culture.png',
                        'desc' => 'A strong culture promotes alignment, accountability, and pride. As one of the leading team building facilitators in the Philippines, Spark PH helps organizations shape culture-driven programs that reinforce core values, build camaraderie, and create a collaborative, growth-oriented environment where people thrive.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] lg:w-[calc(33%-13px)] !bg-none'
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

<section class="our_signature_team bg-gradient-to-b from-[#fff8ee] to-[#FFF3E5]">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Our Signature Team Building Program.jpg',
                        'alt' => 'Our Signature Team Building Program',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Our Signature Team Building Program</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Our Signature Team Building Program.jpg',
                        'alt' => 'Our Signature Team Building Program',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>As a trusted team building facilitator in the Philippines, we design structured programs that strengthen collaboration, trust, and communication. At Spark PH, our sessions create meaningful experiences that help teams connect better, work smarter, and perform at their best.</p>
                    <div class="p-[30px] shadow-[0px_4px_15px_0px_rgba(0,0,0,0.05)] bg-white">
                        <div class="content">
                            <div class="svg mb-[20px] bg-[#FF43140D] w-[40px] h-[40px] flex items-center justify-center rounded-[2px]">
                                <?php get_template_part('template/image', null, [
                                    'src' => $img_path . 'Blaze Ahead Program.png',
                                    'alt' => 'Blaze Ahead Program',
                                    'class' => 'w-full object-contain w-[16px] h-[16px]'
                                ]); ?>
                            </div>
                            <h3 class="mb-[20px]">Building a Strong Workplace Culture</h3>
                            <p>The Blaze Ahead Program is Spark PH’s signature team-building journey under its Learning & Development arm. It challenges teams to go beyond daily tasks through engaging, collaborative activities that strengthen interpersonal connections and improve overall performance.</p>
                            <p>As a team building facilitator in the Philippines, Spark PH delivers experiences that help individuals better understand each other’s strengths, build trust, and step outside their comfort zones. The program cultivates an environment where creativity and teamwork thrive, making it a strong choice for organizations that aim to boost morale and maximize team potential.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="companies">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-6/12">
                <div class="content lg:max-w-[650px] mr-auto lg:pr-10">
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
            <div class="w-full lg:w-6/12 hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Companies We’ve Worked With.jpg',
                        'alt' => 'Companies We’ve Worked With',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
$args = [
    'bg_color' => 'white',
    'main_content_class' => 'bg-white content',
    'padding_top' => '!unset',
    'header' => 'Are You Ready to Spark Your Team’s Growth? - Connect With Our Consultants!',
    'content' => '<p class="text-center">Spark PH approaches team building as a purposeful, ongoing investment in your workforce and future performance. With expert facilitation, teams become more aligned, collaborative, and capable of delivering real results.</p><p class="text-center">Looking for team building facilitators in the Philippines who turn group dynamics into impact? Let’s create a program that brings your vision to life through empowered, high-performing teams.</p>',
    'content_width' => 'max-w-[969px]'
];
get_template_part('template/last_section', null, $args);
get_footer(); ?>