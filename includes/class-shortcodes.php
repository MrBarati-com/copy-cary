<?php
if (!defined('ABSPATH')) {
    exit;
}

class CopyKariShortcodes {

    public $db;

    public function __construct() {
        $this->db = new CopyKariDatabase();
        
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_shortcode('copy_kari_display', array($this, 'display_copy_shortcode'));
        add_shortcode('copy_kari', array($this, 'display_copy_shortcode'));
        add_shortcode('my-boxes', array($this, 'display_box_shortcode'));
    }

    /**
     * بارگذاری اسکریپت‌های بخش کاربری
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style('copy-kari-public-style', COPY_KARI_URL . 'assets/copy-kari-public.css', array(), COPY_KARI_VERSION);
        wp_enqueue_script('copy-kari-public-script', COPY_KARI_URL . 'assets/copy-kari-public.js', array(), COPY_KARI_VERSION, true);

        wp_localize_script('copy-kari-public-script', 'copyKariFrontend', array(
            'file_type' => get_option('copy_kari_download_file_type', 'txt'),
            'button_text' => get_option('copy_kari_button_text', 'کپی'),
            'i18n' => array(
                'code_copied' => __('کد کپی شد!', 'copy-kari'),
                'copied' => __('کپی شد!', 'copy-kari'),
                'downloaded' => __('فایل دانلود شد!', 'copy-kari'),
                'show_more' => __('کد کامل نمایش داده شد', 'copy-kari'),
            )
        ));

        if (get_option('copy_kari_font_family') === 'Vazirmatn, sans-serif') {
            wp_enqueue_style('vazirmatn-font', 'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.0.3/Vazirmatn-font-face.css', array(), COPY_KARI_VERSION);
        }

        if (get_option('copy_kari_enable_syntax', 'off') === 'on') {
            wp_enqueue_style('highlight-css', 'https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.10.0/styles/monokai.min.css');
            wp_enqueue_script('highlight-js', 'https://cdnjs.cloudflare.com/ajax/libs/highlight.js/11.10.0/highlight.min.js', array(), null, true);
            wp_add_inline_script('highlight-js', 'document.addEventListener("DOMContentLoaded", function() { hljs.highlightAll(); });');
        }
    }

    /**
     * نمایش شورت‌کد کپی کاری - با اصلاح کامل دکمه نمایش بیشتر
     */
    public function display_copy_shortcode($atts) {
        $atts = shortcode_atts(array('id' => ''), $atts, 'copy_kari_display');
        
        if (empty($atts['id'])) {
            return '';
        }

        $shortcode_id = 'ck_' . $atts['id'];
        $row = $this->db->get_by_shortcode_id($shortcode_id);
        
        if (!$row || !isset($row['data'])) {
            return '';
        }

        $data = $row['data'];
        $content = isset($data['content']) ? $data['content'] : '';
        $no_copy_download = isset($data['no_copy_download']) ? $data['no_copy_download'] : false;
        $direction = isset($data['direction']) ? $data['direction'] : 'ltr';

        if (empty($content)) {
            return '';
        }

        $display_content = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');

        $lines = substr_count($content, "\n") + 1;
        $show_more = $lines > 9;
        $truncated_content = $show_more ? implode("\n", array_slice(explode("\n", $content), 0, 9)) : $content;
        $truncated_display_content = htmlspecialchars($truncated_content, ENT_QUOTES, 'UTF-8');

        $is_syntax_enabled = get_option('copy_kari_enable_syntax', 'off') === 'on';

        if ($is_syntax_enabled) {
            $full_html = '<pre><code class="copy-kari-full-content">' . $display_content . '</code></pre>';
            $truncated_html = '<pre><code class="copy-kari-truncated-content">' . $truncated_display_content . '</code></pre>';
        } else {
            $full_html = '<pre class="copy-kari-content copy-kari-full-content">' . $display_content . '</pre>';
            $truncated_html = '<pre class="copy-kari-content copy-kari-truncated-content">' . $truncated_display_content . '</pre>';
        }

        $button_position = get_option('copy_kari_button_position', 'both');
        $alignment = get_option('copy_kari_button_alignment', 'right');
        $button_border_radius = get_option('copy_kari_button_border_radius', 3);
        $shortcode_border_radius = get_option('copy_kari_shortcode_border_radius', 5);
        $max_width = get_option('copy_kari_shortcode_max_width', 100);
        $max_width_mobile = get_option('copy_kari_shortcode_max_width_mobile', 100);

        $container_direction = $direction === 'rtl' ? 'rtl' : 'ltr';
        $container_text_align = $direction === 'rtl' ? 'right' : 'left';

        // تنظیم padding بر اساس موقعیت دکمه‌ها
        $pre_padding = '';
        if (!$no_copy_download) {
            $pre_padding = match($button_position) {
                'top' => 'padding-top: 45px;',
                'bottom' => 'padding-bottom: 45px;',
                'both' => 'padding: 45px 0;',
                default => ''
            };
        }

        ob_start();
        ?>
        <style>
            .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> {
                position: relative;
            }
            
            /* اصلاح: حذف padding اضافی از content-wrapper */
            .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-content-wrapper {
                position: relative;
                padding-bottom: 0 !important;
            }
            
            /* اصلاح: دکمه نمایش بیشتر دقیقاً در پایین - هم‌تراز با دکمه‌های کپی/دانلود */
            .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-more-button-wrapper {
                position: absolute;
                bottom: 10px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 3;
            }
            
            .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-more-btn {
                background-color: <?php echo esc_attr(get_option('copy_kari_more_button_color', '#0073aa')); ?>;
                color: <?php echo esc_attr(get_option('copy_kari_more_button_text_color', '#ffffff')); ?>;
                border-radius: <?php echo esc_attr($button_border_radius); ?>px;
                font-size: <?php echo esc_attr(get_option('copy_kari_more_button_font_size', 14)); ?>px;
                padding: 8px 16px;
                border: none;
                cursor: pointer;
                transition: all 0.3s ease;
                white-space: nowrap;
            }
            
            .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-more-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }
            
