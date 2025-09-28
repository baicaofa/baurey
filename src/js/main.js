/**
 * Main JavaScript File
 * 
 * 主题主 JavaScript 文件
 * 包含首页交互功能
 *
 * @package Baurey
 * @since 1.0.0
 */

(function($) {
    'use strict';

    // 文档准备就绪
    $(document).ready(function() {
        
        // 初始化所有功能
        initMobileMenu();
        initNewsletterForm();
        initTestimonialSlider();
        initBackToTop();
        initSmoothScroll();
        
    });

    /**
     * 移动端菜单切换
     */
    function initMobileMenu() {
        $('.mobile-menu-toggle').on('click', function() {
            $('#mobile-menu').toggleClass('active');
            $(this).toggleClass('active');
        });

        // 点击外部关闭菜单
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.mobile-menu, .mobile-menu-toggle').length) {
                $('#mobile-menu').removeClass('active');
                $('.mobile-menu-toggle').removeClass('active');
            }
        });
    }

    /**
     * 邮件订阅表单处理
     */
    function initNewsletterForm() {
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            var $form = $(this);
            var $submitBtn = $form.find('button[type="submit"]');
            var $emailInput = $form.find('input[name="newsletter_email"]');
            var originalText = $submitBtn.text();
            
            // 禁用提交按钮
            $submitBtn.prop('disabled', true).text('Subscribing...');
            
            // 发送 AJAX 请求
            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                success: function(response) {
                    if (response.success) {
                        // 显示成功消息
                        showMessage(response.data.message, 'success');
                        $emailInput.val('');
                    } else {
                        // 显示错误消息
                        showMessage(response.data.message, 'error');
                    }
                },
                error: function() {
                    // 显示错误消息
                    showMessage('Something went wrong. Please try again.', 'error');
                },
                complete: function() {
                    // 恢复提交按钮
                    $submitBtn.prop('disabled', false).text(originalText);
                }
            });
        });
    }

    /**
     * 客户评价轮播
     */
    function initTestimonialSlider() {
        $('.testimonial-dots .dot').on('click', function() {
            var testimonialIndex = $(this).data('testimonial');
            
            // 更新当前评价
            updateCurrentTestimonial(testimonialIndex);
            
            // 更新指示点状态
            $('.testimonial-dots .dot').removeClass('bg-baurey-primary').addClass('bg-gray-300');
            $(this).removeClass('bg-gray-300').addClass('bg-baurey-primary');
        });
    }

    /**
     * 更新当前显示的评价
     */
    function updateCurrentTestimonial(index) {
        // 这里可以通过 AJAX 获取评价数据，或者使用预加载的数据
        // 目前只是更新指示点状态
        console.log('Switching to testimonial:', index);
    }

    /**
     * 返回顶部按钮
     */
    function initBackToTop() {
        var $backToTop = $('#back-to-top');
        
        // 监听滚动事件
        $(window).on('scroll', function() {
            if ($(this).scrollTop() > 300) {
                $backToTop.addClass('visible');
            } else {
                $backToTop.removeClass('visible');
            }
        });
        
        // 点击返回顶部
        $backToTop.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800);
        });
    }

    /**
     * 平滑滚动
     */
    function initSmoothScroll() {
        $('a[href*="#"]:not([href="#"])').on('click', function() {
            if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
                var target = $(this.hash);
                target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
                
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 80
                    }, 800);
                    return false;
                }
            }
        });
    }

    /**
     * 显示消息提示
     */
    function showMessage(message, type) {
        var messageClass = type === 'success' ? 'bg-green-500' : 'bg-red-500';
        var $message = $('<div class="fixed top-4 right-4 z-50 px-6 py-3 rounded-lg text-white ' + messageClass + ' shadow-lg">' + message + '</div>');
        
        $('body').append($message);
        
        // 3秒后自动隐藏
        setTimeout(function() {
            $message.fadeOut(300, function() {
                $(this).remove();
            });
        }, 3000);
    }

    /**
     * 产品卡片悬停效果
     */
    $('.collection-card').on('mouseenter', function() {
        $(this).find('.collection-image img').addClass('scale-105');
    }).on('mouseleave', function() {
        $(this).find('.collection-image img').removeClass('scale-105');
    });

    /**
     * 搜索表单增强
     */
    $('.search-form').on('submit', function(e) {
        var $searchInput = $(this).find('input[type="search"]');
        if ($searchInput.val().trim() === '') {
            e.preventDefault();
            $searchInput.focus();
        }
    });

    /**
     * 图片懒加载
     */
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            var imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(function(img) {
                imageObserver.observe(img);
            });
        }
    }

    // 初始化懒加载
    initLazyLoading();

})(jQuery);
