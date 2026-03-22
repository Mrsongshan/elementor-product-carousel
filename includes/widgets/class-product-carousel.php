<?php
/**
 * 商品轮播 Widget 类
 *
 * @package ElementorProductCarousel\Widgets
 * @since 1.0.0
 */

namespace ElementorProductCarousel\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Repeater;
use Elementor\Utils;

/**
 * 商品轮播 Widget 类
 *
 * 实现商品轮播的核心功能，包括：
 * - 商品项目管理（Repeater）
 * - 轮播配置（响应式、自动播放等）
 * - 样式设置
 *
 * @since 1.0.0
 */
class Product_Carousel extends Widget_Base {
    /**
     * 获取 Widget 名称
     *
     * @since 1.0.0
     * @return string Widget 唯一标识
     */
    public function get_name(): string {
        return 'product-carousel';
    }

    /**
     * 获取 Widget 标题
     *
     * @since 1.0.0
     * @return string Widget 显示名称
     */
    public function get_title(): string {
        return esc_html__('商品轮播', 'elementor-product-carousel');
    }

    /**
     * 获取 Widget 图标
     *
     * @since 1.0.0
     * @return string Widget 图标类名
     */
    public function get_icon(): string {
        return 'eicon-carousel';
    }

    /**
     * 获取 Widget 分类
     *
     * @since 1.0.0
     * @return array<string> Widget 分类列表
     */
    public function get_categories(): array {
        return ['general'];
    }

    /**
     * 获取脚本依赖
     *
     * @since 1.0.0
     * @return array<string> 脚本依赖列表
     */
    public function get_script_depends(): array {
        return ['swiper', 'elementor-product-carousel'];
    }

    /**
     * 获取样式依赖
     *
     * @since 1.0.0
     * @return array<string> 样式依赖列表
     */
    public function get_style_depends(): array {
        return ['swiper', 'elementor-product-carousel'];
    }

    /**
     * 注册控制项
     *
     * 注册编辑器中的所有控制项
     *
     * @since 1.0.0
     * @return void
     */
    protected function register_controls(): void {
        // 内容选项卡
        $this->register_content_controls();

        // 样式选项卡
        $this->register_style_controls();
    }

