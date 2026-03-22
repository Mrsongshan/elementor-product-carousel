<?php
/**
 * Plugin Name: Elementor Product Carousel
 * Plugin URI: https://example.com
 * Description: 轻量级 Elementor 商品轮播 Widget，支持响应式设计和丰富的样式定制
 * Version: 1.0.0
 * Author: songshan
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: elementor-product-carousel
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.2
 * Elementor tested up to: 3.35.7
 */

// 防止直接访问
if (!defined('ABSPATH')) {
    exit;
}

// 定义常量
define('ELEMENTOR_PRODUCT_CAROUSEL_VERSION', '1.0.0');
define('ELEMENTOR_PRODUCT_CAROUSEL_PATH', plugin_dir_path(__FILE__));
define('ELEMENTOR_PRODUCT_CAROUSEL_URL', plugin_dir_url(__FILE__));

/**
 * 插件初始化钩子
 *
 * 在 Elementor 加载后初始化插件，检查依赖并加载主类
 *
 * @since 1.0.0
 * @return void
 */
function elementor_product_carousel_init(): void {
    // 检查 Elementor 是否激活
    if (!did_action('elementor/loaded')) {
        add_action('admin_notices', function (): void {
            echo '<div class="notice notice-error"><p>';
            esc_html_e('Elementor Product Carousel 需要 Elementor 插件激活', 'elementor-product-carousel');
            echo '</p></div>';
        });
        return;
    }

    // 加载插件主类
    require_once ELEMENTOR_PRODUCT_CAROUSEL_PATH . 'includes/class-plugin.php';

    // 初始化插件
    \ElementorProductCarousel\Plugin::instance();
}

// 在 Elementor 加载后初始化
add_action('elementor/loaded', 'elementor_product_carousel_init');

/**
 * 插件激活钩子
 *
 * 检查 PHP 版本是否满足要求
 *
 * @since 1.0.0
 * @return void
 */
function elementor_product_carousel_activate(): void {
    // 检查 PHP 版本
    if (version_compare(PHP_VERSION, '8.2', '<')) {
        wp_die(
            esc_html__('此插件需要 PHP 8.2 或更高版本', 'elementor-product-carousel'),
            esc_html__('不兼容的 PHP 版本', 'elementor-product-carousel'),
            ['back_link' => true]
        );
    }
}

register_activation_hook(__FILE__, 'elementor_product_carousel_activate');
