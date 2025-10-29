<?php
if (!defined('ABSPATH')) {
    exit;
}

class CopyKariDatabase {

    private $table_name;

    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'copy_kari_shortcodes';
    }

    /**
     * ایجاد جدول در فعال‌سازی افزونه
     */
    public function create_table() {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        $sql = "CREATE TABLE {$this->table_name} (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            shortcode_id varchar(50) NOT NULL,
            type enum('copy','box') NOT NULL,
            data longtext NOT NULL,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY shortcode_id (shortcode_id),
            KEY type (type),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }

    /**
     * درج شورت‌کد جدید (جدیدترین در بالا)
     * @param string $type 'copy' یا 'box'
     * @param array $data داده‌ها به صورت associative array
     * @return string|false shortcode_id یا false در خطا
     */
    public function insert_shortcode($type, $data) {
        global $wpdb;

        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE type = %s",
            $type
        ));
        
        $next_id = intval($count) + 1;
        $shortcode_id = ($type === 'copy' ? 'ck_' : 'mb_') . $next_id;

        $result = $wpdb->insert(
            $this->table_name,
            array(
                'shortcode_id' => $shortcode_id,
                'type' => $type,
                'data' => wp_json_encode($data),
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s')
        );

        return $result !== false ? $shortcode_id : false;
    }

    /**
     * دریافت تمام شورت‌کدها بر اساس type، مرتب‌شده DESC (جدیدترین اول)
     * @param string $type
     * @return array
     */
    public function get_all_by_type($type) {
        global $wpdb;
        
        $results = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE type = %s ORDER BY created_at DESC",
            $type
        ), ARRAY_A);

        if (!$results) {
            return array();
        }

        foreach ($results as &$row) {
            $row['data'] = json_decode($row['data'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $row['data'] = array();
            }
        }

        return $results;
    }

    /**
     * دریافت شورت‌کد بر اساس ID
     * @param string $shortcode_id
     * @return array|false
     */
    public function get_by_shortcode_id($shortcode_id) {
        global $wpdb;
        
        $row = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE shortcode_id = %s",
            $shortcode_id
        ), ARRAY_A);

        if (!$row) {
            return false;
        }

        $row['data'] = json_decode($row['data'], true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $row['data'] = array();
        }

        return $row;
    }

    /**
     * حذف شورت‌کد
     * @param string $shortcode_id
     * @return bool
     */
    public function delete_by_shortcode_id($shortcode_id) {
        global $wpdb;
        
        $result = $wpdb->delete(
            $this->table_name,
            array('shortcode_id' => $shortcode_id),
            array('%s')
        );

        return $result !== false;
    }

    /**
     * شمارش شورت‌کدها بر اساس type
     * @param string $type
     * @return int
     */
    public function count_by_type($type) {
        global $wpdb;
        
        return intval($wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE type = %s",
            $type
        )));
    }

    /**
     * Export تمام داده‌ها
     * @return array
     */
    public function get_all_for_export() {
        global $wpdb;
        
        $results = $wpdb->get_results("SELECT * FROM {$this->table_name} ORDER BY created_at DESC", ARRAY_A);

        if (!$results) {
            return array(
                'copy_kari' => array(),
                'my_boxes' => array(),
                'version' => COPY_KARI_VERSION,
                'export_date' => current_time('mysql')
            );
        }

        foreach ($results as &$row) {
            $row['data'] = json_decode($row['data'], true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $row['data'] = array();
            }
        }

        $copy = array_filter($results, function($r) { return $r['type'] === 'copy'; });
        $box = array_filter($results, function($r) { return $r['type'] === 'box'; });

        return array(
            'copy_kari' => array_values($copy),
            'my_boxes' => array_values($box),
            'version' => COPY_KARI_VERSION,
            'export_date' => current_time('mysql')
        );
    }

    /**
     * بررسی وجود جدول
     * @return bool
     */
    public function table_exists() {
        global $wpdb;
        
        $table = $wpdb->get_var("SHOW TABLES LIKE '{$this->table_name}'");
        return $table === $this->table_name;
    }
}