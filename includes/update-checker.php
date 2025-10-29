<?php
if (!defined('ABSPATH')) {
    exit;
}

class CopyKariUpdater {
    
    private $update_api;
    private $plugin_slug;
    private $plugin_version;
    private $plugin_file;

    public function __construct() {
        $this->update_api = 'https://mrbarati.com/wp-content/update-copy-kari-a4A5/update.json';
        $this->plugin_file = 'copy-kari/copy-kari.php';
        $this->plugin_slug = 'copy-kari';
        $this->plugin_version = COPY_KARI_VERSION;

        add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_updates'));
        add_filter('plugins_api', array($this, 'plugin_update_details'), 10, 3);
        add_filter('plugin_row_meta', array($this, 'add_plugin_meta_links'), 10, 2);
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_ajax_copy_kari_check_update', array($this, 'handle_manual_update_check'));
        add_action('upgrader_process_complete', array($this, 'post_update_cleanup'), 10, 2);
        add_action('admin_init', array($this, 'failsafe_transient_cleanup'));
    }
    
    /**
     * پاکسازی خودکار transient در صورت نسخه جدیدتر
     */
    public function failsafe_transient_cleanup() {
        $transient = get_site_transient('update_plugins');
        
        if (isset($transient->response[$this->plugin_file])) {
            $new_version = $transient->response[$this->plugin_file]->new_version;
            
            if (version_compare($this->plugin_version, $new_version, '>=')) {
                unset($transient->response[$this->plugin_file]);
                set_site_transient('update_plugins', $transient);
            }
        }
    }

    /**
     * افزودن لینک بررسی بروزرسانی
     */
    public function add_plugin_meta_links($links, $file) {
        if ($file === $this->plugin_file) {
            $update_link = '<a href="#" id="copy-kari-check-update" style="color:#c0392b; font-weight: normal;">' . esc_html__('بررسی بروزرسانی', 'copy-kari') . '</a>';
            $links[] = $update_link;
        }
        return $links;
    }
    
    /**
     * بارگذاری اسکریپت در صفحه افزونه‌ها
     */
    public function enqueue_assets($hook) {
        if ('plugins.php' !== $hook) {
            return;
        }
        add_action('admin_footer-plugins.php', array($this, 'print_ajax_script'));
    }

