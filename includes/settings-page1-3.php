<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * تابع کمکی برای خلاصه‌سازی متن
 */
function copy_kari_truncate_text($text, $limit = 77) {
    $text = strip_tags($text);
    $text = preg_replace('/\s+/', ' ', trim($text));
    
    if (mb_strlen($text) > $limit) {
        return mb_substr($text, 0, $limit) . '...';
    }
    
    return $text;
}

// دریافت داده‌ها از دیتابیس
$copy_shortcodes = $this->db->get_all_by_type('copy');

// پردازش فرم ذخیره تنظیمات
if (isset($_POST['copy_kari_save_settings']) && isset($_POST['copy_kari_settings_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['copy_kari_settings_nonce'])), 'copy_kari_save_settings')) {
        $settings_to_save = array(
            'copy_kari_button_text', 'copy_kari_download_button_text', 'copy_kari_more_button_text',
            'copy_kari_more_button_color', 'copy_kari_more_button_text_color', 'copy_kari_button_color',
            'copy_kari_button_text_color', 'copy_kari_download_color', 'copy_kari_download_text_color',
            'copy_kari_content_text_color', 'copy_kari_content_bg_color', 'copy_kari_font_family',
            'copy_kari_button_font_size', 'copy_kari_button_font_size_mobile', 'copy_kari_more_button_font_size',
            'copy_kari_more_button_font_size_mobile', 'copy_kari_content_font_size', 'copy_kari_content_font_size_mobile',
            'copy_kari_button_position', 'copy_kari_line_number_color', 'copy_kari_enable_line_numbers',
            'copy_kari_hide_dl_mobile', 'copy_kari_download_file_type', 'copy_kari_button_border_radius',
            'copy_kari_shortcode_border_radius', 'copy_kari_button_alignment', 'copy_kari_shortcode_max_width',
            'copy_kari_shortcode_max_width_mobile', 'copy_kari_enable_syntax'
        );
        
        foreach ($settings_to_save as $setting) {
            if (isset($_POST[$setting])) {
                update_option($setting, sanitize_text_field(wp_unslash($_POST[$setting])));
            }
        }
        
        echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('تنظیمات با موفقیت ذخیره شد!', 'copy-kari') . '</p></div>';
    }
}

// پردازش حذف شورت‌کد
if (isset($_POST['delete_shortcode']) && isset($_POST['_wpnonce'])) {
    $shortcode_id = sanitize_text_field(wp_unslash($_POST['delete_shortcode']));
    $nonce_action = 'copy_kari_delete_shortcode_' . $shortcode_id;
    
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), $nonce_action)) {
        if ($this->db->delete_by_shortcode_id($shortcode_id)) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('شورت‌کد با موفقیت حذف شد!', 'copy-kari') . '</p></div>';
            // رفرش داده‌ها
            $copy_shortcodes = $this->db->get_all_by_type('copy');
        }
    }
}
?>

