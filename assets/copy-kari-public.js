(function() {
    'use strict';
    
    const data = window.copyKariFrontend || {};
    const i18n = data.i18n || {};

    function copyToClipboard(text, onComplete) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onComplete).catch(err => {
                console.error("Copy failed", err);
                fallbackCopy(text, onComplete);
            });
        } else {
            fallbackCopy(text, onComplete);
        }
    }

    function fallbackCopy(text, onComplete) {
        const el = document.createElement("textarea");
        el.value = text;
        el.setAttribute("readonly", "");
        el.style.position = "absolute";
        el.style.left = "-9999px";
        el.setAttribute("aria-hidden", "true");
        document.body.appendChild(el);
        const selected = document.getSelection().rangeCount > 0 ? document.getSelection().getRangeAt(0) : false;
        el.select();
        el.setSelectionRange(0, 99999);
        try {
            document.execCommand("copy");
            if (onComplete) onComplete();
        } catch (err) {
            console.error("Fallback copy failed", err);
        }
        document.body.removeChild(el);
        if (selected) {
            document.getSelection().removeAllRanges();
            document.getSelection().addRange(selected);
        }
    }

    function showNotification(message) {
        let notification = document.querySelector(".copy-kari-fe-notification");
        if (!notification) {
            notification = document.createElement("div");
            notification.className = "copy-kari-fe-notification";
            notification.setAttribute("role", "status");
            notification.setAttribute("aria-live", "polite");
            notification.style.cssText = "position:fixed; top:20px; right:20px; background-color:#4CAF50; color:white; padding:15px 20px; border-radius:5px; z-index:10000; opacity:0; transition:opacity 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.15);";
            document.body.appendChild(notification);
        }
        notification.textContent = message;
        notification.style.opacity = "1";
        setTimeout(() => { 
            notification.style.opacity = "0"; 
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    function downloadFile(content, filetype) {
        const blob = new Blob([content], { type: "text/plain;charset=utf-8" });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = `code.${filetype}`;
        a.setAttribute("aria-label", "دانلود فایل کد");
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    function handleCopyButton(btn) {
        const content = btn.dataset.content;
        if (!content) return;
        copyToClipboard(content, () => {
            showNotification(i18n.code_copied || "کد کپی شد!");
            const originalText = btn.textContent;
            const originalAriaLabel = btn.getAttribute("aria-label");
            btn.textContent = i18n.copied || "کپی شد!";
            btn.setAttribute("aria-label", "کد با موفقیت کپی شد");
            btn.style.opacity = "0.7";
            btn.focus();
            setTimeout(() => { 
                btn.textContent = originalText;
                btn.setAttribute("aria-label", originalAriaLabel);
                btn.style.opacity = "1";
            }, 2000);
        });
    }

    function handleDownloadButton(btn) {
        const content = btn.dataset.content;
        const filetype = btn.dataset.filetype || "txt";
        if (!content) return;
        downloadFile(content, filetype);
        showNotification(i18n.downloaded || "فایل دانلود شد!");
        btn.style.transform = "scale(0.95)";
        setTimeout(() => { btn.style.transform = "scale(1)"; }, 200);
    }

    function handleMoreButton(btn) {
        const container = btn.closest(".copy-kari-container");
        if (!container) return;
        
        const wrapper = container.querySelector(".copy-kari-content-wrapper");
        const fullContentData = container.querySelector(".copy-kari-full-content-data");
        const moreButtonWrapper = container.querySelector(".copy-kari-more-button-wrapper");
        
        if (!wrapper || !fullContentData || !moreButtonWrapper) return;
        
        const fullContentHtml = fullContentData.innerHTML;
        
        // جایگزین کردن محتوا
        wrapper.innerHTML = fullContentHtml;
        wrapper.setAttribute("aria-expanded", "true");
        
        // Syntax highlighting اگر فعال باشد
        if (typeof hljs !== "undefined") {
            wrapper.querySelectorAll("pre code").forEach(block => {
                hljs.highlightElement(block);
            });
        }
        
        // حذف دکمه نمایش بیشتر
        moreButtonWrapper.style.display = "none";
        moreButtonWrapper.setAttribute("aria-hidden", "true");
        
        // فوکوس روی محتوا
        wrapper.setAttribute("tabindex", "0");
        wrapper.focus();
        
        showNotification(i18n.show_more || "کد کامل نمایش داده شد");
    }

    document.addEventListener("click", function(e) {
        const copyBtn = e.target.closest(".copy-kari-copy-btn");
        if (copyBtn) {
            e.preventDefault();
            handleCopyButton(copyBtn);
            return;
        }
        
        const downloadBtn = e.target.closest(".copy-kari-download-btn");
        if (downloadBtn) {
            e.preventDefault();
            handleDownloadButton(downloadBtn);
            return;
        }
        
        const moreBtn = e.target.closest(".copy-kari-more-btn");
        if (moreBtn) {
            e.preventDefault();
            handleMoreButton(moreBtn);
            return;
        }
    });

    document.addEventListener("keydown", function(e) {
        if (e.key !== "Enter" && e.key !== " ") return;
        
        const target = e.target;
        
        if (target.classList.contains("copy-kari-copy-btn")) {
            e.preventDefault();
            handleCopyButton(target);
            return;
        }
        
        if (target.classList.contains("copy-kari-download-btn")) {
            e.preventDefault();
            handleDownloadButton(target);
            return;
        }
        
        if (target.classList.contains("copy-kari-more-btn")) {
            e.preventDefault();
            handleMoreButton(target);
            return;
        }
        
        if (target.classList.contains("my-boxes-button") && target.tagName === "BUTTON") {
            e.preventDefault();
            target.click();
            return;
        }
        
        if (target.classList.contains("copy-kari-container") && e.ctrlKey && e.key === "c") {
            e.preventDefault();
            const content = target.querySelector(".copy-kari-content");
            if (content) {
                copyToClipboard(content.textContent, () => {
                    showNotification(i18n.code_copied || "کد کپی شد!");
                });
            }
        }
    });

    document.addEventListener("DOMContentLoaded", function() {
        const style = document.createElement('style');
        style.textContent = `
            .copy-kari-copy-btn:focus,
            .copy-kari-download-btn:focus,
            .copy-kari-more-btn:focus,
            .my-boxes-button:focus,
            .copy-kari-container:focus {
                outline: 3px solid #0073aa;
                outline-offset: 2px;
            }
            .copy-kari-copy-btn:focus-visible,
            .copy-kari-download-btn:focus-visible,
            .copy-kari-more-btn:focus-visible,
            .my-boxes-button:focus-visible,
            .copy-kari-container:focus-visible {
                outline: 3px solid #0073aa;
                outline-offset: 2px;
            }
            .copy-kari-copy-btn,
            .copy-kari-download-btn,
            .copy-kari-more-btn,
            .my-boxes-button {
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .copy-kari-copy-btn:hover,
            .copy-kari-download-btn:hover,
            .copy-kari-more-btn:hover,
            .my-boxes-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            }
            .copy-kari-copy-btn:active,
            .copy-kari-download-btn:active,
            .copy-kari-more-btn:active,
            .my-boxes-button:active {
                transform: translateY(0);
            }
            .copy-kari-skip-link {
                position: absolute;
                top: -40px;
                left: 0;
                background: #0073aa;
                color: white;
                padding: 8px 16px;
                text-decoration: none;
                border-radius: 0 0 5px 0;
                z-index: 100;
            }
            .copy-kari-skip-link:focus {
                top: 0;
            }
        `;
        document.head.appendChild(style);
        
        const containers = document.querySelectorAll('.copy-kari-container');
        containers.forEach(container => {
            container.setAttribute('title', 'استفاده از Tab برای حرکت بین دکمه‌ها، Enter یا Space برای انتخاب، Ctrl+C برای کپی سریع');
        });
        
        if (typeof hljs !== "undefined") {
            hljs.highlightAll();
        }
    });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const container = entry.target;
                    container.classList.add('copy-kari-loaded');
                    observer.unobserve(container);
                }
            });
        }, {
            rootMargin: '50px'
        });
        
        document.querySelectorAll('.copy-kari-container, .my-boxes-container').forEach(el => {
            observer.observe(el);
        });
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.style.setProperty('--copy-kari-transition-duration', '0s');
    }

})();