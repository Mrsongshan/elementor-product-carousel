/**
 * Elementor Product Carousel - JavaScript 初始化脚本
 *
 * @package ElementorProductCarousel
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * 初始化轮播
     *
     * 在 DOM 加载完成后初始化所有商品轮播实例
     *
     * @since 1.0.0
     * @return {void}
     */
    function initCarousels() {
        const carousels = document.querySelectorAll('.elementor-product-carousel');

        if (carousels.length === 0) {
            return;
        }

        carousels.forEach(function(carousel) {
            try {
                // 获取轮播配置
                const configAttr = carousel.getAttribute('data-carousel-config');
                if (!configAttr) {
                    console.warn('Carousel config not found');
                    return;
                }

                const config = JSON.parse(configAttr);
                const swiperContainer = carousel.querySelector('.swiper-container');

                if (!swiperContainer) {
                    console.warn('Swiper container not found');
                    return;
                }

                // 初始化 Swiper
                const swiper = new Swiper(swiperContainer, config);

                // 存储 Swiper 实例以便后续使用
                carousel.swiperInstance = swiper;
            } catch (error) {
                console.error('Error initializing carousel:', error);
            }
        });
    }

    /**
     * 处理 Elementor 编辑器中的动态内容更新
     *
     * @since 1.0.0
     * @return {void}
     */
    function handleElementorUpdate() {
        // 检查是否在 Elementor 编辑器中
        if (typeof window.elementor === 'undefined') {
            return;
        }

        // 监听 Elementor 的渲染完成事件
        window.elementor.on('document:save:after', function() {
            // 销毁旧的 Swiper 实例
            const carousels = document.querySelectorAll('.elementor-product-carousel');
            carousels.forEach(function(carousel) {
                if (carousel.swiperInstance) {
                    carousel.swiperInstance.destroy();
                    carousel.swiperInstance = null;
                }
            });

            // 重新初始化轮播
            setTimeout(initCarousels, 100);
        });
    }

    /**
     * 处理窗口大小改变事件
     *
     * @since 1.0.0
     * @return {void}
     */
    function handleWindowResize() {
        let resizeTimer;

        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                const carousels = document.querySelectorAll('.elementor-product-carousel');
                carousels.forEach(function(carousel) {
                    if (carousel.swiperInstance) {
                        carousel.swiperInstance.update();
                    }
                });
            }, 250);
        });
    }

    /**
     * 主初始化函数
     *
     * @since 1.0.0
     * @return {void}
     */
    function init() {
        // 等待 Swiper 库加载
        if (typeof Swiper === 'undefined') {
            console.warn('Swiper library not loaded');
            return;
        }

        // 初始化轮播
        initCarousels();

        // 处理 Elementor 编辑器更新
        handleElementorUpdate();

        // 处理窗口大小改变
        handleWindowResize();
    }

    // 在 DOM 加载完成后初始化
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

    // 处理 AJAX 加载的内容
    if (typeof jQuery !== 'undefined') {
        jQuery(document).on('elementor/popup:show', function() {
            setTimeout(initCarousels, 100);
        });
    }
})();
