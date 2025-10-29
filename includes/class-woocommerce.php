<?php
if (!defined('ABSPATH')) {
    exit;
}

class CopyKariWooCommerce {

    public function __construct() {
        if (class_exists('WooCommerce')) {
            add_shortcode('MrBarati_product_box', array($this, 'render_woocommerce_product_box'));
            add_action('save_post', array($this, 'clear_woocommerce_product_box_cache'));
            add_action('wp_head', array($this, 'add_woocommerce_product_box_styles'));
        }
    }

    /**
     * رندر شورت کد باکس محصول ووکامرس
     */
    public function render_woocommerce_product_box($atts) {
        $atts = shortcode_atts(array('id' => ''), $atts, 'MrBarati_product_box');

        $ids = array_map('trim', explode(',', $atts['id']));
        
        if (empty($ids) || !function_exists('wc_get_product')) {
            return '';
        }

        $cache_key = 'MrBarati_product_box_' . md5($atts['id']);
        $cached_output = get_transient($cache_key);
        
        if ($cached_output !== false) {
            return $cached_output;
        }

        ob_start();
        echo '<div class="MrBarati-custom-product-box-container">';

        foreach ($ids as $product_id) {
            if (!is_numeric($product_id)) {
                continue;
            }
            
            $product = wc_get_product($product_id);
            
            if (!$product) {
                continue;
            }

            $image_id = $product->get_image_id();
            $image = $image_id ? wp_get_attachment_image_src($image_id, 'medium')[0] : wc_placeholder_img_src('medium');
            $title = $product->get_name();
            $price = $product->get_price_html();
            $link = get_permalink($product_id);
            ?>
            <div class="MrBarati-custom-product-box">
                <div class="MrBarati-cpb-image">
                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>
                <div class="MrBarati-cpb-content">
                    <h3><?php echo esc_html($title); ?></h3>
                    <div class="MrBarati-cpb-price"><?php echo wp_kses_post($price); ?></div>
                    <a href="<?php echo esc_url($link); ?>" target="_blank" class="MrBarati-cpb-button" aria-label="<?php echo esc_attr('مشاهده و خرید ' . $title); ?>">مشاهده و خرید کالا</a>
                </div>
            </div>
            <?php
        }

        echo '</div>';
        $output = ob_get_clean();
        
        set_transient($cache_key, $output, 30 * MINUTE_IN_SECONDS);
        
        return $output;
    }

    /**
     * پاک کردن کش باکس محصول هنگام تغییرات
     */
    public function clear_woocommerce_product_box_cache($post_id) {
        if (get_post_type($post_id) === 'product') {
            global $wpdb;
            $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_MrBarati_product_box_%'");
        }
    }

    /**
     * اضافه کردن استایل های CSS باکس محصول
     */
    public function add_woocommerce_product_box_styles() {
        ?>
        <style>
            .MrBarati-custom-product-box-container { display: flex; flex-direction: column; gap: 20px; margin-bottom: 20px; }
            .MrBarati-custom-product-box { display: flex; border: 1px solid #eee; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); background: #fff; padding: 8px 16px; gap: 24px; }
            .MrBarati-cpb-image { flex: 0 0 20%; max-width: 150px; overflow: hidden; }
            .MrBarati-cpb-image img { width: 100%; height: auto; display: block; }
            .MrBarati-cpb-content { flex: 1; display: flex; flex-direction: column; justify-content: center; }
            .MrBarati-cpb-content h3 { margin: 0 0 10px; font-size: 18px !important; }
            .MrBarati-cpb-price { font-size: 16px; font-weight: 500; margin-bottom: 12px; color: #666; }
            .MrBarati-cpb-price .woocommerce-Price-amount.amount { font-size: 17px; color: #222 !important }
            .MrBarati-cpb-price bdi::after { display: none }
            .MrBarati-cpb-price .sale del, .MrBarati-cpb-price .sale del bdi { font-size: 14px !important; }
            .MrBarati-cpb-price ins bdi { color: #222 !important; font-size: 18px }
            .MrBarati-cpb-price del { opacity: 0.5; }
            .MrBarati-cpb-price ins { text-decoration: none; }
            .MrBarati-cpb-price .woocommerce-Price-currencySymbol { font-size: 14px; opacity: 0.5; display: none }
            .MrBarati-cpb-price .out-of-stock-price-text { font-size: 16px; color: #246BFD; }
            .MrBarati-cpb-button { display: inline-block; background: #ef4056; color: #fff !important; padding: 10px 16px; border-radius: 12px; text-decoration: none; font-size: 16px; transition: all 0.3s ease-in-out; text-align: center }
            .MrBarati-cpb-button:hover { box-shadow: 0 4px 12px #ef405650; }
            @media screen and (max-width: 768px) {
                .MrBarati-cpb-content h3 { font-size: 16px !important; }
                .MrBarati-cpb-price { font-size: 15px !important; }
                .MrBarati-cpb-price .woocommerce-Price-amount.amount { font-size: 16px; }
                .MrBarati-cpb-price .sale del, .MrBarati-cpb-price .sale del bdi { font-size: 13px !important; }
                .MrBarati-cpb-price ins bdi { font-size: 17px; }
                .MrBarati-cpb-price .out-of-stock-price-text { font-size: 15px; }
                .MrBarati-cpb-image { flex: 0 0 30%; max-width: 200px; overflow: hidden; }
            }
        </style>
        <?php
    }
}