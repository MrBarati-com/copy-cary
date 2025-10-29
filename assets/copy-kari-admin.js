jQuery(document).ready(function($) {
    const i18n = copyKariData.i18n;
    
    const loadingOverlay = $('<div id="copy-kari-loading-overlay"></div>');
    $('body').append(loadingOverlay);
    const showLoader = () => loadingOverlay.show();
    const hideLoader = () => loadingOverlay.hide();

    // Tab Navigation
    $('.copy-kari .nav-tab').on('click', function(e) {
        e.preventDefault();
        const tabId = $(this).attr('href');
        $('.copy-kari .nav-tab').removeClass('nav-tab-active');
        $('.copy-kari .tab-content').hide();
        $(this).addClass('nav-tab-active');
        $(tabId).show();
        window.location.hash = tabId;
    });

    // Load tab from hash
    if (window.location.hash) {
        $('.copy-kari .nav-tab[href="' + window.location.hash + '"]').click();
    }

    // Color pickers
    $('.copy-kari-color-picker, .my-boxes-color-picker').wpColorPicker();

    // Line numbers toggle
    const enableLineNumbers = $('#copy_kari_enable_line_numbers');
    const colorLabel = $('#copy_kari_line_number_color_label');
    function toggleColorPicker() {
        colorLabel.css('opacity', enableLineNumbers.val() === 'on' ? '1' : '0.5');
        $('#copy_kari_line_number_color').prop('disabled', enableLineNumbers.val() === 'off');
    }
    toggleColorPicker();
    enableLineNumbers.on('change', toggleColorPicker);

    // Shortcode popup box
    const shortcodeBox = $('<div id="copy-kari-shortcode-box" class="copy-kari-shortcode-box"><h3>شورت‌کد ساخته شد</h3><code id="copy-kari-shortcode-text"></code><div class="copy-kari-shortcode-buttons"><button id="copy-kari-copy-shortcode-btn" class="button button-primary">کپی کردن</button><button id="copy-kari-close-shortcode-box" class="button button-secondary">بستن</button></div></div>');
    $('body').append(shortcodeBox);
    
    let hideTimeout;
    function showShortcodeBox(shortcode) {
        shortcodeBox.find('#copy-kari-shortcode-text').text(shortcode);
        shortcodeBox.fadeIn(200);
        clearTimeout(hideTimeout);
        hideTimeout = setTimeout(() => shortcodeBox.fadeOut(200), 10000);
    }
    
    shortcodeBox.on('click', '#copy-kari-copy-shortcode-btn', () => copyToClipboard($('#copy-kari-shortcode-text').text(), i18n.shortcode_copied));
    shortcodeBox.on('click', '#copy-kari-close-shortcode-box', () => { clearTimeout(hideTimeout); shortcodeBox.fadeOut(200); });

    // Text direction toggle for textarea
    $('input[name="copy_kari_text_direction"]').on('change', function() {
        const isRtl = $(this).val() === 'rtl';
        $('textarea[name="copy_kari_custom_content"]').css({ direction: isRtl ? 'rtl' : 'ltr', textAlign: isRtl ? 'right' : 'left' });
    }).trigger('change');

    // Generate Copy Kari Shortcode
    $('#copy-kari-generate-form').on('submit', function(e) {
        e.preventDefault();
        
        const content = $('textarea[name="copy_kari_custom_content"]').val().trim();
        if (!content) {
            showToast('لطفاً محتوایی برای شورت‌کد وارد کنید.', 'error');
            return;
        }
        
        showLoader();
        const formData = new FormData(this);
        formData.append('action', 'copy_kari_generate_shortcode');
        
        if (e.originalEvent.submitter && e.originalEvent.submitter.id === 'generate-shortcode-no-copy-btn') {
            formData.append('no_copy_download', '1');
        }
        
        $.ajax({ 
            url: copyKariData.ajax_url, 
            type: 'POST', 
            data: formData, 
            processData: false, 
            contentType: false,
            success: function(data) {
                if (data.success) { 
                    showShortcodeBox(data.data.shortcode);
                    showToast('شورت‌کد با موفقیت ساخته شد!', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else { 
                    showToast(data.data.message || i18n.generic_error, 'error');
                }
            },
            error: function() {
                showToast(i18n.generic_error, 'error');
            },
            complete: function() {
                hideLoader();
            }
        });
    });
    
    // WooCommerce Box Generator
    $('#mrbarati_generate_wc_shortcode_btn').on('click', function(e) {
        e.preventDefault();
        const ids = $('#mrbarati_wc_product_ids').val().trim();
        if (!ids) {
            showToast('لطفاً حداقل یک شناسه محصول وارد کنید.', 'error');
            return;
        }
        const shortcode = `[MrBarati_product_box id="${ids}"]`;
        showShortcodeBox(shortcode);
    });

    // Presets for My Boxes
    var presets = {
        promo: { title: 'پیشنهاد ویژه!', content: 'فقط امروز! ۵۰٪ تخفیف روی تمام محصولات. این فرصت را از دست ندهید.', bg_color: '#f3e5f5', bg_color2: '#e1bee7', gradient_direction: 'to right', text_color: '#333333', content_color: '#7b1fa2', button_text: 'خرید کنید', button_bg_color: '#e91e63', button_text_color: '#ffffff', border_radius: 12 },
        testimonial: { title: 'نظر مشتری', content: '"این محصول واقعاً عالی است! کیفیت بالا و خدمات فوق‌العاده. به همه توصیه می‌کنم." - احمد محمدی', bg_color: '#fafafa', bg_color2: '', gradient_direction: 'to bottom', text_color: '#424242', content_color: '#555555', button_text: 'نظرات بیشتر', button_bg_color: '#607d8b', button_text_color: '#ffffff', border_radius: 15 }
    };

    $('.my-boxes-preset').click(function() {
        var preset = presets[$(this).data('preset')];
        if (preset) {
            $('#my-boxes_title').val(preset.title);
            $('#my-boxes_content').val(preset.content);
            $('#my-boxes_bg_color').wpColorPicker('color', preset.bg_color);
            $('#my-boxes_bg_color2').wpColorPicker('color', preset.bg_color2);
            $('#my-boxes_gradient_direction').val(preset.gradient_direction);
            $('#my-boxes_text_color').wpColorPicker('color', preset.text_color);
            $('#my-boxes_content_color').wpColorPicker('color', preset.content_color);
            $('#my-boxes_button_text').val(preset.button_text);
            $('#my-boxes_button_bg_color').wpColorPicker('color', preset.button_bg_color);
            $('#my-boxes_button_text_color').wpColorPicker('color', preset.button_text_color);
            $('#my-boxes_border_radius').val(preset.border_radius);
        }
    });

    // Image uploader
    var mediaUploader;
    $('.my-boxes-upload-image').click(function(e) {
        e.preventDefault();
        if (mediaUploader) { mediaUploader.open(); return; }
        mediaUploader = wp.media({ title: 'انتخاب تصویر', button: { text: 'انتخاب' }, multiple: false });
        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#my-boxes_image_url').val(attachment.url);
            $('#my-boxes-image-preview').html('<img src="' + attachment.url + '" style="max-width: 150px; height: auto; margin-top: 10px; border-radius: 4px; border: 1px solid #ddd;" />');
        });
        mediaUploader.open();
    });

    $('.my-boxes-remove-image').click(function(e) {
        e.preventDefault();
        $('#my-boxes_image_url').val('');
        $('#my-boxes-image-preview').html('');
    });
    
    // Conditional fields
    $('#my-boxes_image_size').change(() => $('#my-boxes-custom-image-width-field').toggle($('#my-boxes_image_size').val() === 'custom')).change();
    $('#my-boxes_box_width').change(() => $('#custom-width-field').toggle($('#my-boxes_box_width').val() === 'custom')).change();
    
    // Generate My Boxes Shortcode
    $('#my-boxes-generate-form').submit(function(e) {
        e.preventDefault();
        showLoader();
        
        var formData = $(this).serialize() + '&action=my_boxes_generate_shortcode';
        
        $.ajax({
            url: copyKariData.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    showShortcodeBox(response.data.shortcode);
                    showToast('شورت‌کد باکس با موفقیت ساخته شد!', 'success');
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showToast('خطا در ساخت شورت‌کد: ' + (response.data.message || 'خطای نامشخص'), 'error');
                }
            },
            error: function() {
                showToast('خطا در ارتباط با سرور.', 'error');
            },
            complete: function() {
                hideLoader();
            }
        });
    });

    // Preview Modal
    const previewModal = $('<div id="my-boxes-preview-modal"><div id="my-boxes-preview-modal-content"><span class="my-boxes-preview-close">&times;</span><h2>پیش‌نمایش باکس</h2><div class="my-boxes-preview-section"><h4>نمایش در دسکتاپ</h4><div class="my-boxes-preview-desktop-view" id="my-boxes-preview-desktop"></div></div><div class="my-boxes-preview-section"><h4>نمایش در موبایل</h4><div class="my-boxes-preview-mobile-view"><div id="my-boxes-preview-mobile"></div></div></div></div></div>');
    $('body').append(previewModal);
    
    $('#my-boxes-preview-button').click(function() {
        showLoader();
        $.post(copyKariData.ajax_url, {
            action: 'my_boxes_preview_shortcode',
            nonce: $('#my-boxes-generate-form input[name="nonce"]').val(),
            form_data: $('#my-boxes-generate-form').serialize()
        }).done(response => {
            if (response.success) {
                previewModal.find('#my-boxes-preview-desktop').html(response.data.desktop);
                previewModal.find('#my-boxes-preview-mobile').html(response.data.mobile);
                previewModal.show();
            } else { 
                showToast('خطا در دریافت پیش‌نمایش: ' + (response.data.message || 'خطای نامشخص'), 'error');
            }
        }).fail(() => showToast('خطا در ارتباط با سرور', 'error')).always(hideLoader);
    });
    
    previewModal.on('click', '.my-boxes-preview-close', () => previewModal.hide());
    $(window).click(e => { if ($(e.target).is(previewModal)) previewModal.hide(); });

    // Export functionality
    $('#copy-kari-export-btn').on('click', function() {
        showLoader();
        $.post(copyKariData.ajax_url, { 
            action: 'copy_kari_export_all', 
            _wpnonce: copyKariData.export_nonce 
        })
        .done(function(data) {
            if (data.success) {
                const blob = new Blob([JSON.stringify(data.data, null, 2)], { type: 'application/json' });
                const a = document.createElement('a');
                a.href = URL.createObjectURL(blob);
                a.download = `copy-kari-all-shortcodes-${new Date().toISOString().split('T')[0]}.json`;
                document.body.appendChild(a); 
                a.click(); 
                document.body.removeChild(a);
                URL.revokeObjectURL(a.href);
                showToast(i18n.export_success, 'success');
            } else { 
                showToast(`${i18n.export_error} ${data.data.message}`, 'error');
            }
        })
        .fail(() => showToast(i18n.export_generic_error, 'error'))
        .always(hideLoader);
    });

    // Import functionality
    $('#copy-kari-import-btn').on('click', () => $('#copy-kari-import-file').click());
    
    $('#copy-kari-import-file').on('change', function(e) {
        const file = e.target.files[0]; 
        if (!file || file.type !== 'application/json') { 
            showToast(i18n.import_select_json, 'error');
            return; 
        }
        
        const reader = new FileReader();
        reader.onload = function(event) {
            try {
                JSON.parse(event.target.result);
                showLoader();
                
                $.post(copyKariData.ajax_url, { 
                    action: 'copy_kari_import_all', 
                    _wpnonce: copyKariData.import_nonce, 
                    import_data: event.target.result 
                })
                .done(result => {
                    if (result.success) { 
                        showToast(result.data.message, 'success');
                        setTimeout(() => location.reload(), 2000);
                    } else { 
                        showToast(`${i18n.import_error} ${result.data.message}`, 'error');
                    }
                })
                .fail(() => showToast(i18n.import_generic_error, 'error'))
                .always(hideLoader);
            } catch (err) { 
                showToast(i18n.invalid_json, 'error');
            }
        };
        reader.readAsText(file);
        $(this).val('');
    });

    // Copy shortcode to clipboard
    $('.copy-kari-shortcode-btn').on('click', function(e) { 
        e.preventDefault(); 
        copyToClipboard($(this).data('shortcode'), i18n.shortcode_copied);
    });

    // Helper: Copy to clipboard
    function copyToClipboard(text, message) {
        navigator.clipboard.writeText(text).then(() => {
            showToast(message, 'success');
        }).catch(() => {
            const temp = $('<textarea>'); 
            $('body').append(temp);
            temp.val(text).select(); 
            document.execCommand('copy'); 
            temp.remove();
            showToast(message, 'success');
        });
    }

    // Helper: Show toast notification
    function showToast(message, type = 'info') {
        let toast = $('#copy-kari-toast-notification');
        
        if (!toast.length) {
            toast = $('<div id="copy-kari-toast-notification" style="position: fixed; top: 30px; right: 30px; background-color: #333; color: white; padding: 16px 24px; border-radius: 6px; z-index: 10000; box-shadow: 0 5px 15px rgba(0,0,0,0.3); opacity: 0; transition: opacity 0.3s ease; max-width: 400px; word-wrap: break-word;"></div>');
            $('body').append(toast);
        }
        
        const colors = {
            success: '#27ae60',
            error: '#c0392b',
            warning: '#f39c12',
            info: '#3498db'
        };
        
        toast.css('background-color', colors[type] || colors.info)
            .text(message)
            .css('opacity', '1');
        
        setTimeout(() => {
            toast.css('opacity', '0');
        }, 4000);
    }
});