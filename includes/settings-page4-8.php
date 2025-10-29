<?php
if (!defined('ABSPATH')) {
    exit;
}

// دریافت داده‌های باکس از دیتابیس
$box_shortcodes = $this->db->get_all_by_type('box');

// پردازش حذف شورت‌کد باکس
if (isset($_POST['delete_shortcode']) && isset($_POST['_wpnonce'])) {
    $shortcode_id = sanitize_text_field(wp_unslash($_POST['delete_shortcode']));
    $nonce_action = 'copy_kari_delete_shortcode_' . $shortcode_id;
    
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), $nonce_action)) {
        if ($this->db->delete_by_shortcode_id($shortcode_id)) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('شورت‌کد با موفقیت حذف شد!', 'copy-kari') . '</p></div>';
            // رفرش داده‌ها
            $box_shortcodes = $this->db->get_all_by_type('box');
        }
    }
}
?>

<!-- Tab 4: ساخت باکس سفارشی -->
<div id="tab-4" class="tab-content" style="display: none;">
    <h3><?php esc_html_e('ساخت باکس محتوایی سفارشی', 'copy-kari'); ?></h3>
    <p><?php printf(
        esc_html__('تعداد فعلی: %d / %d', 'copy-kari'),
        count($box_shortcodes),
        CopyKariPlugin::MAX_SHORTCODES_BOX
    ); ?></p>
    
    <!-- پریست‌ها -->
    <div class="my-boxes-section">
        <h4><?php esc_html_e('پریست‌های آماده:', 'copy-kari'); ?></h4>
        <button type="button" class="button my-boxes-preset" data-preset="promo"><?php esc_html_e('باکس تبلیغاتی', 'copy-kari'); ?></button>
        <button type="button" class="button my-boxes-preset" data-preset="testimonial"><?php esc_html_e('نظر مشتری', 'copy-kari'); ?></button>
    </div>
    
    <form id="my-boxes-generate-form" method="post">
        <?php wp_nonce_field('my_boxes_generate_shortcode', 'nonce'); ?>
        
        <table class="form-table">
            <tbody>
                <!-- عنوان -->
                <tr>
                    <th scope="row"><label for="my_boxes_title"><?php esc_html_e('عنوان باکس:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="my_boxes_title" name="my_boxes_title" class="regular-text" placeholder="<?php esc_attr_e('عنوان (اختیاری)', 'copy-kari'); ?>" /></td>
                </tr>
                
                <!-- تنظیمات عنوان -->
                <tr>
                    <th scope="row"><?php esc_html_e('تنظیمات عنوان:', 'copy-kari'); ?></th>
                    <td class="copy-kari-setting-row">
                        <div>
                            <label><?php esc_html_e('چینش:', 'copy-kari'); ?></label>
                            <select name="my_boxes_title_alignment">
                                <option value="right"><?php esc_html_e('راست', 'copy-kari'); ?></option>
                                <option value="center"><?php esc_html_e('وسط', 'copy-kari'); ?></option>
                                <option value="left"><?php esc_html_e('چپ', 'copy-kari'); ?></option>
                            </select>
                        </div>
                        <div>
                            <label><input type="checkbox" name="my_boxes_title_bold" value="1" /> <?php esc_html_e('عنوان Bold', 'copy-kari'); ?></label>
                        </div>
                        <div>
                            <label><?php esc_html_e('رنگ:', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_text_color" value="#000000" class="my-boxes-color-picker" />
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('اندازه فونت عنوان:', 'copy-kari'); ?></th>
                    <td class="my-boxes-responsive-field">
                        <div>
                            <label><?php esc_html_e('دسکتاپ:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_title_font_size_desktop" value="24" min="12" max="60" /> px
                        </div>
                        <div>
                            <label><?php esc_html_e('موبایل:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_title_font_size_mobile" value="20" min="12" max="48" /> px
                        </div>
                    </td>
                </tr>
                
                <!-- محتوا -->
                <tr>
                    <th scope="row"><label for="my_boxes_content"><?php esc_html_e('محتوای باکس:', 'copy-kari'); ?></label></th>
                    <td><textarea id="my_boxes_content" name="my_boxes_content" rows="6" class="large-text" placeholder="<?php esc_attr_e('متن محتوای باکس...', 'copy-kari'); ?>"></textarea></td>
                </tr>
                
                <!-- تنظیمات محتوا -->
                <tr>
                    <th scope="row"><?php esc_html_e('تنظیمات محتوا:', 'copy-kari'); ?></th>
                    <td class="copy-kari-setting-row">
                        <div>
                            <label><?php esc_html_e('چینش:', 'copy-kari'); ?></label>
                            <select name="my_boxes_content_alignment">
                                <option value="right"><?php esc_html_e('راست', 'copy-kari'); ?></option>
                                <option value="center"><?php esc_html_e('وسط', 'copy-kari'); ?></option>
                                <option value="left"><?php esc_html_e('چپ', 'copy-kari'); ?></option>
                                <option value="justify"><?php esc_html_e('تراز', 'copy-kari'); ?></option>
                            </select>
                        </div>
                        <div>
                            <label><input type="checkbox" name="my_boxes_content_bold" value="1" /> <?php esc_html_e('محتوا Bold', 'copy-kari'); ?></label>
                        </div>
                        <div>
                            <label><?php esc_html_e('رنگ:', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_content_color" value="#333333" class="my-boxes-color-picker" />
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('اندازه فونت محتوا:', 'copy-kari'); ?></th>
                    <td class="my-boxes-responsive-field">
                        <div>
                            <label><?php esc_html_e('دسکتاپ:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_content_font_size_desktop" value="16" min="10" max="40" /> px
                        </div>
                        <div>
                            <label><?php esc_html_e('موبایل:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_content_font_size_mobile" value="14" min="10" max="32" /> px
                        </div>
                    </td>
                </tr>
                
                <!-- رنگ پس‌زمینه -->
                <tr>
                    <th scope="row"><?php esc_html_e('رنگ پس‌زمینه:', 'copy-kari'); ?></th>
                    <td class="copy-kari-setting-row">
                        <div>
                            <label><?php esc_html_e('رنگ 1:', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_bg_color" value="#ffffff" class="my-boxes-color-picker" />
                        </div>
                        <div>
                            <label><?php esc_html_e('رنگ 2 (گرادیانت):', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_bg_color2" value="" class="my-boxes-color-picker" placeholder="<?php esc_attr_e('خالی = بدون گرادیانت', 'copy-kari'); ?>" />
                        </div>
                        <div>
                            <label><?php esc_html_e('جهت گرادیانت:', 'copy-kari'); ?></label>
                            <select name="my_boxes_gradient_direction">
                                <option value="to right"><?php esc_html_e('چپ به راست', 'copy-kari'); ?></option>
                                <option value="to left"><?php esc_html_e('راست به چپ', 'copy-kari'); ?></option>
                                <option value="to bottom"><?php esc_html_e('بالا به پایین', 'copy-kari'); ?></option>
                                <option value="to top"><?php esc_html_e('پایین به بالا', 'copy-kari'); ?></option>
                            </select>
                        </div>
                    </td>
                </tr>
                
                <!-- ابعاد و فاصله‌ها -->
                <tr>
                    <th scope="row"><?php esc_html_e('گردی باکس:', 'copy-kari'); ?></th>
                    <td><input type="number" name="my_boxes_border_radius" value="8" min="0" max="50" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('Padding (فاصله داخلی):', 'copy-kari'); ?></th>
                    <td class="my-boxes-spacing-grid">
                        <div><label><?php esc_html_e('بالا:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_padding_top" value="20" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('راست:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_padding_right" value="20" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('پایین:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_padding_bottom" value="20" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('چپ:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_padding_left" value="20" min="0" max="100" /> px</div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('Margin (فاصله خارجی):', 'copy-kari'); ?></th>
                    <td class="my-boxes-spacing-grid">
                        <div><label><?php esc_html_e('بالا:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_margin_top" value="10" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('راست:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_margin_right" value="10" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('پایین:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_margin_bottom" value="10" min="0" max="100" /> px</div>
                        <div><label><?php esc_html_e('چپ:', 'copy-kari'); ?></label> <input type="number" name="my_boxes_margin_left" value="10" min="0" max="100" /> px</div>
                    </td>
                </tr>
                
                <!-- تصویر -->
                <tr>
                    <th scope="row"><label for="my_boxes_image_url"><?php esc_html_e('تصویر:', 'copy-kari'); ?></label></th>
                    <td>
                        <input type="url" id="my_boxes_image_url" name="my_boxes_image_url" class="regular-text" placeholder="<?php esc_attr_e('URL تصویر', 'copy-kari'); ?>" />
                        <button type="button" class="button my-boxes-upload-image"><?php esc_html_e('آپلود تصویر', 'copy-kari'); ?></button>
                        <button type="button" class="button my-boxes-remove-image"><?php esc_html_e('حذف', 'copy-kari'); ?></button>
                        <div id="my-boxes-image-preview"></div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('تنظیمات تصویر:', 'copy-kari'); ?></th>
                    <td class="copy-kari-setting-row">
                        <div>
                            <label><?php esc_html_e('موقعیت:', 'copy-kari'); ?></label>
                            <select name="my_boxes_image_position">
                                <option value="below_content"><?php esc_html_e('زیر محتوا', 'copy-kari'); ?></option>
                                <option value="below_button"><?php esc_html_e('زیر دکمه', 'copy-kari'); ?></option>
                            </select>
                        </div>
                        <div>
                            <label><?php esc_html_e('اندازه:', 'copy-kari'); ?></label>
                            <select id="my_boxes_image_size" name="my_boxes_image_size">
                                <option value="original"><?php esc_html_e('اصلی', 'copy-kari'); ?></option>
                                <option value="small"><?php esc_html_e('کوچک (150px)', 'copy-kari'); ?></option>
                                <option value="medium"><?php esc_html_e('متوسط (300px)', 'copy-kari'); ?></option>
                                <option value="large"><?php esc_html_e('بزرگ (500px)', 'copy-kari'); ?></option>
                                <option value="custom"><?php esc_html_e('سفارشی', 'copy-kari'); ?></option>
                            </select>
                        </div>
                        <div id="my-boxes-custom-image-width-field" style="display:none;">
                            <label><?php esc_html_e('عرض سفارشی:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_custom_image_width" value="300" min="50" max="1000" /> px
                        </div>
                        <div>
                            <label><?php esc_html_e('چینش:', 'copy-kari'); ?></label>
                            <select name="my_boxes_image_alignment">
                                <option value="center"><?php esc_html_e('وسط', 'copy-kari'); ?></option>
                                <option value="right"><?php esc_html_e('راست', 'copy-kari'); ?></option>
                                <option value="left"><?php esc_html_e('چپ', 'copy-kari'); ?></option>
                            </select>
                        </div>
                    </td>
                </tr>
                
                <!-- دکمه -->
                <tr>
                    <th scope="row"><label for="my_boxes_button_text"><?php esc_html_e('متن دکمه:', 'copy-kari'); ?></label></th>
                    <td><input type="text" id="my_boxes_button_text" name="my_boxes_button_text" class="regular-text" placeholder="<?php esc_attr_e('متن دکمه (اختیاری)', 'copy-kari'); ?>" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="my_boxes_button_url"><?php esc_html_e('لینک دکمه:', 'copy-kari'); ?></label></th>
                    <td>
                        <input type="url" id="my_boxes_button_url" name="my_boxes_button_url" class="regular-text" placeholder="<?php esc_attr_e('https://example.com', 'copy-kari'); ?>" />
                        <label><input type="checkbox" name="my_boxes_button_nofollow" value="1" /> <?php esc_html_e('افزودن rel="nofollow"', 'copy-kari'); ?></label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('تنظیمات دکمه:', 'copy-kari'); ?></th>
                    <td class="copy-kari-setting-row">
                        <div>
                            <label><?php esc_html_e('چینش:', 'copy-kari'); ?></label>
                            <select name="my_boxes_button_alignment">
                                <option value="right"><?php esc_html_e('راست', 'copy-kari'); ?></option>
                                <option value="center"><?php esc_html_e('وسط', 'copy-kari'); ?></option>
                                <option value="left"><?php esc_html_e('چپ', 'copy-kari'); ?></option>
                                <option value="justify"><?php esc_html_e('تمام عرض', 'copy-kari'); ?></option>
                            </select>
                        </div>
                        <div>
                            <label><?php esc_html_e('رنگ پس‌زمینه:', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_button_bg_color" value="#007cba" class="my-boxes-color-picker" />
                        </div>
                        <div>
                            <label><?php esc_html_e('رنگ متن:', 'copy-kari'); ?></label>
                            <input type="text" name="my_boxes_button_text_color" value="#ffffff" class="my-boxes-color-picker" />
                        </div>
                        <div>
                            <label><?php esc_html_e('گردی:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_button_border_radius" value="8" min="0" max="50" /> px
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('اندازه فونت دکمه:', 'copy-kari'); ?></th>
                    <td class="my-boxes-responsive-field">
                        <div>
                            <label><?php esc_html_e('دسکتاپ:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_button_font_size_desktop" value="15" min="10" max="30" /> px
                        </div>
                        <div>
                            <label><?php esc_html_e('موبایل:', 'copy-kari'); ?></label>
                            <input type="number" name="my_boxes_button_font_size_mobile" value="13" min="10" max="24" /> px
                        </div>
                    </td>
                </tr>
                
                <!-- تنظیمات پیشرفته -->
                <tr>
                    <th scope="row"><?php esc_html_e('ارتفاع باکس:', 'copy-kari'); ?></th>
                    <td><input type="number" name="my_boxes_box_height" value="0" min="0" max="1000" /> px <small><?php esc_html_e('(0 = خودکار)', 'copy-kari'); ?></small></td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('عرض باکس:', 'copy-kari'); ?></th>
                    <td>
                        <select id="my_boxes_box_width" name="my_boxes_box_width">
                            <option value="auto"><?php esc_html_e('خودکار (100%)', 'copy-kari'); ?></option>
                            <option value="custom"><?php esc_html_e('سفارشی', 'copy-kari'); ?></option>
                        </select>
                        <div id="custom-width-field" style="display:none; margin-top:10px;">
                            <input type="number" name="my_boxes_custom_box_width" value="600" min="200" max="1200" /> px
                        </div>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><?php esc_html_e('ارتفاع خط:', 'copy-kari'); ?></th>
                    <td><input type="number" name="my_boxes_line_height" value="24" min="16" max="50" /> px</td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="my_boxes_font_family"><?php esc_html_e('فونت باکس:', 'copy-kari'); ?></label></th>
                    <td>
                        <select id="my_boxes_font_family" name="my_boxes_font_family" class="regular-text">
                            <option value="inherit"><?php esc_html_e('پیش‌فرض', 'copy-kari'); ?></option>
                            <option value="Vazirmatn, sans-serif"><?php esc_html_e('وزیرمتن', 'copy-kari'); ?></option>
                            <?php 
                            $elementor_fonts = $this->get_elementor_fonts();
                            if (!empty($elementor_fonts)) {
                                echo '<optgroup label="' . esc_attr__('فونت سفارشی المنتور', 'copy-kari') . '">';
                                foreach ($elementor_fonts as $font_id => $font_face) {
                                    echo '<option value="' . esc_attr($font_id) . '">' . esc_html($font_id) . '</option>';
                                }
                                echo '</optgroup>';
                            }
                            ?>
                        </select>
                        <p class="description"><?php esc_html_e('برای استفاده از فونت وزیر یا فونت‌های المنتور، مطمئن شوید که فونت در سایت شما بارگذاری شده است.', 'copy-kari'); ?></p>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <p class="submit">
            <button type="button" id="my-boxes-preview-button" class="button button-secondary"><?php esc_html_e('پیش‌نمایش', 'copy-kari'); ?></button>
            <button type="submit" class="button button-primary"><?php esc_html_e('ساخت شورت‌کد', 'copy-kari'); ?></button>
        </p>
    </form>
</div>

<!-- Tab 5: مدیریت شورت‌کد باکس -->
<div id="tab-5" class="tab-content" style="display: none;">
    <h3><?php printf(
        esc_html__('مدیریت شورت‌کدهای موجود باکس (%d / %d)', 'copy-kari'),
        count($box_shortcodes),
        CopyKariPlugin::MAX_SHORTCODES_BOX
    ); ?></h3>
    
    <?php if (empty($box_shortcodes)) : ?>
        <p><?php esc_html_e('هنوز هیچ شورت‌کدی نساخته‌اید.', 'copy-kari'); ?></p>
    <?php else : ?>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th style="width:300px;"><?php esc_html_e('شورت‌کد', 'copy-kari'); ?></th>
                    <th><?php esc_html_e('عنوان', 'copy-kari'); ?></th>
                    <th style="width:120px;"><?php esc_html_e('تاریخ ساخت', 'copy-kari'); ?></th>
                    <th style="width:80px;"><?php esc_html_e('عملیات', 'copy-kari'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($box_shortcodes as $row) : 
                    $data = $row['data'];
                    $id = str_replace('mb_', '', $row['shortcode_id']);
                    $title = !empty($data['title']) ? copy_kari_truncate_text($data['title'], 50) : 'بدون عنوان';
                ?>
                    <tr>
                        <td style="white-space: nowrap;">
                            <code style="display: inline-block; vertical-align: middle;">[my-boxes id="<?php echo esc_attr($id); ?>"]</code>
                            <button class="copy-kari-shortcode-btn button button-small" 
                                    style="display: inline-block; vertical-align: middle; margin: 0 0 0 5px;"
                                    data-shortcode='[my-boxes id="<?php echo esc_attr($id); ?>"]'>
                                <?php esc_html_e('کپی', 'copy-kari'); ?>
                            </button>
                        </td>
                        <td><?php echo esc_html($title); ?></td>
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

<!-- Tab 6: باکس ووکامرسی -->
<div id="tab-6" class="tab-content" style="display: none;">
    <h3><?php esc_html_e('ساخت شورت‌کد باکس ووکامرس', 'copy-kari'); ?></h3>
    <p><?php esc_html_e('از این بخش برای معرفی تکی یا چندتایی محصولات ووکامرس در نوشته‌های خود استفاده کنید.', 'copy-kari'); ?></p>
    <p><?php esc_html_e('این شورت‌کد محصولات را با استایل از پیش آماده شده نمایش می‌دهد. فقط به صفحه محصولات بروید، محصول موردنظر را پیدا کنید (اما باز نکنید)، از بخش شناسه محصول عدد چند رقمی را کپی و در فیلد پایین Paste کنید.', 'copy-kari'); ?></p>
    
    <?php if (!class_exists('WooCommerce')) : ?>
        <div class="notice notice-warning inline">
            <p style="color: #c92c2c; font-weight: bold;"><?php esc_html_e('توجه: برای عملکرد صحیح این بخش، نصب و فعال بودن افزونه "ووکامرس" الزامی است.', 'copy-kari'); ?></p>
        </div>
    <?php endif; ?>
    
    <table class="form-table">
        <tbody>
            <tr>
                <th scope="row"><label for="mrbarati_wc_product_ids"><?php esc_html_e('شناسه محصول(ها):', 'copy-kari'); ?></label></th>
                <td>
                    <input type="text" id="mrbarati_wc_product_ids" class="regular-text" placeholder="<?php esc_attr_e('مثال: 123 یا 123,456,789', 'copy-kari'); ?>">
                    <p class="description"><?php esc_html_e('شناسه محصول یا شناسه‌های محصولات را با کاما (,) از هم جدا کنید.', 'copy-kari'); ?></p>
                </td>
            </tr>
        </tbody>
    </table>
    
    <p class="submit">
        <button type="button" id="mrbarati_generate_wc_shortcode_btn" class="button button-primary"><?php esc_html_e('ساخت شورت‌کد', 'copy-kari'); ?></button>
    </p>
</div>

<!-- Tab 7: Import/Export -->
<div id="tab-7" class="tab-content" style="display: none;">
    <div class="copy-kari-import-export-section">
        <h3><?php esc_html_e('مدیریت Import/Export شورت‌کدها', 'copy-kari'); ?></h3>
        <p><?php esc_html_e('با استفاده از این بخش می‌توانید تمام شورت‌کدهای کپی کاری و باکس را به صورت فایل JSON دانلود کنید یا از فایل قبلی وارد کنید.', 'copy-kari'); ?></p>
        
        <div class="copy-kari-import-export-buttons">
            <button id="copy-kari-export-btn" class="copy-kari-ie-button export"><?php esc_html_e('Export (دانلود)', 'copy-kari'); ?></button>
            <button id="copy-kari-import-btn" class="copy-kari-ie-button import"><?php esc_html_e('Import (آپلود)', 'copy-kari'); ?></button>
            <input type="file" id="copy-kari-import-file" accept=".json" style="display: none;" />
        </div>
        
        <div id="copy-kari-import-status"></div>
    </div>
</div>

<!-- Tab 8: راهنما -->
<div id="tab-8" class="tab-content" style="display: none;">
    <div class="copy-kari-help">
        <div class="copy-kari-help-buttons">
            <a href="https://mrbarati.com/forms/" target="_blank" class="button-primary"><?php esc_html_e('پشتیبانی افزونه', 'copy-kari'); ?></a>
            <a href="https://aparat.com/" target="_blank" class="button-secondary"><?php esc_html_e('آموزش افزونه', 'copy-kari'); ?></a>
        </div>
        
        <h3><?php esc_html_e('راهنمای استفاده از افزونه', 'copy-kari'); ?></h3>
        
        <p><?php esc_html_e('این افزونه ترکیبی از دو قابلیت قدرتمند است:', 'copy-kari'); ?></p>
        <ul style="list-style: disc; margin-right: 20px;">
            <li><?php esc_html_e('کپی کاری: برای نمایش و کپی کردن کدهای برنامه‌نویسی با قابلیت Syntax Highlighting', 'copy-kari'); ?></li>
            <li><?php esc_html_e('باکس ساز: برای ساخت باکس‌های محتوایی جذاب و سفارشی', 'copy-kari'); ?></li>
        </ul>
        
        <h4><?php esc_html_e('نحوه استفاده:', 'copy-kari'); ?></h4>
        <ol style="list-style: decimal; margin-right: 20px;">
            <li><strong><?php esc_html_e('تب اول:', 'copy-kari'); ?></strong> <?php esc_html_e('تنظیمات ظاهری کپی کاری را تنظیم کنید (رنگ دکمه‌ها، فونت، اندازه و...)', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب دوم:', 'copy-kari'); ?></strong> <?php esc_html_e('شورت‌کد جدید کپی کاری بسازید', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب سوم:', 'copy-kari'); ?></strong> <?php esc_html_e('شورت‌کدهای ساخته شده را مدیریت کنید (مشاهده، کپی، حذف)', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب چهارم:', 'copy-kari'); ?></strong> <?php esc_html_e('باکس محتوایی سفارشی بسازید با امکانات کامل', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب پنجم:', 'copy-kari'); ?></strong> <?php esc_html_e('باکس‌های ساخته شده را مدیریت کنید', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب ششم:', 'copy-kari'); ?></strong> <?php esc_html_e('شورت‌کد معرفی محصولات ووکامرس بسازید', 'copy-kari'); ?></li>
            <li><strong><?php esc_html_e('تب هفتم:', 'copy-kari'); ?></strong> <?php esc_html_e('پشتیبان‌گیری (Export) یا بازگردانی (Import) تمام شورت‌کدها', 'copy-kari'); ?></li>
        </ol>
        
        <h4><?php esc_html_e('نکات مهم:', 'copy-kari'); ?></h4>
        <ul style="list-style: disc; margin-right: 20px;">
            <li><?php printf(
                esc_html__('حداکثر تعداد شورت‌کد کپی کاری: %d عدد', 'copy-kari'),
                CopyKariPlugin::MAX_SHORTCODES_COPY
            ); ?></li>
            <li><?php printf(
                esc_html__('حداکثر تعداد شورت‌کد باکس: %d عدد', 'copy-kari'),
                CopyKariPlugin::MAX_SHORTCODES_BOX
            ); ?></li>
            <li><?php esc_html_e('برای استفاده از فونت وزیرمتن، آن را از تب اول فعال کنید', 'copy-kari'); ?></li>
            <li><?php esc_html_e('شورت‌کدها را در هر جای سایت (نوشته، برگه، ویجت) می‌توانید استفاده کنید', 'copy-kari'); ?></li>
            <li><?php esc_html_e('از قابلیت پیش‌نمایش برای مشاهده باکس‌ها قبل از ذخیره استفاده کنید', 'copy-kari'); ?></li>
            <li><?php esc_html_e('تمام داده‌ها در دیتابیس سایت شما ذخیره می‌شوند', 'copy-kari'); ?></li>
        </ul>
        
        <h4><?php esc_html_e('مثال شورت‌کد:', 'copy-kari'); ?></h4>
        <pre style="background: #f5f5f5; padding: 15px; border-radius: 5px; direction: ltr; text-align: left;">
[copy_kari id="1"]
[my-boxes id="1"]
[MrBarati_product_box id="123,456"]
        </pre>
        
        <h4><?php esc_html_e('پشتیبانی:', 'copy-kari'); ?></h4>
        <p><?php esc_html_e('در صورت بروز مشکل یا نیاز به راهنمایی، از دکمه "پشتیبانی افزونه" در بالای صفحه استفاده کنید.', 'copy-kari'); ?></p>
    </div>
</div>