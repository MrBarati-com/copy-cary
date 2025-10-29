<?php
if (!defined('ABSPATH')) {
    exit;
}

class CopyKariAdmin {

    public $db;

    public function __construct() {
        $this->db = new CopyKariDatabase();
        
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_copy_kari_generate_shortcode', array($this, 'generate_copy_shortcode_ajax'));
        add_action('wp_ajax_copy_kari_export_all', array($this, 'export_all_ajax'));
        add_action('wp_ajax_copy_kari_import_all', array($this, 'import_all_ajax'));
        add_action('wp_ajax_copy_kari_delete_shortcode', array($this, 'delete_copy_shortcode_ajax'));
        add_action('wp_ajax_my_boxes_generate_shortcode', array($this, 'generate_box_shortcode_ajax'));
        add_action('wp_ajax_my_boxes_preview_shortcode', array($this, 'preview_box_shortcode_ajax'));
        add_action('wp_ajax_my_boxes_delete_shortcode', array($this, 'delete_box_shortcode_ajax'));
        add_filter('plugin_action_links_' . plugin_basename(COPY_KARI_PATH . 'copy-kari.php'), array($this, 'plugin_action_links'));
    }

    /**
     * تولید شورت‌کد کپی (AJAX) - ذخیره در DB
     */
    public function generate_copy_shortcode_ajax() {
        if (!check_ajax_referer('copy_kari_generate_shortcode', 'nonce', false)) {
            wp_send_json_error(array('message' => 'خطای امنیتی'));
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        if ($this->db->count_by_type('copy') >= CopyKariPlugin::MAX_SHORTCODES_COPY) {
            wp_send_json_error(array('message' => 'حداکثر تعداد شورت‌کد کپی رسیده است.'));
        }

        $content = isset($_POST['copy_kari_custom_content']) ? wp_kses_post(wp_unslash($_POST['copy_kari_custom_content'])) : '';
        $no_copy_download = isset($_POST['no_copy_download']) ? 1 : 0;
        $direction = isset($_POST['copy_kari_text_direction']) ? sanitize_text_field(wp_unslash($_POST['copy_kari_text_direction'])) : 'ltr';

        if (empty($content)) {
            wp_send_json_error(array('message' => 'محتوا نمی‌تواند خالی باشد.'));
        }

        $data = array(
            'content' => $content,
            'no_copy_download' => $no_copy_download,
            'direction' => $direction
        );

        $shortcode_id = $this->db->insert_shortcode('copy', $data);
        
        if ($shortcode_id) {
            wp_send_json_success(array('shortcode' => '[copy_kari id="' . str_replace('ck_', '', $shortcode_id) . '"]'));
        } else {
            wp_send_json_error(array('message' => 'خطا در ذخیره شورت‌کد.'));
        }
    }

    /**
     * تولید شورت‌کد باکس (AJAX) - ذخیره در DB
     */
    public function generate_box_shortcode_ajax() {
        if (!check_ajax_referer('my_boxes_generate_shortcode', 'nonce', false)) {
            wp_send_json_error(array('message' => 'خطای امنیتی'));
        }

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        if ($this->db->count_by_type('box') >= CopyKariPlugin::MAX_SHORTCODES_BOX) {
            wp_send_json_error(array('message' => 'حداکثر تعداد شورت‌کد باکس رسیده است.'));
        }

        $form_data = array();
        parse_str(isset($_POST['form_data']) ? wp_unslash($_POST['form_data']) : '', $form_data);

        $data = array(
            'title' => isset($form_data['my_boxes_title']) ? sanitize_text_field($form_data['my_boxes_title']) : '',
            'content' => isset($form_data['my_boxes_content']) ? wp_kses_post($form_data['my_boxes_content']) : '',
            'title_alignment' => isset($form_data['my_boxes_title_alignment']) ? sanitize_text_field($form_data['my_boxes_title_alignment']) : 'right',
            'title_bold' => isset($form_data['my_boxes_title_bold']) ? 1 : 0,
            'title_font_size_desktop' => isset($form_data['my_boxes_title_font_size_desktop']) ? intval($form_data['my_boxes_title_font_size_desktop']) : 24,
            'title_font_size_mobile' => isset($form_data['my_boxes_title_font_size_mobile']) ? intval($form_data['my_boxes_title_font_size_mobile']) : 20,
            'text_color' => isset($form_data['my_boxes_text_color']) ? sanitize_hex_color($form_data['my_boxes_text_color']) : '#000000',
            'content_alignment' => isset($form_data['my_boxes_content_alignment']) ? sanitize_text_field($form_data['my_boxes_content_alignment']) : 'right',
            'content_bold' => isset($form_data['my_boxes_content_bold']) ? 1 : 0,
            'content_color' => isset($form_data['my_boxes_content_color']) ? sanitize_hex_color($form_data['my_boxes_content_color']) : '#333333',
            'content_font_size_desktop' => isset($form_data['my_boxes_content_font_size_desktop']) ? intval($form_data['my_boxes_content_font_size_desktop']) : 16,
            'content_font_size_mobile' => isset($form_data['my_boxes_content_font_size_mobile']) ? intval($form_data['my_boxes_content_font_size_mobile']) : 14,
            'bg_color' => isset($form_data['my_boxes_bg_color']) ? sanitize_hex_color($form_data['my_boxes_bg_color']) : '#ffffff',
            'bg_color2' => isset($form_data['my_boxes_bg_color2']) ? sanitize_hex_color($form_data['my_boxes_bg_color2']) : '',
            'gradient_direction' => isset($form_data['my_boxes_gradient_direction']) ? sanitize_text_field($form_data['my_boxes_gradient_direction']) : 'to right',
            'border_radius' => isset($form_data['my_boxes_border_radius']) ? intval($form_data['my_boxes_border_radius']) : 8,
            'padding_top' => isset($form_data['my_boxes_padding_top']) ? intval($form_data['my_boxes_padding_top']) : 20,
            'padding_right' => isset($form_data['my_boxes_padding_right']) ? intval($form_data['my_boxes_padding_right']) : 20,
            'padding_bottom' => isset($form_data['my_boxes_padding_bottom']) ? intval($form_data['my_boxes_padding_bottom']) : 20,
            'padding_left' => isset($form_data['my_boxes_padding_left']) ? intval($form_data['my_boxes_padding_left']) : 20,
            'margin_top' => isset($form_data['my_boxes_margin_top']) ? intval($form_data['my_boxes_margin_top']) : 10,
            'margin_right' => isset($form_data['my_boxes_margin_right']) ? intval($form_data['my_boxes_margin_right']) : 10,
            'margin_bottom' => isset($form_data['my_boxes_margin_bottom']) ? intval($form_data['my_boxes_margin_bottom']) : 10,
            'margin_left' => isset($form_data['my_boxes_margin_left']) ? intval($form_data['my_boxes_margin_left']) : 10,
            'image_url' => isset($form_data['my_boxes_image_url']) ? esc_url_raw($form_data['my_boxes_image_url']) : '',
            'image_position' => isset($form_data['my_boxes_image_position']) ? sanitize_text_field($form_data['my_boxes_image_position']) : 'below_content',
            'image_size' => isset($form_data['my_boxes_image_size']) ? sanitize_text_field($form_data['my_boxes_image_size']) : 'original',
            'custom_image_width' => isset($form_data['my_boxes_custom_image_width']) ? intval($form_data['my_boxes_custom_image_width']) : 300,
            'image_alignment' => isset($form_data['my_boxes_image_alignment']) ? sanitize_text_field($form_data['my_boxes_image_alignment']) : 'center',
            'button_text' => isset($form_data['my_boxes_button_text']) ? sanitize_text_field($form_data['my_boxes_button_text']) : '',
            'button_alignment' => isset($form_data['my_boxes_button_alignment']) ? sanitize_text_field($form_data['my_boxes_button_alignment']) : 'right',
            'button_url' => isset($form_data['my_boxes_button_url']) ? esc_url_raw($form_data['my_boxes_button_url']) : '',
            'button_nofollow' => isset($form_data['my_boxes_button_nofollow']) ? 1 : 0,
            'button_bg_color' => isset($form_data['my_boxes_button_bg_color']) ? sanitize_hex_color($form_data['my_boxes_button_bg_color']) : '#007cba',
            'button_text_color' => isset($form_data['my_boxes_button_text_color']) ? sanitize_hex_color($form_data['my_boxes_button_text_color']) : '#ffffff',
            'button_font_size_desktop' => isset($form_data['my_boxes_button_font_size_desktop']) ? intval($form_data['my_boxes_button_font_size_desktop']) : 15,
            'button_font_size_mobile' => isset($form_data['my_boxes_button_font_size_mobile']) ? intval($form_data['my_boxes_button_font_size_mobile']) : 13,
            'button_border_radius' => isset($form_data['my_boxes_button_border_radius']) ? intval($form_data['my_boxes_button_border_radius']) : 8,
            'box_height' => isset($form_data['my_boxes_box_height']) ? intval($form_data['my_boxes_box_height']) : 0,
            'box_width' => isset($form_data['my_boxes_box_width']) ? sanitize_text_field($form_data['my_boxes_box_width']) : 'auto',
            'custom_box_width' => isset($form_data['my_boxes_custom_box_width']) ? intval($form_data['my_boxes_custom_box_width']) : 600,
            'line_height' => isset($form_data['my_boxes_line_height']) ? intval($form_data['my_boxes_line_height']) : 24,
            'font_family' => isset($form_data['my_boxes_font_family']) ? sanitize_text_field($form_data['my_boxes_font_family']) : 'inherit'
        );

        $shortcode_id = $this->db->insert_shortcode('box', $data);
        
        if ($shortcode_id) {
            $short_id = str_replace('mb_', '', $shortcode_id);
            wp_send_json_success(array('shortcode' => '[my-boxes id="' . $short_id . '"]'));
        } else {
            wp_send_json_error(array('message' => 'خطا در ذخیره شورت‌کد.'));
        }
    }

    /**
     * پیش‌نمایش باکس (AJAX)
     */
    public function preview_box_shortcode_ajax() {
        if (!check_ajax_referer('my_boxes_generate_shortcode', 'nonce', false)) {
            wp_send_json_error(array('message' => 'خطای امنیتی'));
        }

        $form_data = array();
        parse_str(isset($_POST['form_data']) ? wp_unslash($_POST['form_data']) : '', $form_data);

        $preview_data = array(
            'title' => isset($form_data['my_boxes_title']) ? sanitize_text_field($form_data['my_boxes_title']) : '',
            'content' => isset($form_data['my_boxes_content']) ? wp_kses_post($form_data['my_boxes_content']) : '',
            'title_alignment' => isset($form_data['my_boxes_title_alignment']) ? sanitize_text_field($form_data['my_boxes_title_alignment']) : 'right',
            'title_bold' => isset($form_data['my_boxes_title_bold']) ? 1 : 0,
            'title_font_size_desktop' => isset($form_data['my_boxes_title_font_size_desktop']) ? intval($form_data['my_boxes_title_font_size_desktop']) : 24,
            'title_font_size_mobile' => isset($form_data['my_boxes_title_font_size_mobile']) ? intval($form_data['my_boxes_title_font_size_mobile']) : 20,
            'text_color' => isset($form_data['my_boxes_text_color']) ? sanitize_hex_color($form_data['my_boxes_text_color']) : '#000000',
            'content_alignment' => isset($form_data['my_boxes_content_alignment']) ? sanitize_text_field($form_data['my_boxes_content_alignment']) : 'right',
            'content_bold' => isset($form_data['my_boxes_content_bold']) ? 1 : 0,
            'content_color' => isset($form_data['my_boxes_content_color']) ? sanitize_hex_color($form_data['my_boxes_content_color']) : '#333333',
            'content_font_size_desktop' => isset($form_data['my_boxes_content_font_size_desktop']) ? intval($form_data['my_boxes_content_font_size_desktop']) : 16,
            'content_font_size_mobile' => isset($form_data['my_boxes_content_font_size_mobile']) ? intval($form_data['my_boxes_content_font_size_mobile']) : 14,
            'bg_color' => isset($form_data['my_boxes_bg_color']) ? sanitize_hex_color($form_data['my_boxes_bg_color']) : '#ffffff',
            'bg_color2' => isset($form_data['my_boxes_bg_color2']) ? sanitize_hex_color($form_data['my_boxes_bg_color2']) : '',
            'gradient_direction' => isset($form_data['my_boxes_gradient_direction']) ? sanitize_text_field($form_data['my_boxes_gradient_direction']) : 'to right',
            'border_radius' => isset($form_data['my_boxes_border_radius']) ? intval($form_data['my_boxes_border_radius']) : 8,
            'padding_top' => isset($form_data['my_boxes_padding_top']) ? intval($form_data['my_boxes_padding_top']) : 20,
            'padding_right' => isset($form_data['my_boxes_padding_right']) ? intval($form_data['my_boxes_padding_right']) : 20,
            'padding_bottom' => isset($form_data['my_boxes_padding_bottom']) ? intval($form_data['my_boxes_padding_bottom']) : 20,
            'padding_left' => isset($form_data['my_boxes_padding_left']) ? intval($form_data['my_boxes_padding_left']) : 20,
            'image_url' => isset($form_data['my_boxes_image_url']) ? esc_url_raw($form_data['my_boxes_image_url']) : '',
            'image_position' => isset($form_data['my_boxes_image_position']) ? sanitize_text_field($form_data['my_boxes_image_position']) : 'below_content',
            'image_size' => isset($form_data['my_boxes_image_size']) ? sanitize_text_field($form_data['my_boxes_image_size']) : 'original',
            'custom_image_width' => isset($form_data['my_boxes_custom_image_width']) ? intval($form_data['my_boxes_custom_image_width']) : 300,
            'image_alignment' => isset($form_data['my_boxes_image_alignment']) ? sanitize_text_field($form_data['my_boxes_image_alignment']) : 'center',
            'button_text' => isset($form_data['my_boxes_button_text']) ? sanitize_text_field($form_data['my_boxes_button_text']) : '',
            'button_alignment' => isset($form_data['my_boxes_button_alignment']) ? sanitize_text_field($form_data['my_boxes_button_alignment']) : 'right',
            'button_url' => isset($form_data['my_boxes_button_url']) ? esc_url_raw($form_data['my_boxes_button_url']) : '',
            'button_nofollow' => isset($form_data['my_boxes_button_nofollow']) ? 1 : 0,
            'button_bg_color' => isset($form_data['my_boxes_button_bg_color']) ? sanitize_hex_color($form_data['my_boxes_button_bg_color']) : '#007cba',
            'button_text_color' => isset($form_data['my_boxes_button_text_color']) ? sanitize_hex_color($form_data['my_boxes_button_text_color']) : '#ffffff',
            'button_font_size_desktop' => isset($form_data['my_boxes_button_font_size_desktop']) ? intval($form_data['my_boxes_button_font_size_desktop']) : 15,
            'button_font_size_mobile' => isset($form_data['my_boxes_button_font_size_mobile']) ? intval($form_data['my_boxes_button_font_size_mobile']) : 13,
            'button_border_radius' => isset($form_data['my_boxes_button_border_radius']) ? intval($form_data['my_boxes_button_border_radius']) : 8,
            'box_height' => isset($form_data['my_boxes_box_height']) ? intval($form_data['my_boxes_box_height']) : 0,
            'box_width' => isset($form_data['my_boxes_box_width']) ? sanitize_text_field($form_data['my_boxes_box_width']) : 'auto',
            'custom_box_width' => isset($form_data['my_boxes_custom_box_width']) ? intval($form_data['my_boxes_custom_box_width']) : 600,
            'line_height' => isset($form_data['my_boxes_line_height']) ? intval($form_data['my_boxes_line_height']) : 24,
            'font_family' => isset($form_data['my_boxes_font_family']) ? sanitize_text_field($form_data['my_boxes_font_family']) : 'inherit'
        );

        $shortcode_handler = new CopyKariShortcodes();
        $desktop_html = $shortcode_handler->generate_box_html($preview_data, false);
        $mobile_html = $shortcode_handler->generate_box_html($preview_data, true);

        wp_send_json_success(array('desktop' => $desktop_html, 'mobile' => $mobile_html));
    }

    /**
     * حذف شورت‌کد کپی (AJAX)
     */
    public function delete_copy_shortcode_ajax() {
        check_ajax_referer('copy_kari_delete_shortcode', '_wpnonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        $shortcode_id = isset($_POST['shortcode_id']) ? sanitize_text_field(wp_unslash($_POST['shortcode_id'])) : '';
        
        if ($this->db->delete_by_shortcode_id($shortcode_id)) {
            wp_send_json_success(array('message' => 'شورت‌کد حذف شد.'));
        } else {
            wp_send_json_error(array('message' => 'شورت‌کد مورد نظر یافت نشد.'));
        }
    }

    /**
     * حذف شورت‌کد باکس (AJAX)
     */
    public function delete_box_shortcode_ajax() {
        check_ajax_referer('copy_kari_delete_shortcode', '_wpnonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        $shortcode_id = isset($_POST['shortcode_id']) ? sanitize_text_field(wp_unslash($_POST['shortcode_id'])) : '';
        
        if ($this->db->delete_by_shortcode_id($shortcode_id)) {
            wp_send_json_success(array('message' => 'شورت‌کد با موفقیت حذف شد.'));
        } else {
            wp_send_json_error(array('message' => 'شورت‌کد مورد نظر یافت نشد.'));
        }
    }

    /**
     * Export (AJAX)
     */
    public function export_all_ajax() {
        check_ajax_referer('copy_kari_export', '_wpnonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        $data = $this->db->get_all_for_export();
        wp_send_json_success($data);
    }

    /**
     * Import (AJAX)
     */
    public function import_all_ajax() {
        check_ajax_referer('copy_kari_import', '_wpnonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'شما مجوز لازم را ندارید.'));
        }

        if (!isset($_POST['import_data'])) {
            wp_send_json_error(array('message' => 'داده‌ای برای Import یافت نشد.'));
        }

        $import_data = json_decode(wp_unslash($_POST['import_data']), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($import_data)) {
            wp_send_json_error(array('message' => 'فرمت فایل نامعتبر است.'));
        }

        $current_copy_count = $this->db->count_by_type('copy');
        $current_box_count = $this->db->count_by_type('box');
        $import_copy = isset($import_data['copy_kari']) ? $import_data['copy_kari'] : array();
        $import_box = isset($import_data['my_boxes']) ? $import_data['my_boxes'] : array();

        if ($current_copy_count + count($import_copy) > CopyKariPlugin::MAX_SHORTCODES_COPY ||
            $current_box_count + count($import_box) > CopyKariPlugin::MAX_SHORTCODES_BOX) {
            wp_send_json_error(array('message' => 'تعداد کل شورت‌کدها از حد مجاز بیشتر خواهد شد.'));
        }

        $imported = 0;
        
        foreach ($import_copy as $item) {
            if (isset($item['data']) && is_array($item['data'])) {
                if ($this->db->insert_shortcode('copy', $item['data'])) {
                    $imported++;
                }
            }
        }
        
        foreach ($import_box as $item) {
            if (isset($item['data']) && is_array($item['data'])) {
                if ($this->db->insert_shortcode('box', $item['data'])) {
                    $imported++;
                }
            }
        }

        $message = sprintf(
            _n('%s شورت‌کد با موفقیت وارد شد.', '%s شورت‌کد با موفقیت وارد شدند.', $imported, 'copy-kari'),
            number_format_i18n($imported)
        );

        wp_send_json_success(array('message' => $message));
    }

    /**
     * بارگذاری اسکریپت‌ها و استایل‌های بخش مدیریت
     */
    public function enqueue_admin_assets($hook) {
        if ($hook !== 'settings_page_copy-kari-settings') {
            return;
        }
        
        add_action('admin_head', function() {
            echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>';
            echo '<link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">';
        });
        
        wp_enqueue_media();
        wp_enqueue_style('wp-color-picker');
        wp_enqueue_script('wp-color-picker');
        wp_enqueue_script('jquery-ui-sortable');
        
        wp_enqueue_style(
            'copy-kari-admin-style',
            COPY_KARI_URL . 'assets/copy-kari-admin.css',
            array(),
            COPY_KARI_VERSION
        );
        
        wp_enqueue_script(
            'copy-kari-admin-script',
            COPY_KARI_URL . 'assets/copy-kari-admin.js',
            array('jquery', 'wp-color-picker'),
            COPY_KARI_VERSION,
            array('in_footer' => true, 'strategy' => 'defer')
        );
        
        wp_localize_script('copy-kari-admin-script', 'copyKariData', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'generate_nonce' => wp_create_nonce('copy_kari_generate_shortcode'),
            'delete_nonce' => wp_create_nonce('copy_kari_delete_shortcode'),
            'export_nonce' => wp_create_nonce('copy_kari_export'),
            'import_nonce' => wp_create_nonce('copy_kari_import'),
            'i18n' => array(
                'export_success' => __('فایل Export با موفقیت دانلود شد!', 'copy-kari'),
                'export_error' => __('خطا در Export:', 'copy-kari'),
                'export_generic_error' => __('خطایی در Export رخ داد!', 'copy-kari'),
                'import_select_json' => __('لطفاً یک فایل با فرمت JSON انتخاب کنید!', 'copy-kari'),
                'importing' => __('در حال Import...', 'copy-kari'),
                'import_success' => __('Import با موفقیت انجام شد!', 'copy-kari'),
                'import_error' => __('خطا در Import:', 'copy-kari'),
                'import_generic_error' => __('خطایی در Import رخ داد!', 'copy-kari'),
                'invalid_json' => __('فایل JSON نامعتبر است!', 'copy-kari'),
                'shortcode_copied' => __('شورت‌کد کپی شد!', 'copy-kari'),
                'generic_error' => __('خطایی رخ داد!', 'copy-kari'),
            )
        ));
    }

    /**
     * ثبت تنظیمات افزونه
     */
    public function register_settings() {
        $copy_settings = array(
            'copy_kari_button_text' => 'sanitize_text_field',
            'copy_kari_download_button_text' => 'sanitize_text_field',
            'copy_kari_more_button_text' => 'sanitize_text_field',
            'copy_kari_more_button_color' => 'sanitize_hex_color',
            'copy_kari_more_button_text_color' => 'sanitize_hex_color',
            'copy_kari_button_color' => 'sanitize_hex_color',
            'copy_kari_button_text_color' => 'sanitize_hex_color',
            'copy_kari_download_color' => 'sanitize_hex_color',
            'copy_kari_download_text_color' => 'sanitize_hex_color',
            'copy_kari_content_text_color' => 'sanitize_hex_color',
            'copy_kari_content_bg_color' => 'sanitize_hex_color',
            'copy_kari_font_family' => 'sanitize_text_field',
            'copy_kari_button_font_size' => 'absint',
            'copy_kari_button_font_size_mobile' => 'absint',
            'copy_kari_more_button_font_size' => 'absint',
            'copy_kari_more_button_font_size_mobile' => 'absint',
            'copy_kari_button_position' => 'sanitize_text_field',
            'copy_kari_content_font_size' => 'absint',
            'copy_kari_content_font_size_mobile' => 'absint',
            'copy_kari_line_number_color' => 'sanitize_hex_color',
            'copy_kari_enable_line_numbers' => 'sanitize_text_field',
            'copy_kari_hide_dl_mobile' => 'sanitize_text_field',
            'copy_kari_download_file_type' => 'sanitize_text_field',
            'copy_kari_button_border_radius' => 'absint',
            'copy_kari_shortcode_border_radius' => 'absint',
            'copy_kari_button_alignment' => 'sanitize_text_field',
            'copy_kari_shortcode_max_width' => 'absint',
            'copy_kari_shortcode_max_width_mobile' => 'absint',
            'copy_kari_enable_syntax' => 'sanitize_text_field'
        );
        
        foreach ($copy_settings as $option_name => $sanitize_callback) {
            register_setting(
                'copy_kari_settings_group',
                $option_name,
                array('sanitize_callback' => $sanitize_callback)
            );
        }
    }

    /**
     * افزودن صفحه تنظیمات به منوی وردپرس
     */
    public function add_settings_page() {
        add_submenu_page(
            'options-general.php',
            __('تنظیمات کپی کاری', 'copy-kari'),
            __('کپی کاری', 'copy-kari'),
            'manage_options',
            'copy-kari-settings',
            array($this, 'render_settings_page')
        );
    }

    /**
     * افزودن لینک تنظیمات به صفحه افزونه‌ها
     */
    public function plugin_action_links($links) {
        $settings_link = '<a href="' . esc_url(admin_url('options-general.php?page=copy-kari-settings')) . '">' . __('تنظیمات', 'copy-kari') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    /**
     * دریافت مقدار یک تنظیم
     */
    public function get_option($option_name, $default = '') {
        return get_option($option_name, $default);
    }

    /**
     * دریافت فونت‌های سفارشی المنتور
     */
    public function get_elementor_fonts() {
        $fonts = array();
        
        if (class_exists('\Elementor\Plugin')) {
            $elementor_fonts = get_option('elementor_custom_fonts', array());
            
            if (is_array($elementor_fonts)) {
                foreach ($elementor_fonts as $font_data) {
                    if (isset($font_data['font_face']) && !empty($font_data['title'])) {
                        $font_name = $font_data['title'];
                        $fonts[$font_name] = $font_data['font_face'];
                    }
                }
            }
        }
        
        return $fonts;
    }

    /**
     * نمایش صفحه تنظیمات - با فراخوانی فایل‌های جدید
     */
    public function render_settings_page() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('شما دسترسی لازم برای مشاهده این صفحه را ندارید.', 'copy-kari'));
        }
        
        // بررسی وجود فایل‌های جدید
        $file1 = COPY_KARI_PATH . 'includes/settings-page1-3.php';
        $file2 = COPY_KARI_PATH . 'includes/settings-page4-8.php';
        
        if (!file_exists($file1) || !file_exists($file2)) {
            echo '<div class="notice notice-error"><p>';
            echo esc_html__('خطا: فایل‌های تنظیمات یافت نشد. لطفاً افزونه را مجدداً نصب کنید.', 'copy-kari');
            echo '</p></div>';
            return;
        }
        
        ?>
        <div class="wrap copy-kari">
            <h1><?php echo esc_html__('تنظیمات افزونه کپی کاری', 'copy-kari'); ?></h1>
            
            <h2 class="nav-tab-wrapper copy-kari-nav-tabs">
                <a href="#tab-1" class="nav-tab nav-tab-active"><?php esc_html_e('تنظیمات استایل کپی کاری', 'copy-kari'); ?></a>
                <a href="#tab-2" class="nav-tab"><?php esc_html_e('ساخت شورت‌کد کپی کاری', 'copy-kari'); ?></a>
                <a href="#tab-3" class="nav-tab"><?php esc_html_e('مدیریت شورت‌کد کپی کاری', 'copy-kari'); ?></a>
                <a href="#tab-4" class="nav-tab"><?php esc_html_e('ساخت باکس سفارشی', 'copy-kari'); ?></a>
                <a href="#tab-5" class="nav-tab"><?php esc_html_e('مدیریت شورت‌کد باکس', 'copy-kari'); ?></a>
                <a href="#tab-6" class="nav-tab"><?php esc_html_e('باکس ووکامرسی', 'copy-kari'); ?></a>
                <a href="#tab-7" class="nav-tab"><?php esc_html_e('مدیریت Import/Export', 'copy-kari'); ?></a>
                <a href="#tab-8" class="nav-tab"><?php esc_html_e('راهنما', 'copy-kari'); ?></a>
            </h2>

            <?php 
            // فراخوانی تب‌های 1 تا 3
            require_once $file1;
            
            // فراخوانی تب‌های 4 تا 8
            require_once $file2;
            ?>
        </div>
        <?php
    }
}