            <?php if (get_option('copy_kari_hide_dl_mobile', 'on') === 'on') : ?>
            @media (max-width: 768px) {
                .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-download-btn { 
                    display: none !important; 
                }
            }
            <?php endif; ?>
            
            @media (max-width: 768px) {
                .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-copy-btn,
                .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-download-btn { 
                    font-size: <?php echo esc_attr(get_option('copy_kari_button_font_size_mobile', 12)); ?>px !important; 
                }
                
                .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-content-wrapper { 
                    font-size: <?php echo esc_attr(get_option('copy_kari_content_font_size_mobile', 12)); ?>px !important; 
                }
                
                .copy-kari-container-<?php echo esc_attr($shortcode_id); ?> .copy-kari-more-btn { 
                    font-size: <?php echo esc_attr(get_option('copy_kari_more_button_font_size_mobile', 12)); ?>px !important; 
                }
            }
        </style>
        
        <div class="copy-kari-container copy-kari-container-<?php echo esc_attr($shortcode_id); ?>" 
             style="--ck-bg-color: <?php echo esc_attr(get_option('copy_kari_content_bg_color', '#333332')); ?>; 
                    --ck-text-color: <?php echo esc_attr(get_option('copy_kari_content_text_color', '#ffffff')); ?>; 
                    --ck-border-radius: <?php echo esc_attr($shortcode_border_radius); ?>px; 
                    --ck-max-width: <?php echo esc_attr($max_width); ?>%; 
                    --ck-max-width-mobile: <?php echo esc_attr($max_width_mobile); ?>%; 
                    direction: <?php echo esc_attr($container_direction); ?>; 
                    text-align: <?php echo esc_attr($container_text_align); ?>; 
                    font-family: <?php echo esc_attr(get_option('copy_kari_font_family', 'inherit')); ?>;">
            
