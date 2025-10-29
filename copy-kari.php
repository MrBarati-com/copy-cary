<?php
/**
 * Plugin Name:       کپی کاری
 * Description:       افزونه‌ای برای نوشتن کدها و حروف فارسی در ویرایشگرهای مختلف با استفاده از شورتکد با استایل سازی شخصی، ادغام شده با قابلیت ساخت باکس‌های محتوایی جذاب.
 * Version:           4.4.0
 * Author:            مهندس براتی
 * Author URI:        https://mrbarati.com
 * License:           GPL v2 or later
 * Text Domain:       copy-kari
 * Requires PHP:      7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

define('COPY_KARI_VERSION', '4.4.0');
define('COPY_KARI_PATH', plugin_dir_path(__FILE__));
define('COPY_KARI_URL', plugin_dir_url(__FILE__));

// بارگذاری فایل‌های اصلی به ترتیب صحیح
require_once COPY_KARI_PATH . 'includes/class-database.php';
require_once COPY_KARI_PATH . 'includes/class-admin.php';
require_once COPY_KARI_PATH . 'includes/class-shortcodes.php';
require_once COPY_KARI_PATH . 'includes/class-woocommerce.php';
require_once COPY_KARI_PATH . 'includes/class-plugin.php';
require_once COPY_KARI_PATH . 'includes/update-checker.php';

/**
 * شروع به کار افزونه
 */
function run_copy_kari() {
    new CopyKariPlugin();
    
    // فقط در صورت وجود کلاس CopyKariUpdater
    if (class_exists('CopyKariUpdater')) {
        new CopyKariUpdater();
    }
}
add_action('plugins_loaded', 'run_copy_kari');

register_activation_hook(__FILE__, array('CopyKariPlugin', 'activate'));
register_deactivation_hook(__FILE__, array('CopyKariPlugin', 'deactivate'));