<!-- Tab 1: تنظیمات استایل کپی کاری -->
<div id="tab-1" class="tab-content">
    <form method="post" action="">
        <?php wp_nonce_field('copy_kari_save_settings', 'copy_kari_settings_nonce'); ?>
        
        <table class="form-table">
            <tbody>
                <tr>
                    <th scope="row"><label for="copy_kari_button_text"><?php esc_html_e('متن دکمه کپی:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_button_text" name="copy_kari_button_text" value="<?php echo esc_attr($this->get_option('copy_kari_button_text', 'کپی')); ?>" class="regular-text" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_download_button_text"><?php esc_html_e('متن دکمه دانلود:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_download_button_text" name="copy_kari_download_button_text" value="<?php echo esc_attr($this->get_option('copy_kari_download_button_text', 'دانلود')); ?>" class="regular-text" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_more_button_text"><?php esc_html_e('متن دکمه نمایش بیشتر:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_more_button_text" name="copy_kari_more_button_text" value="<?php echo esc_attr($this->get_option('copy_kari_more_button_text', 'نمایش بیشتر')); ?>" class="regular-text" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_color"><?php esc_html_e('رنگ پس‌زمینه دکمه کپی:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_button_color" name="copy_kari_button_color" value="<?php echo esc_attr($this->get_option('copy_kari_button_color', '#0073aa')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_text_color"><?php esc_html_e('رنگ متن دکمه کپی:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_button_text_color" name="copy_kari_button_text_color" value="<?php echo esc_attr($this->get_option('copy_kari_button_text_color', '#ffffff')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_download_color"><?php esc_html_e('رنگ پس‌زمینه دکمه دانلود:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_download_color" name="copy_kari_download_color" value="<?php echo esc_attr($this->get_option('copy_kari_download_color', '#28a745')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_download_text_color"><?php esc_html_e('رنگ متن دکمه دانلود:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_download_text_color" name="copy_kari_download_text_color" value="<?php echo esc_attr($this->get_option('copy_kari_download_text_color', '#ffffff')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_more_button_color"><?php esc_html_e('رنگ پس‌زمینه دکمه نمایش بیشتر:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_more_button_color" name="copy_kari_more_button_color" value="<?php echo esc_attr($this->get_option('copy_kari_more_button_color', '#0073aa')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_more_button_text_color"><?php esc_html_e('رنگ متن دکمه نمایش بیشتر:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_more_button_text_color" name="copy_kari_more_button_text_color" value="<?php echo esc_attr($this->get_option('copy_kari_more_button_text_color', '#ffffff')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_content_bg_color"><?php esc_html_e('رنگ پس‌زمینه محتوا:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_content_bg_color" name="copy_kari_content_bg_color" value="<?php echo esc_attr($this->get_option('copy_kari_content_bg_color', '#333332')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_content_text_color"><?php esc_html_e('رنگ متن محتوا:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_content_text_color" name="copy_kari_content_text_color" value="<?php echo esc_attr($this->get_option('copy_kari_content_text_color', '#ffffff')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_font_family"><?php esc_html_e('فونت باکس (کپی کاری):', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_font_family" name="copy_kari_font_family" class="regular-text">
                            <option value="inherit" <?php selected($this->get_option('copy_kari_font_family', 'inherit'), 'inherit'); ?>><?php esc_html_e('پیش‌فرض قالب', 'copy-kari'); ?></option>
                            <option value="Vazirmatn, sans-serif" <?php selected($this->get_option('copy_kari_font_family'), 'Vazirmatn, sans-serif'); ?>><?php esc_html_e('فونت وزیرمتن (از CDN)', 'copy-kari'); ?></option>
                            <?php 
                            $elementor_fonts = $this->get_elementor_fonts();
                            if (!empty($elementor_fonts)) {
                                echo '<optgroup label="' . esc_attr__('فونت سفارشی المنتور', 'copy-kari') . '">';
                                foreach ($elementor_fonts as $font_id => $font_face) {
                                    echo '<option value="' . esc_attr($font_id) . '" ' . selected($this->get_option('copy_kari_font_family'), $font_id, false) . '>' . esc_html($font_id) . '</option>';
                                }
                                echo '</optgroup>';
                            }
                            ?>
                        </select>
                        <p class="description"><?php esc_html_e('این فونت روی کل بلوک کپی کاری (شامل دکمه‌ها) اعمال می‌شود. فونت بخش کدها همیشه مونواسپیس باقی می‌ماند.', 'copy-kari'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_font_size"><?php esc_html_e('اندازه فونت دکمه‌ها (دسکتاپ):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_button_font_size" name="copy_kari_button_font_size" value="<?php echo esc_attr($this->get_option('copy_kari_button_font_size', 14)); ?>" min="10" max="30" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_font_size_mobile"><?php esc_html_e('اندازه فونت دکمه‌ها (موبایل):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_button_font_size_mobile" name="copy_kari_button_font_size_mobile" value="<?php echo esc_attr($this->get_option('copy_kari_button_font_size_mobile', 12)); ?>" min="8" max="24" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_more_button_font_size"><?php esc_html_e('اندازه فونت دکمه نمایش بیشتر (دسکتاپ):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_more_button_font_size" name="copy_kari_more_button_font_size" value="<?php echo esc_attr($this->get_option('copy_kari_more_button_font_size', 14)); ?>" min="10" max="30" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_more_button_font_size_mobile"><?php esc_html_e('اندازه فونت دکمه نمایش بیشتر (موبایل):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_more_button_font_size_mobile" name="copy_kari_more_button_font_size_mobile" value="<?php echo esc_attr($this->get_option('copy_kari_more_button_font_size_mobile', 12)); ?>" min="8" max="24" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_content_font_size"><?php esc_html_e('اندازه فونت محتوا (دسکتاپ):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_content_font_size" name="copy_kari_content_font_size" value="<?php echo esc_attr($this->get_option('copy_kari_content_font_size', 14)); ?>" min="10" max="30" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_content_font_size_mobile"><?php esc_html_e('اندازه فونت محتوا (موبایل):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_content_font_size_mobile" name="copy_kari_content_font_size_mobile" value="<?php echo esc_attr($this->get_option('copy_kari_content_font_size_mobile', 12)); ?>" min="8" max="24" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_position"><?php esc_html_e('موقعیت دکمه‌ها:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_button_position" name="copy_kari_button_position">
                            <option value="top" <?php selected($this->get_option('copy_kari_button_position', 'both'), 'top'); ?>><?php esc_html_e('بالا', 'copy-kari'); ?></option>
                            <option value="bottom" <?php selected($this->get_option('copy_kari_button_position', 'both'), 'bottom'); ?>><?php esc_html_e('پایین', 'copy-kari'); ?></option>
                            <option value="both" <?php selected($this->get_option('copy_kari_button_position', 'both'), 'both'); ?>><?php esc_html_e('بالا و پایین', 'copy-kari'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_alignment"><?php esc_html_e('چینش دکمه‌ها:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_button_alignment" name="copy_kari_button_alignment">
                            <option value="right" <?php selected($this->get_option('copy_kari_button_alignment', 'right'), 'right'); ?>><?php esc_html_e('راست', 'copy-kari'); ?></option>
                            <option value="left" <?php selected($this->get_option('copy_kari_button_alignment', 'right'), 'left'); ?>><?php esc_html_e('چپ', 'copy-kari'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_button_border_radius"><?php esc_html_e('گردی دکمه‌ها:', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_button_border_radius" name="copy_kari_button_border_radius" value="<?php echo esc_attr($this->get_option('copy_kari_button_border_radius', 3)); ?>" min="0" max="50" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_shortcode_border_radius"><?php esc_html_e('گردی باکس شورت‌کد:', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_shortcode_border_radius" name="copy_kari_shortcode_border_radius" value="<?php echo esc_attr($this->get_option('copy_kari_shortcode_border_radius', 5)); ?>" min="0" max="50" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_shortcode_max_width"><?php esc_html_e('حداکثر عرض شورت‌کد (دسکتاپ):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_shortcode_max_width" name="copy_kari_shortcode_max_width" value="<?php echo esc_attr($this->get_option('copy_kari_shortcode_max_width', 100)); ?>" min="50" max="100" /> %</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_shortcode_max_width_mobile"><?php esc_html_e('حداکثر عرض شورت‌کد (موبایل):', 'copy-kari'); ?></label></th>
                    <td><input type="number" id="copy_kari_shortcode_max_width_mobile" name="copy_kari_shortcode_max_width_mobile" value="<?php echo esc_attr($this->get_option('copy_kari_shortcode_max_width_mobile', 100)); ?>" min="50" max="100" /> %</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_enable_line_numbers"><?php esc_html_e('فعال‌سازی شماره خطوط:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_enable_line_numbers" name="copy_kari_enable_line_numbers">
                            <option value="on" <?php selected($this->get_option('copy_kari_enable_line_numbers', 'off'), 'on'); ?>><?php esc_html_e('فعال', 'copy-kari'); ?></option>
                            <option value="off" <?php selected($this->get_option('copy_kari_enable_line_numbers', 'off'), 'off'); ?>><?php esc_html_e('غیرفعال', 'copy-kari'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr id="copy_kari_line_number_color_label">
                    <th scope="row"><label for="copy_kari_line_number_color"><?php esc_html_e('رنگ شماره خطوط:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="copy_kari_line_number_color" name="copy_kari_line_number_color" value="<?php echo esc_attr($this->get_option('copy_kari_line_number_color', '#888888')); ?>" class="copy-kari-color-picker" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_hide_dl_mobile"><?php esc_html_e('مخفی کردن دکمه دانلود در موبایل:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_hide_dl_mobile" name="copy_kari_hide_dl_mobile">
                            <option value="on" <?php selected($this->get_option('copy_kari_hide_dl_mobile', 'on'), 'on'); ?>><?php esc_html_e('بله', 'copy-kari'); ?></option>
                            <option value="off" <?php selected($this->get_option('copy_kari_hide_dl_mobile', 'on'), 'off'); ?>><?php esc_html_e('خیر', 'copy-kari'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_download_file_type"><?php esc_html_e('نوع فایل دانلود:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_download_file_type" name="copy_kari_download_file_type">
                            <option value="txt" <?php selected($this->get_option('copy_kari_download_file_type', 'txt'), 'txt'); ?>>TXT</option>
                            <option value="php" <?php selected($this->get_option('copy_kari_download_file_type', 'txt'), 'php'); ?>>PHP</option>
                            <option value="js" <?php selected($this->get_option('copy_kari_download_file_type', 'txt'), 'js'); ?>>JS</option>
                            <option value="css" <?php selected($this->get_option('copy_kari_download_file_type', 'txt'), 'css'); ?>>CSS</option>
                            <option value="html" <?php selected($this->get_option('copy_kari_download_file_type', 'txt'), 'html'); ?>>HTML</option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="copy_kari_enable_syntax"><?php esc_html_e('فعال‌سازی Syntax Highlighting:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="copy_kari_enable_syntax" name="copy_kari_enable_syntax">
                            <option value="on" <?php selected($this->get_option('copy_kari_enable_syntax', 'off'), 'on'); ?>><?php esc_html_e('فعال', 'copy-kari'); ?></option>
                            <option value="off" <?php selected($this->get_option('copy_kari_enable_syntax', 'off'), 'off'); ?>><?php esc_html_e('غیرفعال', 'copy-kari'); ?></option>
                        </select>
                        <p class="description"><?php esc_html_e('از کتابخانه Highlight.js برای رنگی کردن کدها استفاده می‌کند.', 'copy-kari'); ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <p class="submit">
            <input type="submit" name="copy_kari_save_settings" class="button-primary" value="<?php esc_attr_e('ذخیره تنظیمات', 'copy-kari'); ?>" />
        </p>
    </form>
</div>

<!-- Tab 2: ساخت شورت‌کد کپی کاری -->
<div id="tab-2" class="tab-content" style="display: none;">
    <h3><?php esc_html_e('ساخت شورت‌کد جدید کپی کاری', 'copy-kari'); ?></h3>
    <p><?php printf(
        esc_html__('تعداد فعلی: %d / %d', 'copy-kari'),
        count($copy_shortcodes),
        CopyKariPlugin::MAX_SHORTCODES_COPY
    ); ?></p>
    
    <form id="copy-kari-generate-form" method="post">
        <?php wp_nonce_field('copy_kari_generate_shortcode', 'nonce'); ?>
        
        <table class="form-table">
            <tbody>
                <tr>
                    <th scope="row"><label for="copy_kari_custom_content"><?php esc_html_e('محتوای کد:', 'copy-kari'); ?></label></th>
                    <td>
                        <textarea id="copy_kari_custom_content" name="copy_kari_custom_content" rows="10" cols="50" class="large-text code" placeholder="<?php esc_attr_e('کد یا متن خود را اینجا وارد کنید...', 'copy-kari'); ?>" required></textarea>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label><?php esc_html_e('جهت متن:', 'copy-kari'); ?></label></th>
                    <td>
                        <label><input type="radio" name="copy_kari_text_direction" value="ltr" checked /> <?php esc_html_e('چپ به راست (LTR)', 'copy-kari'); ?></label><br />
                        <label><input type="radio" name="copy_kari_text_direction" value="rtl" /> <?php esc_html_e('راست به چپ (RTL)', 'copy-kari'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label><?php esc_html_e('بدون دکمه کپی/دانلود:', 'copy-kari'); ?></label></th>
                    <td>
                        <label><input type="checkbox" name="no_copy_download" value="1" /> <?php esc_html_e('فقط نمایش محتوا (بدون دکمه)', 'copy-kari'); ?></label>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <p class="submit">
            <button type="submit" class="button button-primary"><?php esc_html_e('ساخت شورت‌کد', 'copy-kari'); ?></button>
            <button type="submit" id="generate-shortcode-no-copy-btn" class="button button-secondary"><?php esc_html_e('ساخت بدون دکمه', 'copy-kari'); ?></button>
        </p>
    </form>
</div>

<!-- Tab 3: مدیریت شورت‌کد کپی کاری -->
<div id="tab-3" class="tab-content" style="display: none;">
    <h3><?php printf(
        esc_html__('مدیریت شورت‌کدهای موجود کپی کاری (%d / %d)', 'copy-kari'),
        count($copy_shortcodes),
        CopyKariPlugin::MAX_SHORTCODES_COPY
    ); ?></h3>
    
    <?php if (empty($copy_shortcodes)) : ?>
        <p><?php esc_html_e('هنوز هیچ شورت‌کدی نساخته‌اید.', 'copy-kari'); ?></p>
    <?php else : ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:300px;"><?php esc_html_e('شورت‌کد', 'copy-kari'); ?></th>
                    <th><?php esc_html_e('پیش‌نمایش محتوا', 'copy-kari'); ?></th>
                    <th style="width:120px;"><?php esc_html_e('تاریخ ساخت', 'copy-kari'); ?></th>
                    <th style="width:80px;"><?php esc_html_e('عملیات', 'copy-kari'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($copy_shortcodes as $row) : 
                    $data = $row['data'];
                    $id = str_replace('ck_', '', $row['shortcode_id']);
                    $preview = copy_kari_truncate_text($data['content'] ?? '', 70);
                ?>
                    <tr>
                        <td style="white-space: nowrap;">
                            <code style="display: inline-block; vertical-align: middle;">[copy_kari id="<?php echo esc_attr($id); ?>"]</code>
                            <button class="copy-kari-shortcode-btn button button-small" 
                                    style="display: inline-block; vertical-align: middle; margin: 0 0 0 5px;"
                                    data-shortcode='[copy_kari id="<?php echo esc_attr($id); ?>"]'>
                                <?php esc_html_e('کپی', 'copy-kari'); ?>
                            </button>
                        </td>
                        <td><code><?php echo esc_html($preview); ?></code></td>
                        <td><?php echo esc_html(date_i18n('Y/m/d H:i', strtotime($row['created_at']))); ?></td>
                        <td>
                            <form method="post" style="display:inline;">
                                <?php wp_nonce_field('copy_kari_delete_shortcode_' . $row['shortcode_id']); ?>
                                <input type="hidden" name="delete_shortcode" value="<?php echo esc_attr($row['shortcode_id']); ?>">
                                <input type="submit" class="button button-small copy-kari-delete-btn" value="<?php esc_attr_e('حذف', 'copy-kari'); ?>" onclick="return confirm('<?php esc_attr_e('آیا مطمئن هستید؟', 'copy-kari'); ?>');">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>