            <?php if (!$no_copy_download) : ?>
                <?php
                $button_group_style = $alignment === 'left' ? 'left: 10px;' : 'right: 10px;';
                $button_style = sprintf(
                    'background-color: %s; color: %s; border-radius: %dpx; font-size: %dpx;',
                    esc_attr(get_option('copy_kari_button_color', '#0073aa')),
                    esc_attr(get_option('copy_kari_button_text_color', '#ffffff')),
                    esc_attr($button_border_radius),
                    esc_attr(get_option('copy_kari_button_font_size', 14))
                );
                $download_button_style = sprintf(
                    'background-color: %s; color: %s; border-radius: %dpx; font-size: %dpx;',
                    esc_attr(get_option('copy_kari_download_color', '#28a745')),
                    esc_attr(get_option('copy_kari_download_text_color', '#ffffff')),
                    esc_attr($button_border_radius),
                    esc_attr(get_option('copy_kari_button_font_size', 14))
                );
                ?>
                <?php if ($button_position === 'top' || $button_position === 'both') : ?>
                <div class="copy-kari-button-group" style="<?php echo esc_attr($button_group_style); ?> top: 10px;">
                    <button class="copy-kari-copy-btn" style="<?php echo esc_attr($button_style); ?>" 
                            data-content="<?php echo esc_attr($content); ?>" 
                            aria-label="<?php echo esc_attr__('کپی کردن کد', 'copy-kari'); ?>">
                        <?php echo esc_html(get_option('copy_kari_button_text', 'کپی')); ?>
                    </button>
                    <button class="copy-kari-download-btn" style="<?php echo esc_attr($download_button_style); ?>" 
                            data-content="<?php echo esc_attr($content); ?>" 
                            data-filetype="<?php echo esc_attr(get_option('copy_kari_download_file_type', 'txt')); ?>" 
                            aria-label="<?php echo esc_attr__('دانلود کد', 'copy-kari'); ?>">
                        <?php echo esc_html(get_option('copy_kari_download_button_text', 'دانلود')); ?>
                    </button>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="copy-kari-content-wrapper" style="<?php echo esc_attr($pre_padding); ?>" 
                 aria-label="<?php echo esc_attr__('محتوای کد', 'copy-kari'); ?>">
                <?php if ($show_more) : ?>
                    <?php echo $truncated_html; ?>
                    <div class="copy-kari-full-content-data" style="display: none;">
                        <?php echo $full_html; ?>
                    </div>
                <?php else : ?>
                    <?php echo $full_html; ?>
                <?php endif; ?>
            </div>
            
            <?php if (!$no_copy_download && ($button_position === 'bottom' || $button_position === 'both')) : ?>
                <div class="copy-kari-button-group" style="<?php echo esc_attr($button_group_style); ?> bottom: 10px;">
                    <button class="copy-kari-copy-btn" style="<?php echo esc_attr($button_style); ?>" 
                            data-content="<?php echo esc_attr($content); ?>" 
                            aria-label="<?php echo esc_attr__('کپی کردن کد', 'copy-kari'); ?>">
                        <?php echo esc_html(get_option('copy_kari_button_text', 'کپی')); ?>
                    </button>
                    <button class="copy-kari-download-btn" style="<?php echo esc_attr($download_button_style); ?>" 
                            data-content="<?php echo esc_attr($content); ?>" 
                            data-filetype="<?php echo esc_attr(get_option('copy_kari_download_file_type', 'txt')); ?>" 
                            aria-label="<?php echo esc_attr__('دانلود کد', 'copy-kari'); ?>">
                        <?php echo esc_html(get_option('copy_kari_download_button_text', 'دانلود')); ?>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if ($show_more) : ?>
                <div class="copy-kari-more-button-wrapper">
                    <button class="copy-kari-more-btn" 
                            aria-label="<?php echo esc_attr__('نمایش کد کامل', 'copy-kari'); ?>">
                        <?php echo esc_html(get_option('copy_kari_more_button_text', 'نمایش بیشتر')); ?>
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * نمایش شورت‌کد باکس - خواندن از DB
     */
    public function display_box_shortcode($atts) {
        $atts = shortcode_atts(array('id' => ''), $atts, 'my-boxes');
        
        if (empty($atts['id'])) {
            return '';
        }

        $shortcode_id = 'mb_' . $atts['id'];
        $row = $this->db->get_by_shortcode_id($shortcode_id);
        
        if (!$row || !isset($row['data'])) {
            return '';
        }

        $data = $row['data'];
        $is_mobile = wp_is_mobile();

        return $this->generate_box_html($data, $is_mobile);
    }

