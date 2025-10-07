<?php get_header();
//Template Name: Personal Development Training Programs Philippines
$img_path = get_template_directory_uri() . "/assets/img/personal_development_training_philippines/";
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

<section id="what_are_personal_development_training">
    <div class="wrapper">
        <div class="content text-center mx-auto max-w-[1106px]">
            <h2>What is Personal Development Training</h2>
            <p>Personal development training provides structured, purpose-driven learning experiences that strengthen self-awareness, interpersonal skills, and professional capability. Common focus areas include communication, active listening, self-leadership, time and energy management, emotional intelligence, and goal setting.</p>
            <p>Rather than centering on technical skills alone, these programs emphasize well-rounded growth, helping individuals recognize their strengths, address limiting beliefs, and improve workplace relationships.</p>
            <p>In the Philippines, personal development training is gaining traction among young professionals, aspiring leaders, and organizations that prioritize long-term, people-centered development.</p>
        </div>
    </div>
</section>

<section class="bg-gradient-to-b from-white to-orange-50" id="why_corporate_training_programs_are_important_in_the_workplace">
    <div class="wrapper">
        <div class="flex justify-between items-center flex-wrap">
            <div class="w-full lg:w-[calc(50%-12px)] hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Personal Development Training Programs are Important to Individuals.jpg',
                        'alt' => 'Why Personal Development Training Programs are Important to Individuals',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="w-full lg:w-[calc(50%-12px)]">
                <div class="content lg:max-w-[650px] ml-auto lg:pl-10">
                    <h2 class="max-[991px]:!mb-[20px]">Why Personal Development Training Programs are Important to Individuals</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'Why Personal Development Training Programs are Important to Individuals.jpg',
                        'alt' => 'Why Personal Development Training Programs are Important to Individuals',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>Personal development isn’t about perfection—it’s about continuous, intentional growth. Through personal development training in the Philippines, individuals gain clarity, confidence, and practical tools better to navigate the challenges of both work and life. Here’s how these programs create lasting personal impact:</p>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Increased Self-Awareness',
                        'img_src' => $img_path . 'Increased Self-Awareness.png',
                        'desc' => 'Self-awareness is the starting point of all personal growth. Through structured personal development training in the Philippines, participants are guided to reflect on their emotions, triggers, and behavioral patterns. This deeper understanding helps them respond more thoughtfully to stress, interact more effectively with others, and make decisions that align with their values. The result: more balanced, grounded, and effective individuals, both personally and professionally.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Improved Confidence and Mindset',
                        'img_src' => $img_path . 'Improved Confidence and Mindset.png',
                        'desc' => 'Confidence isn’t limited to how you present—it’s rooted in self-worth and the ability to trust your voice. In the Philippines, personal development training helps individuals speak with clarity, own their ideas, and respond to feedback with purpose. These programs also strengthen a growth mindset, encouraging participants to face challenges, learn from failure, and stay focused amid uncertainty. Over time, this builds emotional resilience and adaptability—key traits in today’s evolving work environment.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Stronger Relationships',
                        'img_src' => $img_path . 'Stronger Relationships.png',
                        'desc' => 'Professional success relies heavily on the ability to connect, collaborate, and communicate effectively. Personal development training in the Philippines focuses on strengthening interpersonal skills by helping individuals communicate with empathy, manage conflict productively, and build positive team dynamics. These skills lead to stronger collaboration, deeper trust, and a more inclusive workplace culture.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Clarity of Purpose',
                        'img_src' => $img_path . 'Clarity of Purpose.png',
                        'desc' => '<p>A well-defined sense of purpose is a powerful driver of focus, motivation, and long-term performance. Through personal development training in the Philippines, professionals gain clarity on their values, align their goals with what matters most, and take ownership of their growth. Whether navigating transitions or seeking renewed drive, they leave equipped with direction and intent.</p><p>At Spark PH, we tailor personal development programs to fit each organization’s context and every individual’s growth journey. Using behavioral insights and real-world challenges, our workshops and coaching sessions support professionals at all levels—fostering self-leadership, effective communication, and practical, lasting progress.</p><p>Personal development training in the Philippines equips individuals with the internal tools to grow purposefully and perform effectively, and our team is committed to supporting that growth at every stage.</p>',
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
                    <h2 class="max-[991px]:!mb-[20px]">How Personal Development Training Programs Can Benefit You in the Workplace</h2>
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'How Personal Development Training Programs Can Benefit You in the Workplace.jpg',
                        'alt' => 'How Personal Development Training Programs Can Benefit You in the Workplace',
                        'class' => 'w-full object-cover block lg:hidden'
                    ]); ?>
                    <p>When individuals grow, organizations thrive.</p>
                    <p>At Spark PH, our approach to personal development training in the Philippines is built around the idea that professional success starts from within. We design our programs to help professionals cultivate the mindsets and habits that drive meaningful change in their work and teams. Here’s how our training creates real impact in the workplace:</p>
                    <p>Key benefits include:</p>
                </div>
            </div>
            <div class="w-full lg:w-[calc(50%-12px)] hidden lg:block">
                <div class="image">
                    <?php get_template_part('template/image', null, [
                        'src' => $img_path . 'How Personal Development Training Programs Can Benefit You in the Workplace.jpg',
                        'alt' => 'How Personal Development Training Programs Can Benefit You in the Workplace',
                        'class' => 'w-full object-cover'
                    ]); ?>
                </div>
            </div>
            <div class="flex flex-wrap justify-center gap-[24px] mt-[30px] md:mt-[40px] lg:mt-[50px] xl:mt-[60px]">
                <?php
                $how_we_spark_cards = [
                    [
                        'title' => 'Stronger Communication and Collaboration',
                        'img_src' => $img_path . 'Stronger Communication and Collaboration.png',
                        'desc' => 'Effective communication is the backbone of high-performing teams. We guide individuals in expressing their thoughts clearly, listening actively, and engaging in conversations that foster understanding and mutual respect. Through guided exercises, real-world scenarios, and structured feedback, they build the confidence to communicate assertively, adapt to diverse working styles, and contribute to healthier, more collaborative team dynamics.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Effective Time and Energy Management',
                        'img_src' => $img_path . 'Effective Time and Energy Management.png',
                        'desc' => 'Effective time management goes beyond productivity—it’s about working with clarity, prioritizing what matters, and maintaining long-term balance. Our personal development training in the Philippines equips professionals with practical strategies to plan, set priorities, and protect their energy. Participants learn to identify what truly matters, reduce distractions, and develop habits that support both productivity and well-being. We also explore the importance of setting boundaries and pacing oneself to avoid burnout, especially in roles with high demands or emotional labor.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Greater Resilience and Emotional Intelligence',
                        'img_src' => $img_path . 'Greater Resilience and Emotional Intelligence.png',
                        'desc' => 'Adaptability and composure under pressure are now non-negotiable skills in the modern workplace. Spark PH’s programs emphasize emotional intelligence as a core leadership and performance skill. You are guided to recognize their emotional triggers, regulate their responses, and navigate uncertainty with a clear, focused mindset. By encouraging greater resilience, our training empowers individuals to bounce back from setbacks, manage stress more effectively, and remain centered in challenging situations.',
                        'class' => '!m-0 w-full md:w-[calc(50%-12px)] !bg-none',
                        'link' => $home_url . '/',
                        'link_text' => 'Learn More',
                    ],
                    [
                        'title' => 'Leadership Preparedness',
                        'img_src' => $img_path . 'Leadership Preparedness.png',
                        'desc' => 'Strong leadership begins with self-leadership. In the Philippines, our personal development training programs build the foundation for future leaders by nurturing accountability, integrity, and initiative. You develop a deeper understanding of their personal values, communication style, and influence on others. As they become more confident in their capabilities, they are better equipped to mentor others, lead by example, and inspire trust within their teams. Whether you\'re preparing emerging leaders or strengthening the bench of existing ones, Spark PH helps build leaders who lead with both clarity and character.',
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
                    <p>Since 2021, Spark PH has gained the trust of respected businesses, academic institutions, and organizations across various sectors through our personal development training in the Philippines. </p>
                    <p>Backed by 77 years of combined experience, these partnerships reflect our strong commitment to delivering programs that create meaningful and lasting impact on individuals and workplace culture.</p>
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
    'header' => 'Ignite your Spark Within—Reach Out to Our Consultants!',
    'content' => '<p class="text-center">Your growth journey can begin now, but meaningful progress takes time. Real change requires patience, self-awareness, and consistent effort to develop habits that lead to lasting improvement.</p><p class="text-center">Spark PH is here to create the space you need to rediscover your confidence, purpose, and potential, through our personal development training in the Philippines. Connect with our consultants today, and together, let’s spark the ultimate transformation you’ve been hoping for.</p>',
    'content_width' => 'max-w-[969px]'
];
get_template_part('template/last_section', null, $args);
get_footer(); ?>