    /**
     * چاپ کد JavaScript برای بررسی بروزرسانی
     */
    public function print_ajax_script() {
        $nonce = wp_create_nonce('copy_kari_update_nonce');
        ?>
        <div id="copy-kari-toast" style="display:none; position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); background-color: #333; color: white; padding: 16px 24px; border-radius: 6px; z-index: 10000; box-shadow: 0 5px 15px rgba(0,0,0,0.2);"></div>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            $('#copy-kari-check-update').on('click', function(e) {
                e.preventDefault();
                var button = $(this);
                var originalText = button.html();
                var toast = $('#copy-kari-toast');
                
                button.html('در حال بررسی... <span class="spinner is-active" style="display: inline-block; vertical-align: middle; float: none; margin: 0;"></span>');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'copy_kari_check_update',
                        _ajax_nonce: '<?php echo esc_js($nonce); ?>'
                    },
                    success: function(response) {
                        if (response.success) {
                            toast.css('background-color', '#27ae60').text(response.data.message).fadeIn();
                            setTimeout(function() {
                                window.location.reload();
                            }, 2500);
                        } else {
                            toast.css('background-color', '#c0392b').text(response.data.message).fadeIn();
                            button.html(originalText);
                        }
                    },
                    error: function() {
                        toast.css('background-color', '#c0392b').text('خطا در برقراری ارتباط با سرور.').fadeIn();
                        button.html(originalText);
                    },
                    complete: function() {
                        setTimeout(function() {
                            toast.fadeOut();
                        }, 4000);
                    }
                });
            });
        });
        </script>
        <?php
    }

    /**
     * مدیریت درخواست AJAX بررسی بروزرسانی
     */
    public function handle_manual_update_check() {
        check_ajax_referer('copy_kari_update_nonce', '_ajax_nonce');
        
        delete_site_transient('update_plugins');
        delete_transient('copy_kari_update_info_' . $this->plugin_slug);
        
        wp_update_plugins();
        
        $update_data = get_site_transient('update_plugins');
        
        if (isset($update_data->response[$this->plugin_file])) {
            wp_send_json_success(array(
                'message' => 'نسخه جدید یافت شد. صفحه در حال بارگذاری مجدد است.'
            ));
        } else {
            wp_send_json_success(array(
                'message' => 'شما از آخرین نسخه استفاده می‌کنید.'
            ));
        }
    }

    /**
     * دریافت اطلاعات از سرور بروزرسانی
     */
    private function get_remote_info() {
        $transient_key = 'copy_kari_update_info_' . $this->plugin_slug;
        $remote_info = get_transient($transient_key);
        
        if (false === $remote_info) {
            $response = wp_remote_get($this->update_api, array(
                'timeout' => 20,
                'sslverify' => false
            ));
            
            if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
                return null;
            }
            
            $remote_info = json_decode(wp_remote_retrieve_body($response));
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return null;
            }
            
            set_transient($transient_key, $remote_info, 1 * HOUR_IN_SECONDS);
        }
        
        return $remote_info;
    }

    /**
     * بررسی وجود بروزرسانی
     */
    public function check_for_updates($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }
        
        $remote_info = $this->get_remote_info();
        
        if ($remote_info && isset($remote_info->version) && version_compare($remote_info->version, $this->plugin_version, '>')) {
            $plugin_data = array(
                'slug' => $this->plugin_slug,
                'plugin' => $this->plugin_file,
                'new_version' => $remote_info->version,
                'url' => isset($remote_info->homepage) ? $remote_info->homepage : '',
                'package' => isset($remote_info->download_link) ? $remote_info->download_link : '',
                'tested' => isset($remote_info->tested) ? $remote_info->tested : '',
                'requires_php' => isset($remote_info->requires_php) ? $remote_info->requires_php : '7.4',
            );
            
            $transient->response[$this->plugin_file] = (object) $plugin_data;
        }
        
        return $transient;
    }

    /**
     * نمایش جزئیات بروزرسانی
     */
    public function plugin_update_details($result, $action, $args) {
        if ($action !== 'plugin_information') {
            return $result;
        }
        
        if (!isset($args->slug) || $args->slug !== $this->plugin_slug) {
            return $result;
        }
        
        $remote_info = $this->get_remote_info();
        
        if (!$remote_info) {
            return $result;
        }
        
        $plugin_info = array(
            'name' => isset($remote_info->name) ? $remote_info->name : 'کپی کاری',
            'slug' => $this->plugin_slug,
            'version' => isset($remote_info->version) ? $remote_info->version : $this->plugin_version,
            'author' => isset($remote_info->author) ? $remote_info->author : 'مهندس براتی',
            'homepage' => isset($remote_info->homepage) ? $remote_info->homepage : '',
            'download_link' => isset($remote_info->download_link) ? $remote_info->download_link : '',
            'sections' => array(
                'description' => isset($remote_info->sections->description) ? $remote_info->sections->description : '',
                'changelog' => isset($remote_info->sections->changelog) ? $remote_info->sections->changelog : ''
            ),
        );
        
        return (object) $plugin_info;
    }

    /**
     * پاکسازی پس از بروزرسانی
     */
    public function post_update_cleanup($upgrader_object, $options) {
        if ($options['action'] !== 'update' || $options['type'] !== 'plugin') {
            return;
        }
        
        if (!isset($options['plugins']) || !in_array($this->plugin_file, $options['plugins'])) {
            return;
        }
        
        delete_site_transient('update_plugins');
        delete_transient('copy_kari_update_info_' . $this->plugin_slug);
    }
}