<?php get_header();
//Template Name: Contact Us
$img_path = get_template_directory_uri() . "/assets/img/contact_us/";
$banner_data = [
    'header' => get_field('header'),
    'content' => get_field('content'),
    'background_image' => get_field('background_image'),
];
get_template_part('template/banner', null, $banner_data);
?>
<section class="contact_us">
    <div class="wrapper">
        <div class="flex flex-wrap gap-y-[50px]">
            <div class="lg:w-7/12 lg:pe-10">
                <div class="form w-full py-[30px] px-[20px] md:p-[40px] max-w-full lg:max-w-[776px] border-t-[5px] border-[#ff4314] border-solid bg-[#FFFAF5]">
                    <h3 class="!mb-[30px]">Let’s Spark Growth Together</h3>
                    <?= do_shortcode('[contact-form-7 id="20a6980" title="Contact Us (Home page)"]') ?>
                </div>
            </div>
            <div class="lg:w-5/12">
                <div class="content">
                    <h2>Contact Us</h2>
                    <p class="mb-60">Let’s talk about what’s holding your team back—and what’s possible with the right learning experience. Send us a message, and we’ll co-create a program that aligns with your goals and delivers real results.</p>
                    <div class="contacts flex-col flex gap-y-[30px]">
                        <div class="flex-col flex gap-y-[10px]">
                            <?php echo file_get_contents($img_path . 'user.svg') ?>
                            <p>Prince M. Datu</p>
                        </div>
                        <div class="flex-col flex gap-y-[10px]">
                            <?php echo file_get_contents($img_path . 'email.svg') ?>
                            <a href="mailto:operations@sparkeyesph.com">operations@sparkeyesph.com</a>
                        </div>
                        <div class="flex-col flex gap-y-[10px]">
                            <?php echo file_get_contents($img_path . 'telephone.svg') ?>
                            <a href="tel:+0905 374 2094">0905 374 2094</a>
                        </div>
                        <div class="flex-col flex gap-y-[10px]">
                            <?php echo file_get_contents($img_path . 'location.svg') ?>
                            <a href="https://www.google.com/maps/place/Acceler8+by+UnionSPACE+-+Rockwell/@14.5640132,121.0374178,1059m/data=!3m2!1e3!4b1!4m6!3m5!1s0x3397c98c59c8936b:0xd8d8b7d754dd071e!8m2!3d14.5640132!4d121.0374178!16s%2Fg%2F11fj0tlqpr?entry=ttu&g_ep=EgoyMDI1MDcyMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer">5F, Phinma Plaza, 39 Plaza Drive, Rockwell Center, Makati City</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    section.contact_us form {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }
</style>
<?php get_footer(); ?>