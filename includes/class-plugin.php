<?php
// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * کلاس اصلی افزونه کپی کاری
 * حذف Singleton: مستقیم new می‌شود
 */
class CopyKariPlugin {

    /** نسخه افزونه */
    const VERSION = '4.4.0';

    /** حداکثر تعداد شورت‌کد */
    const MAX_SHORTCODES_COPY = 250;
    const MAX_SHORTCODES_BOX = 400;

    public function __construct() {
        $this->load_dependencies();
        $this->init_plugin();
    }

    /**
     * بارگذاری فایل‌های وابسته (به ترتیب: database اول)
     */
    private function load_dependencies() {
        require_once COPY_KARI_PATH . 'includes/class-database.php';
        require_once COPY_KARI_PATH . 'includes/class-admin.php';
        require_once COPY_KARI_PATH . 'includes/class-shortcodes.php';
        require_once COPY_KARI_PATH . 'includes/class-woocommerce.php';
    }

    /**
     * راه‌اندازی بخش‌های مختلف افزونه
     */
    private function init_plugin() {
        new CopyKariAdmin();
        new CopyKariShortcodes();
        new CopyKariWooCommerce();
    }

    /**
     * فعال‌سازی افزونه: ایجاد جدول
     */
    public static function activate() {
        require_once COPY_KARI_PATH . 'includes/class-database.php';
        $db = new CopyKariDatabase();
        $db->create_table();

        // گزینه‌های پیش‌فرض (بدون تغییر، چون settings جدا)
        $default_options = array(
            'copy_kari_button_text' => 'کپی',
            'copy_kari_download_button_text' => 'دانلود',
            'copy_kari_more_button_text' => 'نمایش بیشتر',
            'copy_kari_more_button_color' => '#0073aa',
            'copy_kari_more_button_text_color' => '#ffffff',
            'copy_kari_button_color' => '#0073aa',
            'copy_kari_button_text_color' => '#ffffff',
            'copy_kari_download_color' => '#28a745',
            'copy_kari_download_text_color' => '#ffffff',
            'copy_kari_content_text_color' => '#ffffff',
            'copy_kari_content_bg_color' => '#333332',
            'copy_kari_button_font_size' => 14,
            'copy_kari_button_font_size_mobile' => 12,
            'copy_kari_more_button_font_size' => 14,
            'copy_kari_more_button_font_size_mobile' => 12,
            'copy_kari_button_position' => 'both',
            'copy_kari_content_font_size' => 14,
            'copy_kari_content_font_size_mobile' => 12,
            'copy_kari_line_number_color' => '#888888',
            'copy_kari_enable_line_numbers' => 'off',
            'copy_kari_download_file_type' => 'txt',
            'copy_kari_button_border_radius' => 3,
            'copy_kari_shortcode_border_radius' => 5,
            'copy_kari_button_alignment' => 'right',
            'copy_kari_shortcode_max_width' => 100,
            'copy_kari_shortcode_max_width_mobile' => 100,
            'copy_kari_enable_syntax' => 'off',
            'copy_kari_hide_dl_mobile' => 'on',
            'copy_kari_font_family' => 'inherit'
        );

        foreach ($default_options as $option => $value) {
            if (false === get_option($option)) {
                add_option($option, $value);
            }
        }
    }

    /**
     * غیرفعال‌سازی افزونه
     */
    public static function deactivate() {
        // بدون عملیات خاص
    }
}