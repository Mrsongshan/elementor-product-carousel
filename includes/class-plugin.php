<?php
/**
 * 插件主类
 *
 * @package ElementorProductCarousel
 * @since 1.0.0
 */

namespace ElementorProductCarousel;

/**
 * 插件主类
 *
 * 负责初始化插件、加载资源、注册 Widget
 * 使用单例模式确保只有一个实例
 *
 * @since 1.0.0
 */
class Plugin {
    /**
     * 单例实例
     *
     * @var Plugin|null
     * @since 1.0.0
     */
    private static ?Plugin $instance = null;

    /**
     * 获取单例实例
     *
     * @since 1.0.0
     * @return Plugin 插件实例
     */
    public static function instance(): Plugin {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * 构造函数
     *
     * 私有构造函数确保只能通过 instance() 方法获取实例
     *
     * @since 1.0.0
     */
    private function __construct() {
        $this->init_hooks();
    }

    /**
     * 初始化钩子
     *
     * 注册所有必要的 WordPress 钩子
     *
     * @since 1.0.0
     * @return void
     */
    private function init_hooks(): void {
        // 注册 Widget
        add_action('elementor/widgets/register', [$this, 'register_widgets']);

        // 加载前端资源
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);

        // 加载编辑器资源
        add_action('elementor/editor/after_enqueue_scripts', [$this, 'enqueue_editor_assets']);
    }

    /**
     * 注册 Widget
     *
     * 在 Elementor 中注册商品轮播 Widget
     *
     * @since 1.0.0
     * @param \Elementor\Widgets_Manager $widgets_manager Widget 管理器
     * @return void
     */
    public function register_widgets(\Elementor\Widgets_Manager $widgets_manager): void {
        // 加载 Widget 类
        require_once ELEMENTOR_PRODUCT_CAROUSEL_PATH . 'includes/widgets/class-product-carousel.php';

        // 注册 Widget
        $widgets_manager->register(new Widgets\Product_Carousel());
    }

    /**
     * 加载前端资源
     *
     * 在前端页面加载 CSS 和 JavaScript 资源
     *
     * @since 1.0.0
     * @return void
     */
    public function enqueue_frontend_assets(): void {
        // 只在前端加载，不在后台加载
        if (is_admin()) {
            return;
        }

        // 注册 Swiper 样式（Elementor 内置）
        wp_register_style(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
            [],
            '11.0.0'
        );

        // 注册 Swiper 脚本（Elementor 内置）
        wp_register_script(
            'swiper',
            'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
            [],
            '11.0.0',
            true
        );

        // 注册插件样式
        wp_register_style(
            'elementor-product-carousel',
            ELEMENTOR_PRODUCT_CAROUSEL_URL . 'assets/css/carousel.css',
            ['swiper'],
            ELEMENTOR_PRODUCT_CAROUSEL_VERSION
        );

        // 注册插件脚本
        wp_register_script(
            'elementor-product-carousel',
            ELEMENTOR_PRODUCT_CAROUSEL_URL . 'assets/js/carousel.js',
            ['swiper', 'jquery'],
            ELEMENTOR_PRODUCT_CAROUSEL_VERSION,
            true
        );
    }

    /**
     * 加载编辑器资源
     *
     * 在 Elementor 编辑器中加载必要的资源
     *
     * @since 1.0.0
     * @return void
     */
    public function enqueue_editor_assets(): void {
        // 在编辑器中加载 Swiper
        wp_enqueue_script('swiper');
        wp_enqueue_style('swiper');
    }
}