    /**
     * Generate HTML برای باکس (استفاده در نمایش و پیش‌نمایش)
     */
    public function generate_box_html($data, $is_mobile = false) {
        $title_font_size_desktop = isset($data['title_font_size_desktop']) ? intval($data['title_font_size_desktop']) : 24;
        $title_font_size_mobile = isset($data['title_font_size_mobile']) ? intval($data['title_font_size_mobile']) : 20;
        $content_font_size_desktop = isset($data['content_font_size_desktop']) ? intval($data['content_font_size_desktop']) : 16;
        $content_font_size_mobile = isset($data['content_font_size_mobile']) ? intval($data['content_font_size_mobile']) : 14;
        $button_font_size_desktop = isset($data['button_font_size_desktop']) ? intval($data['button_font_size_desktop']) : 15;
        $button_font_size_mobile = isset($data['button_font_size_mobile']) ? intval($data['button_font_size_mobile']) : 13;

        $title_font_weight = (isset($data['title_bold']) && $data['title_bold']) ? 'bold' : 'normal';
        $content_font_weight = (isset($data['content_bold']) && $data['content_bold']) ? 'bold' : 'normal';

        $container_styles = array();

        $bg_color = isset($data['bg_color']) ? $data['bg_color'] : '#ffffff';
        $bg_color2 = isset($data['bg_color2']) ? $data['bg_color2'] : '';

        if (!empty($bg_color2)) {
            $gradient_direction = isset($data['gradient_direction']) ? sanitize_text_field($data['gradient_direction']) : 'to right';
            $container_styles[] = "background: linear-gradient({$gradient_direction}, {$bg_color}, {$bg_color2})";
        } else {
            $container_styles[] = "background-color: {$bg_color}";
        }

        $container_styles[] = "padding: " . intval($data['padding_top'] ?? 20) . "px " . intval($data['padding_right'] ?? 20) . "px " . intval($data['padding_bottom'] ?? 20) . "px " . intval($data['padding_left'] ?? 20) . "px";
        $container_styles[] = "margin: " . intval($data['margin_top'] ?? 10) . "px " . intval($data['margin_right'] ?? 10) . "px " . intval($data['margin_bottom'] ?? 10) . "px " . intval($data['margin_left'] ?? 10) . "px";
        $container_styles[] = "border-radius: " . intval($data['border_radius'] ?? 8) . "px";
        $container_styles[] = "font-family: " . (isset($data['font_family']) ? $data['font_family'] : 'inherit');
        $container_styles[] = "line-height: " . intval($data['line_height'] ?? 24) . "px";
        $container_styles[] = "overflow-x: hidden";
        $container_styles[] = "overflow-y: visible";
        $container_styles[] = "word-wrap: break-word";
        $container_styles[] = "word-break: break-word";
        $container_styles[] = "max-width: 100%";
        $container_styles[] = "box-sizing: border-box";

        if (isset($data['box_height']) && !empty($data['box_height'])) {
            $container_styles[] = "height: " . intval($data['box_height']) . "px";
        }
        
        if (isset($data['box_width']) && $data['box_width'] === 'custom' && isset($data['custom_box_width']) && !empty($data['custom_box_width'])) {
            $container_styles[] = "width: " . intval($data['custom_box_width']) . "px";
            $container_styles[] = "max-width: 100%";
        }

        $html = '<div class="my-boxes-container" style="' . esc_attr(implode('; ', $container_styles)) . '">';

        // عنوان
        if (isset($data['title']) && !empty($data['title'])) {
            $title_styles = array(
                "color: " . (isset($data['text_color']) ? $data['text_color'] : '#000000'),
                "font-size: " . ($is_mobile ? $title_font_size_mobile : $title_font_size_desktop) . "px",
                "font-weight: {$title_font_weight}",
                "text-align: " . (isset($data['title_alignment']) ? $data['title_alignment'] : 'right'),
                "margin: 0 0 15px 0",
                "word-wrap: break-word",
                "word-break: break-word",
                "overflow-wrap: break-word",
                "hyphens: auto"
            );
            $html .= '<h3 class="my-boxes-title" style="' . esc_attr(implode('; ', $title_styles)) . '">' . esc_html($data['title']) . '</h3>';
        }

        // محتوا
        $content_html = '';
        if (isset($data['content']) && !empty($data['content'])) {
            $content_styles = array(
                "color: " . (isset($data['content_color']) ? $data['content_color'] : '#333333'),
                "font-size: " . ($is_mobile ? $content_font_size_mobile : $content_font_size_desktop) . "px",
                "text-align: " . (isset($data['content_alignment']) ? $data['content_alignment'] : 'right'),
                "font-weight: {$content_font_weight}",
                "margin-bottom: 20px",
                "word-wrap: break-word",
                "word-break: break-word",
                "overflow-wrap: break-word",
                "hyphens: auto"
            );
            $content_html = '<div class="my-boxes-content" style="' . esc_attr(implode('; ', $content_styles)) . '">' . nl2br(esc_html($data['content'])) . '</div>';
        }

        // تصویر
        $image_html = '';
        if (isset($data['image_url']) && !empty($data['image_url'])) {
            $image_size = isset($data['image_size']) ? $data['image_size'] : 'original';
            $image_width = match ($image_size) {
                'small' => 'width: 150px; ',
                'medium' => 'width: 300px; ',
                'large' => 'width: 500px; ',
                'custom' => 'width: ' . intval($data['custom_image_width'] ?? 300) . 'px; ',
                default => '',
            };
            
            $image_alignment = isset($data['image_alignment']) ? $data['image_alignment'] : 'center';
            $image_container_style = "text-align: {$image_alignment}; margin: 15px 0;";
            
            $image_styles = array("max-width: 100%", "height: auto", "border-radius: 5px", "display: block");
            
            if ($image_alignment === 'left') {
                $image_styles[] = "margin-left: 0; margin-right: auto;";
            } elseif ($image_alignment === 'right') {
                $image_styles[] = "margin-left: auto; margin-right: 0;";
            } else {
                $image_styles[] = "margin-left: auto; margin-right: auto;";
            }

            $image_html = '<div style="' . esc_attr($image_container_style) . '"><img class="my-boxes-image" src="' . esc_url($data['image_url']) . '" alt="' . esc_attr(isset($data['title']) ? $data['title'] : '') . '" style="' . esc_attr($image_width . implode('; ', $image_styles)) . '" /></div>';
        }

        // دکمه
        $button_html = '';
        if (isset($data['button_text']) && !empty($data['button_text'])) {
            $button_alignment = isset($data['button_alignment']) ? $data['button_alignment'] : 'right';
            $button_container_style = ($button_alignment === 'justify') ? "display: block;" : "text-align: {$button_alignment};";

            $button_styles = array(
                "background: " . (isset($data['button_bg_color']) ? $data['button_bg_color'] : '#007cba'),
                "color: " . (isset($data['button_text_color']) ? $data['button_text_color'] : '#ffffff'),
                "font-size: " . ($is_mobile ? $button_font_size_mobile : $button_font_size_desktop) . "px",
                "padding: 12px 24px",
                "border: none",
                "border-radius: " . intval($data['button_border_radius'] ?? 8) . "px",
                "cursor: pointer",
                "text-decoration: none",
                "display: inline-block",
                "transition: all 0.3s ease",
                "font-weight: 500",
                "word-wrap: break-word",
                "word-break: break-word",
                "max-width: 100%",
                "box-sizing: border-box"
            );

            if ($button_alignment === 'justify') {
                $button_styles[] = "width: 100%; text-align: center;";
            }

            $button_html .= '<div style="' . esc_attr($button_container_style) . '">';
            $rel_attr = (isset($data['button_nofollow']) && $data['button_nofollow']) ? ' rel="nofollow"' : '';
            
            if (isset($data['button_url']) && !empty($data['button_url'])) {
                $button_html .= '<a href="' . esc_url($data['button_url']) . '" class="my-boxes-button" style="' . esc_attr(implode('; ', $button_styles)) . '"' . $rel_attr . ' aria-label="' . esc_attr($data['button_text']) . '">' . esc_html($data['button_text']) . '</a>';
            } else {
                $button_html .= '<button class="my-boxes-button" style="' . esc_attr(implode('; ', $button_styles)) . '" aria-label="' . esc_attr($data['button_text']) . '">' . esc_html($data['button_text']) . '</button>';
            }
            $button_html .= '</div>';
        }

        // ترتیب نمایش
        $image_position = isset($data['image_position']) ? $data['image_position'] : 'below_content';
        
        $html .= $content_html;
        
        if ($image_position === 'below_content') {
            $html .= $image_html;
            $html .= $button_html;
        } else {
            $html .= $button_html;
            $html .= $image_html;
        }
        
        $html .= '</div>';

        // استایل ریسپانسیو
        if (!$is_mobile) {
            $html .= '<style>
                @media (max-width: 768px) {
                    .my-boxes-title { font-size: ' . $title_font_size_mobile . 'px !important; }
                    .my-boxes-content { font-size: ' . $content_font_size_mobile . 'px !important; }
                    .my-boxes-button { font-size: ' . $button_font_size_mobile . 'px !important; }
                }
            </style>';
        }

        return $html;
    }
}