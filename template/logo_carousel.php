<section class="we_work_width">
    <div class="wrapper">
        <div class="flex flex-col">
            <div class="w-full">
                <div class="header flex-center-center flex-col mx-auto mb-60 max-w-[650px]">
                    <h2 class="text-center">We’ve Worked With</h2>
                    <p class="text-center">SPARK partners with organizations across industries—from corporations and startups to schools and non-profits—to deliver meaningful, results-driven learning experiences. Our growing network of clients reflects our commitment to tailored solutions, long-term collaboration, and sustainable impact.</p>
                </div>
            </div>
            <div class="w-full mb-60">
                <div id="logos_first_row" class="owl-carousel owl-theme">
                    <?php
                    if (function_exists('get_template_directory') && function_exists('get_template_directory_uri')) {
                        $logos_dir = get_template_directory() . '/assets/img/homepage/logos_first_row/';
                        $logos_uri = get_template_directory_uri() . '/assets/img/homepage/logos_first_row/';
                        // Fallback for GLOB_BRACE if not defined
                        if (defined('GLOB_BRACE')) {
                            $logo_files = glob($logos_dir . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
                        } else {
                            $logo_files = array_merge(
                                glob($logos_dir . '*.jpg'),
                                glob($logos_dir . '*.jpeg'),
                                glob($logos_dir . '*.png'),
                                glob($logos_dir . '*.gif'),
                                glob($logos_dir . '*.svg'),
                                glob($logos_dir . '*.webp')
                            );
                        }

                        if ($logo_files) {
                            foreach ($logo_files as $logo_path) {
                                $logo_url = $logos_uri . basename($logo_path);
                                if (function_exists('esc_url')) {
                                    $alt_text = pathinfo($logo_path, PATHINFO_FILENAME);
                                    // Get image dimensions
                                    $img_size = @getimagesize($logo_path);
                                    $img_width = $img_size ? $img_size[0] : '';
                                    $img_height = $img_size ? $img_size[1] : '';
                                    $width_attr = $img_width ? 'width="' . intval($img_width) . '"' : '';
                                    $height_attr = $img_height ? 'height="' . intval($img_height) . '"' : '';
                                    echo '<div class="logo_item" style="width:' . intval($img_width + 60) . 'px;">';
                                    get_template_part('template/image', null, [
                                        'src' => $logo_url,
                                        'alt' => $alt_text,
                                        'class' => 'h-[80px] object-contain object-center',
                                    ]);
                                    echo '</div>';
                                } else {
                                    echo '<div class="logo_item">';
                                    get_template_part('template/image', null, [
                                        'src' => $logo_url,
                                        'alt' => $alt_text,
                                        'class' => 'h-[80px] object-contain object-center',
                                    ]);
                                    echo '</div>';
                                }
                            }
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="w-full">
                <div id="logos_second_row" class="owl-carousel owl-theme">
                    <?php
                    if (function_exists('get_template_directory') && function_exists('get_template_directory_uri')) {
                        $logos_dir = get_template_directory() . '/assets/img/homepage/logos_second_row/';
                        $logos_uri = get_template_directory_uri() . '/assets/img/homepage/logos_second_row/';
                        // Fallback for GLOB_BRACE if not defined
                        if (defined('GLOB_BRACE')) {
                            $logo_files = glob($logos_dir . '*.{jpg,jpeg,png,gif,svg,webp}', GLOB_BRACE);
                        } else {
                            $logo_files = array_merge(
                                glob($logos_dir . '*.jpg'),
                                glob($logos_dir . '*.jpeg'),
                                glob($logos_dir . '*.png'),
                                glob($logos_dir . '*.gif'),
                                glob($logos_dir . '*.svg'),
                                glob($logos_dir . '*.webp')
                            );
                        }

                        if ($logo_files) {
                            foreach ($logo_files as $logo_path) {
                                $logo_url = $logos_uri . basename($logo_path);
                                if (function_exists('esc_url')) {
                                    $alt_text = pathinfo($logo_path, PATHINFO_FILENAME);
                                    // Get image dimensions
                                    $img_size = @getimagesize($logo_path);
                                    $img_width = $img_size ? $img_size[0] : '';
                                    $img_height = $img_size ? $img_size[1] : '';
                                    $width_attr = $img_width ? 'width="' . intval($img_width) . '"' : '';
                                    $height_attr = $img_height ? 'height="' . intval($img_height) . '"' : '';
                                    echo '<div class="logo_item" style="width:' . intval($img_width + 60) . 'px;">';
                                    get_template_part('template/image', null, [
                                        'src' => $logo_url,
                                        'alt' => $alt_text,
                                        'class' => 'h-[80px] object-contain object-center',
                                    ]);
                                    echo '</div>';
                                } else {
                                    echo '<div class="logo_item">';
                                    get_template_part('template/image', null, [
                                        'src' => $logo_url,
                                        'alt' => $alt_text,
                                        'class' => 'h-[80px] object-contain object-center',
                                    ]);
                                    echo '</div>';
                                }
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
</section>