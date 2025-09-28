/**
 * Main JavaScript
 * 
 * 主题主 JavaScript 文件
 * 直接使用原生 JavaScript，不依赖构建工具
 *
 * @package Baurey
 * @since 1.0.0
 */

(function() {
    'use strict';

    // 主题对象
    const Baurey = {
        // 初始化
        init: function() {
            this.mobileMenu();
            this.backToTop();
            this.smoothScroll();
            this.searchEnhancements();
            this.cartUpdates();
            this.lazyLoading();
            this.productQuickView();
            this.initializeComponents();
        },

        // 初始化组件
        initializeComponents: function() {
            // 等待 DOM 完全加载
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', this.init.bind(this));
            } else {
                this.init();
            }
        },

        // 移动端菜单
        mobileMenu: function() {
            const mobileToggle = document.querySelector('.mobile-menu-toggle');
            const mobileMenu = document.querySelector('#mobile-menu');
            
            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    mobileMenu.classList.toggle('active');
                    
                    // 切换图标
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-bars');
                        icon.classList.toggle('fa-times');
                    }
                });

                // 点击外部关闭菜单
                document.addEventListener('click', function(e) {
                    if (!mobileToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
                        mobileMenu.classList.remove('active');
                        const icon = mobileToggle.querySelector('i');
                        if (icon) {
                            icon.classList.add('fa-bars');
                            icon.classList.remove('fa-times');
                        }
                    }
                });
            }
        },

        // 返回顶部按钮
        backToTop: function() {
            const backToTopBtn = document.querySelector('#back-to-top');
            
            if (backToTopBtn) {
                // 监听滚动事件
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) {
                        backToTopBtn.classList.add('visible');
                    } else {
                        backToTopBtn.classList.remove('visible');
                    }
                });

                // 点击返回顶部
                backToTopBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        },

        // 平滑滚动
        smoothScroll: function() {
            const links = document.querySelectorAll('a[href^="#"]');
            
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    const targetId = this.getAttribute('href');
                    const targetElement = document.querySelector(targetId);
                    
                    if (targetElement) {
                        e.preventDefault();
                        targetElement.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        },

        // 搜索增强
        searchEnhancements: function() {
            const searchForm = document.querySelector('.search-form');
            const searchField = document.querySelector('.search-field');
            
            if (searchField) {
                // 搜索建议 (简单实现)
                searchField.addEventListener('input', function() {
                    const query = this.value.trim();
                    if (query.length > 2) {
                        // 这里可以添加 AJAX 搜索建议
                        console.log('Search query:', query);
                    }
                });

                // 搜索表单提交
                if (searchForm) {
                    searchForm.addEventListener('submit', function(e) {
                        const query = searchField.value.trim();
                        if (!query) {
                            e.preventDefault();
                            searchField.focus();
                        }
                    });
                }
            }
        },

        // 购物车更新
        cartUpdates: function() {
            // 添加到购物车按钮
            const addToCartBtns = document.querySelectorAll('.baurey-add-to-cart-btn');
            
            addToCartBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const productId = this.dataset.product_id;
                    const originalText = this.textContent;
                    
                    // 显示加载状态
                    this.textContent = 'Adding...';
                    this.disabled = true;
                    
                    // 发送 AJAX 请求
                    Baurey.ajaxRequest({
                        action: 'baurey_add_to_cart',
                        product_id: productId,
                        nonce: baurey_ajax.nonce
                    }, function(response) {
                        if (response.success) {
                            // 更新购物车计数
                            Baurey.updateCartCount(response.data.cart_count);
                            
                            // 显示成功消息
                            Baurey.showNotice('Product added to cart!', 'success');
                            
                            // 恢复按钮状态
                            btn.textContent = originalText;
                            btn.disabled = false;
                        } else {
                            Baurey.showNotice(response.data.message || 'Error adding product to cart', 'error');
                            btn.textContent = originalText;
                            btn.disabled = false;
                        }
                    }, function() {
                        Baurey.showNotice('Network error. Please try again.', 'error');
                        btn.textContent = originalText;
                        btn.disabled = false;
                    });
                });
            });
        },

        // AJAX 请求封装
        ajaxRequest: function(data, successCallback, errorCallback) {
            const xhr = new XMLHttpRequest();
            xhr.open('POST', baurey_ajax.ajax_url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        try {
                            const response = JSON.parse(xhr.responseText);
                            successCallback(response);
                        } catch (e) {
                            errorCallback();
                        }
                    } else {
                        errorCallback();
                    }
                }
            };
            
            // 将数据转换为 URL 编码格式
            const formData = Object.keys(data).map(key => 
                encodeURIComponent(key) + '=' + encodeURIComponent(data[key])
            ).join('&');
            
            xhr.send(formData);
        },

        // 更新购物车计数
        updateCartCount: function(count) {
            const cartCounts = document.querySelectorAll('.cart-count');
            cartCounts.forEach(element => {
                element.textContent = count;
            });
        },

        // 显示通知
        showNotice: function(message, type = 'info') {
            const notice = document.createElement('div');
            notice.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
                type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                'bg-blue-500 text-white'
            }`;
            notice.textContent = message;
            
            document.body.appendChild(notice);
            
            // 3秒后自动移除
            setTimeout(() => {
                if (notice.parentNode) {
                    notice.parentNode.removeChild(notice);
                }
            }, 3000);
        },

        // 懒加载
        lazyLoading: function() {
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                const lazyImages = document.querySelectorAll('img[data-src]');
                lazyImages.forEach(img => imageObserver.observe(img));
            }
        },

        // 产品快速查看
        productQuickView: function() {
            const quickViewBtns = document.querySelectorAll('.quick-view-btn');
            
            quickViewBtns.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const productId = this.dataset.product_id;
                    
                    // 发送 AJAX 请求获取产品详情
                    Baurey.ajaxRequest({
                        action: 'baurey_quick_view',
                        product_id: productId,
                        nonce: baurey_ajax.nonce
                    }, function(response) {
                        if (response.success) {
                            Baurey.showQuickViewModal(response.data);
                        } else {
                            Baurey.showNotice('Error loading product details', 'error');
                        }
                    }, function() {
                        Baurey.showNotice('Network error. Please try again.', 'error');
                    });
                });
            });
        },

        // 显示快速查看模态框
        showQuickViewModal: function(productData) {
            // 创建模态框 HTML
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-lg max-w-4xl w-full max-h-90vh overflow-y-auto">
                    <div class="flex">
                        <div class="w-1/2 p-6">
                            <img src="${productData.image}" alt="${productData.title}" class="w-full h-64 object-cover rounded-lg">
                        </div>
                        <div class="w-1/2 p-6">
                            <h2 class="text-2xl font-bold mb-4">${productData.title}</h2>
                            <div class="text-2xl font-bold text-green-700 mb-4">${productData.price}</div>
                            <div class="mb-4">${productData.description}</div>
                            <button class="btn-primary w-full mb-4" data-product_id="${productData.id}">
                                Add to Cart
                            </button>
                            <a href="${productData.url}" class="btn-secondary w-full text-center block">
                                View Product
                            </a>
                        </div>
                    </div>
                    <button class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 close-modal">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // 关闭模态框事件
            modal.addEventListener('click', function(e) {
                if (e.target === modal || e.target.classList.contains('close-modal')) {
                    modal.remove();
                }
            });
            
            // 添加到购物车事件
            const addToCartBtn = modal.querySelector('.btn-primary');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', function() {
                    // 触发添加到购物车
                    this.click();
                    modal.remove();
                });
            }
        }
    };

    // 暴露到全局作用域
    window.Baurey = Baurey;

    // 自动初始化
    Baurey.initializeComponents();

})();