    /**
     * 注册内容控制项
     *
     * 注册内容选项卡中的所有控制项
     *
     * @since 1.0.0
     * @return void
     */
    private function register_content_controls(): void {
        // 商品项目部分
        $this->start_controls_section(
            'section_products',
            [
                'label' => esc_html__('商品项目', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Repeater 控制器
        $repeater = new Repeater();

        // 商品图片
        $repeater->add_control(
            'product_image',
            [
                'label'   => esc_html__('商品图片', 'elementor-product-carousel'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // 商品标题
        $repeater->add_control(
            'product_title',
            [
                'label'       => esc_html__('商品标题', 'elementor-product-carousel'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('商品标题', 'elementor-product-carousel'),
                'placeholder' => esc_html__('输入商品标题', 'elementor-product-carousel'),
            ]
        );

        // 商品描述
        $repeater->add_control(
            'product_description',
            [
                'label'       => esc_html__('商品描述', 'elementor-product-carousel'),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => esc_html__('商品描述', 'elementor-product-carousel'),
                'placeholder' => esc_html__('输入商品描述', 'elementor-product-carousel'),
            ]
        );

        // 商品链接
        $repeater->add_control(
            'product_link',
            [
                'label'       => esc_html__('商品链接', 'elementor-product-carousel'),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__('https://example.com', 'elementor-product-carousel'),
            ]
        );

        // 添加 Repeater 字段
        $this->add_control(
            'products_list',
            [
                'label'       => esc_html__('商品列表', 'elementor-product-carousel'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'product_title'       => esc_html__('商品 1', 'elementor-product-carousel'),
                        'product_description' => esc_html__('商品描述 1', 'elementor-product-carousel'),
                    ],
                    [
                        'product_title'       => esc_html__('商品 2', 'elementor-product-carousel'),
                        'product_description' => esc_html__('商品描述 2', 'elementor-product-carousel'),
                    ],
                ],
                'title_field' => '{{{ product_title }}}',
            ]
        );

        $this->end_controls_section();

        // 轮播设置部分
        $this->start_controls_section(
            'section_carousel_settings',
            [
                'label' => esc_html__('轮播设置', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        // 桌面端列数
        $this->add_control(
            'columns_desktop',
            [
                'label'   => esc_html__('桌面端列数', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 3,
                'min'     => 1,
                'max'     => 6,
            ]
        );

        // 平板端列数
        $this->add_control(
            'columns_tablet',
            [
                'label'   => esc_html__('平板端列数', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 2,
                'min'     => 1,
                'max'     => 6,
            ]
        );

        // 手机端列数
        $this->add_control(
            'columns_mobile',
            [
                'label'   => esc_html__('手机端列数', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 1,
                'min'     => 1,
                'max'     => 3,
            ]
        );

        // 自动播放
        $this->add_control(
            'autoplay',
            [
                'label'        => esc_html__('自动播放', 'elementor-product-carousel'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('开启', 'elementor-product-carousel'),
                'label_off'    => esc_html__('关闭', 'elementor-product-carousel'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // 自动播放延迟（秒）
        $this->add_control(
            'autoplay_delay_seconds',
            [
                'label'       => esc_html__('自动播放间隔（秒）', 'elementor-product-carousel'),
                'type'        => Controls_Manager::NUMBER,
                'default'     => 5,
                'min'         => 1,
                'max'         => 60,
                'step'        => 1,
                'description' => esc_html__('每隔多少秒自动切换到下一个商品', 'elementor-product-carousel'),
                'condition'   => [
                    'autoplay' => 'yes',
                ],
            ]
        );

        // 循环播放
        $this->add_control(
            'loop',
            [
                'label'        => esc_html__('循环播放', 'elementor-product-carousel'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('开启', 'elementor-product-carousel'),
                'label_off'    => esc_html__('关闭', 'elementor-product-carousel'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // 显示导航箭头
        $this->add_control(
            'show_navigation',
            [
                'label'        => esc_html__('显示导航箭头', 'elementor-product-carousel'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('显示', 'elementor-product-carousel'),
                'label_off'    => esc_html__('隐藏', 'elementor-product-carousel'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // 显示分页指示器
        $this->add_control(
            'show_pagination',
            [
                'label'        => esc_html__('显示分页指示器', 'elementor-product-carousel'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('显示', 'elementor-product-carousel'),
                'label_off'    => esc_html__('隐藏', 'elementor-product-carousel'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        // 间距
        $this->add_control(
            'spacing',
            [
                'label'   => esc_html__('商品间距（像素）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 20,
                'min'     => 0,
                'max'     => 100,
            ]
        );

        $this->end_controls_section();

        // 轮播框尺寸部分
        $this->start_controls_section(
            'section_carousel_size',
            [
                'label' => esc_html__('轮播框尺寸', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        // 轮播框高度
        $this->add_control(
            'carousel_height',
            [
                'label'   => esc_html__('轮播框高度（像素）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 400,
                'min'     => 200,
                'max'     => 1000,
                'step'    => 10,
            ]
        );

        // 轮播框宽度
        $this->add_control(
            'carousel_width',
            [
                'label'   => esc_html__('轮播框宽度（%）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 100,
                'min'     => 50,
                'max'     => 100,
                'step'    => 5,
            ]
        );

        $this->end_controls_section();

        // 商品图片尺寸部分
        $this->start_controls_section(
            'section_image_size',
            [
                'label' => esc_html__('商品图片尺寸', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        // 图片最小宽度
        $this->add_control(
            'image_min_width',
            [
                'label'   => esc_html__('图片最小宽度（像素）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 150,
                'min'     => 50,
                'max'     => 500,
                'step'    => 10,
            ]
        );

        // 图片最大宽度
        $this->add_control(
            'image_max_width',
            [
                'label'   => esc_html__('图片最大宽度（像素）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 300,
                'min'     => 100,
                'max'     => 1000,
                'step'    => 10,
            ]
        );

        // 图片高度
        $this->add_control(
            'image_height',
            [
                'label'   => esc_html__('图片高度（像素）', 'elementor-product-carousel'),
                'type'    => Controls_Manager::NUMBER,
                'default' => 250,
                'min'     => 100,
                'max'     => 800,
                'step'    => 10,
            ]
        );

        $this->end_controls_section();
    }

    /**
     * 注册样式控制项
     *
     * 注册样式选项卡中的所有控制项
     *
     * @since 1.0.0
     * @return void
     */
    private function register_style_controls(): void {
        // 商品卡片样式
        $this->start_controls_section(
            'section_product_card_style',
            [
                'label' => esc_html__('商品卡片', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        // 长宽比
        $this->add_control(
            'image_aspect_ratio',
            [
                'label'   => esc_html__('图片长宽比', 'elementor-product-carousel'),
                'type'    => Controls_Manager::SELECT,
                'default' => '1 / 1',
                'options' => [
                    '1 / 1'   => esc_html__('正方形 (1:1)', 'elementor-product-carousel'),
                    '4 / 3'   => esc_html__('4:3', 'elementor-product-carousel'),
                    '16 / 9'  => esc_html__('16:9', 'elementor-product-carousel'),
                    '3 / 4'   => esc_html__('竖版 (3:4)', 'elementor-product-carousel'),
                    '9 / 16'  => esc_html__('竖版 (9:16)', 'elementor-product-carousel'),
                ],
            ]
        );

        // 卡片背景色
        $this->add_control(
            'card_background_color',
            [
                'label'     => esc_html__('卡片背景色', 'elementor-product-carousel'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .product-card' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        // 卡片边框
        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name'     => 'card_border',
                'label'    => esc_html__('卡片边框', 'elementor-product-carousel'),
                'selector' => '{{WRAPPER}} .product-card',
            ]
        );

        // 卡片阴影
        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name'     => 'card_shadow',
                'label'    => esc_html__('卡片阴影', 'elementor-product-carousel'),
                'selector' => '{{WRAPPER}} .product-card',
            ]
        );

        // 卡片内边距
        $this->add_control(
            'card_padding',
            [
                'label'      => esc_html__('卡片内边距', 'elementor-product-carousel'),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default'    => [
                    'top'    => 15,
                    'right'  => 15,
                    'bottom' => 15,
                    'left'   => 15,
                    'unit'   => 'px',
                ],
                'selectors'  => [
                    '{{WRAPPER}} .product-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // 标题样式
        $this->start_controls_section(
            'section_title_style',
            [
                'label' => esc_html__('标题样式', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        // 标题颜色
        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('标题颜色', 'elementor-product-carousel'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#000000',
                'selectors' => [
                    '{{WRAPPER}} .product-title' => 'color: {{VALUE}};',
                ],
            ]
        );

        // 标题排版
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'title_typography',
                'label'    => esc_html__('标题排版', 'elementor-product-carousel'),
                'selector' => '{{WRAPPER}} .product-title',
            ]
        );

        // 标题对齐
        $this->add_control(
            'title_alignment',
            [
                'label'   => esc_html__('标题对齐', 'elementor-product-carousel'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left'   => [
                        'title' => esc_html__('左对齐', 'elementor-product-carousel'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('居中', 'elementor-product-carousel'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__('右对齐', 'elementor-product-carousel'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default' => 'left',
                'selectors' => [
                    '{{WRAPPER}} .product-title' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // 描述样式
        $this->start_controls_section(
            'section_description_style',
            [
                'label' => esc_html__('描述样式', 'elementor-product-carousel'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        // 描述颜色
        $this->add_control(
            'description_color',
            [
                'label'     => esc_html__('描述颜色', 'elementor-product-carousel'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#666666',
                'selectors' => [
                    '{{WRAPPER}} .product-description' => 'color: {{VALUE}};',
                ],
            ]
        );

        // 描述排版
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name'     => 'description_typography',
                'label'    => esc_html__('描述排版', 'elementor-product-carousel'),
                'selector' => '{{WRAPPER}} .product-description',
            ]
        );

        $this->end_controls_section();
    }

    /**
     * 渲染 Widget
     *
     * 在前台输出 Widget 的 HTML 结构
     *
     * @since 1.0.0
     * @return void
     */
    protected function render(): void {
        $settings = $this->get_settings_for_display();

        // 获取轮播配置
        $carousel_config = $this->get_carousel_config($settings);

        // 计算轮播框样式
        $carousel_height = (int) ($settings['carousel_height'] ?? 400);
        $carousel_width = (int) ($settings['carousel_width'] ?? 100);
        $image_height = (int) ($settings['image_height'] ?? 250);

        $carousel_style = sprintf(
            'height: %dpx; width: %d%%;',
            $carousel_height,
            $carousel_width
        );

        $image_style = sprintf(
            'height: %dpx;',
            $image_height
        );

        // 输出 HTML
        ?>
        <div class="elementor-product-carousel" data-carousel-config="<?php echo esc_attr(wp_json_encode($carousel_config)); ?>" style="<?php echo esc_attr($carousel_style); ?>">
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <?php
                    // 渲染商品项目
                    if (!empty($settings['products_list'])) {
                        foreach ($settings['products_list'] as $product) {
                            $this->render_product_item($product, $settings, $image_style);
                        }
                    }
                    ?>
                </div>

                <?php
                // 渲染导航箭头
                if ('yes' === ($settings['show_navigation'] ?? '')) {
                    ?>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                    <?php
                }

                // 渲染分页指示器
                if ('yes' === ($settings['show_pagination'] ?? '')) {
                    ?>
                    <div class="swiper-pagination"></div>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }

    /**
     * 渲染单个商品项目
     *
     * @since 1.0.0
     * @param array<string, mixed> $product 商品数据
     * @param array<string, mixed> $settings Widget 设置
     * @param string $image_style 图片样式字符串
     * @return void
     */
    private function render_product_item(array $product, array $settings, string $image_style = ''): void {
        $image_aspect_ratio = $settings['image_aspect_ratio'] ?? '1 / 1';

        // 构建链接属性
        $link_attrs = '';
        if (!empty($product['product_link']['url'])) {
            $target = !empty($product['product_link']['is_external']) ? '_blank' : '_self';
            $rel = !empty($product['product_link']['nofollow']) ? 'nofollow' : '';
            $link_attrs = sprintf(
                'href="%s" target="%s" rel="%s"',
                esc_url($product['product_link']['url']),
                esc_attr($target),
                esc_attr($rel)
            );
        }

        ?>
        <div class="swiper-slide">
            <div class="product-card">
                <?php
                // 渲染商品图片
                if (!empty($product['product_image']['url'])) {
                    ?>
                    <div class="product-image" style="aspect-ratio: <?php echo esc_attr($image_aspect_ratio); ?>; <?php echo esc_attr($image_style); ?>">
                        <img
                            src="<?php echo esc_url($product['product_image']['url']); ?>"
                            alt="<?php echo esc_attr($product['product_title'] ?? ''); ?>"
                            loading="lazy"
                        />
                    </div>
                    <?php
                }
                ?>

                <div class="product-content">
                    <?php
                    // 渲染标题
                    if (!empty($product['product_title'])) {
                        if (!empty($product['product_link']['url'])) {
                            ?>
                            <a <?php echo $link_attrs; ?> class="product-title">
                                <?php echo esc_html($product['product_title']); ?>
                            </a>
                            <?php
                        } else {
                            ?>
                            <h3 class="product-title">
                                <?php echo esc_html($product['product_title']); ?>
                            </h3>
                            <?php
                        }
                    }

                    // 渲染描述
                    if (!empty($product['product_description'])) {
                        ?>
                        <p class="product-description">
                            <?php echo esc_html($product['product_description']); ?>
                        </p>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * 获取轮播配置
     *
     * 根据 Widget 设置生成 Swiper 配置对象
     *
     * @since 1.0.0
     * @param array<string, mixed> $settings Widget 设置
     * @return array<string, mixed> 轮播配置数组
     */
    private function get_carousel_config(array $settings): array {
        // 获取各设备的列数
        $columns_desktop = (int) ($settings['columns_desktop'] ?? 3);
        $columns_tablet = (int) ($settings['columns_tablet'] ?? 2);
        $columns_mobile = (int) ($settings['columns_mobile'] ?? 1);

        $config = [
            'slidesPerView'     => $columns_desktop,
            'slidesPerGroup'    => $columns_desktop,  // 一次性移动与显示列数相同的商品
            'spaceBetween'      => (int) ($settings['spacing'] ?? 20),
            'loop'              => 'yes' === ($settings['loop'] ?? 'yes'),
            'navigation'        => [
                'nextEl' => '.swiper-button-next',
                'prevEl' => '.swiper-button-prev',
            ],
            'pagination'        => [
                'el'        => '.swiper-pagination',
                'clickable' => true,
            ],
            'breakpoints'       => [
                320  => [
                    'slidesPerView'  => $columns_mobile,
                    'slidesPerGroup' => $columns_mobile,  // 移动端一次换指定列数
                ],
                768  => [
                    'slidesPerView'  => $columns_tablet,
                    'slidesPerGroup' => $columns_tablet,  // 平板端一次换指定列数
                ],
                1024 => [
                    'slidesPerView'  => $columns_desktop,
                    'slidesPerGroup' => $columns_desktop,  // 桌面端一次换指定列数
                ],
            ],
        ];

        // 添加自动播放配置（转换秒数为毫秒）
        if ('yes' === ($settings['autoplay'] ?? 'yes')) {
            $delay_seconds = (int) ($settings['autoplay_delay_seconds'] ?? 5);
            $config['autoplay'] = [
                'delay'                 => $delay_seconds * 1000,
                'disableOnInteraction'  => false,
            ];
        }

        return $config;
    }
}
