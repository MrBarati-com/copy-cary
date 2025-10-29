<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// حذف گزینه‌های تنظیمات
$options_to_delete = array(
    'copy_kari_button_text',
    'copy_kari_download_button_text',
    'copy_kari_more_button_text',
    'copy_kari_more_button_color',
    'copy_kari_more_button_text_color',
    'copy_kari_button_color',
    'copy_kari_button_text_color',
    'copy_kari_download_color',
    'copy_kari_download_text_color',
    'copy_kari_content_text_color',
    'copy_kari_content_bg_color',
    'copy_kari_font_family',
    'copy_kari_button_font_size',
    'copy_kari_button_font_size_mobile',
    'copy_kari_more_button_font_size',
    'copy_kari_more_button_font_size_mobile',
    'copy_kari_button_position',
    'copy_kari_content_font_size',
    'copy_kari_content_font_size_mobile',
    'copy_kari_line_number_color',
    'copy_kari_enable_line_numbers',
    'copy_kari_hide_dl_mobile',
    'copy_kari_download_file_type',
    'copy_kari_button_border_radius',
    'copy_kari_shortcode_border_radius',
    'copy_kari_button_alignment',
    'copy_kari_shortcode_max_width',
    'copy_kari_shortcode_max_width_mobile',
    'copy_kari_enable_syntax'
);

foreach ($options_to_delete as $option_name) {
    delete_option($option_name);
}

// حذف جدول اختصاصی
global $wpdb;
$table_name = $wpdb->prefix . 'copy_kari_shortcodes';
$wpdb->query("DROP TABLE IF EXISTS {$table_name}");

// پاک کردن کش بروزرسانی‌ها
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_MrBarati_product_box_%'");
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_copy-kari_update_info_%'");