# Elementor Product Carousel - 代码文档

## 目录

1. [架构概述](#架构概述)
2. [文件说明](#文件说明)
3. [类和方法](#类和方法)
4. [控制项详解](#控制项详解)
5. [渲染流程](#渲染流程)
6. [样式系统](#样式系统)
7. [JavaScript 初始化](#javascript-初始化)
8. [PHP 8.2 兼容性](#php-82-兼容性)

## 架构概述

### 设计模式

**单例模式**
- 插件主类使用单例模式，确保全局只有一个实例
- 通过 `Plugin::instance()` 获取实例

**钩子系统**
- 使用 WordPress 钩子系统进行事件驱动
- 支持 Elementor 的生命周期钩子

**命名空间**
- 所有类都在 `ElementorProductCarousel` 命名空间下
- 避免全局命名空间污染

### 依赖关系

```
elementor-product-carousel.php (入口)
    ↓
includes/class-plugin.php (主类)
    ↓
includes/widgets/class-product-carousel.php (Widget)
    ↓
assets/css/carousel.css (样式)
assets/js/carousel.js (脚本)
```

## 文件说明

### elementor-product-carousel.php

**职责**: 插件入口点

**关键函数**:
- `elementor_product_carousel_init()` - 初始化插件
- `elementor_product_carousel_activate()` - 激活钩子

**常量定义**:
- `ELEMENTOR_PRODUCT_CAROUSEL_VERSION` - 插件版本
- `ELEMENTOR_PRODUCT_CAROUSEL_PATH` - 插件路径
- `ELEMENTOR_PRODUCT_CAROUSEL_URL` - 插件 URL

### includes/class-plugin.php

**职责**: 管理插件生命周期

**关键方法**:
- `instance()` - 获取单例实例
- `register_widgets()` - 注册 Widget
- `enqueue_frontend_assets()` - 加载前端资源
- `enqueue_editor_assets()` - 加载编辑器资源

### includes/widgets/class-product-carousel.php

**职责**: Widget 核心逻辑

**关键方法**:
- `get_name()` - 返回 Widget ID
- `get_title()` - 返回 Widget 标题
- `register_controls()` - 注册控制项
- `render()` - 渲染前台 HTML
- `render_product_item()` - 渲染单个商品
- `get_carousel_config()` - 生成 Swiper 配置

### assets/css/carousel.css

**职责**: 样式定义

**主要类**:
- `.elementor-product-carousel` - 容器
- `.product-card` - 商品卡片
- `.product-image` - 商品图片
- `.product-title` - 商品标题
- `.product-description` - 商品描述
- `.swiper-*` - Swiper 相关样式

### assets/js/carousel.js

**职责**: 前端初始化

**主要函数**:
- `initCarousels()` - 初始化轮播
- `handleElementorUpdate()` - 处理编辑器更新
- `handleWindowResize()` - 处理窗口大小改变

## 类和方法

### Plugin 类

```php
namespace ElementorProductCarousel;

class Plugin {
    private static ?Plugin $instance = null;

    public static function instance(): Plugin
    public function register_widgets(\Elementor\Widgets_Manager $widgets_manager): void
    public function enqueue_frontend_assets(): void
    public function enqueue_editor_assets(): void
    private function __construct()
    private function init_hooks(): void
}
```

### Product_Carousel 类

```php
namespace ElementorProductCarousel\Widgets;

class Product_Carousel extends Widget_Base {
    public function get_name(): string
    public function get_title(): string
    public function get_icon(): string
    public function get_categories(): array
    public function get_script_depends(): array
    public function get_style_depends(): array
    protected function register_controls(): void
    protected function render(): void
    private function register_content_controls(): void
    private function register_style_controls(): void
    private function render_product_item(array $product, array $settings): void
    private function get_carousel_config(array $settings): array
}
```

## 控制项详解

### 内容选项卡

#### 商品项目部分

**Repeater 字段**: `products_list`
- 类型: REPEATER
- 默认值: 2 个示例商品

**Repeater 内的字段**:

1. **product_image**
   - 类型: MEDIA
   - 默认: 占位符图片

2. **product_title**
   - 类型: TEXT
   - 默认: "商品标题"

3. **product_description**
   - 类型: TEXTAREA
   - 默认: "商品描述"

4. **product_link**
   - 类型: URL
   - 默认: 空

#### 轮播设置部分

1. **columns_desktop**
   - 类型: NUMBER
   - 默认: 3
   - 范围: 1-6

2. **columns_tablet**
   - 类型: NUMBER
   - 默认: 2
   - 范围: 1-6

3. **columns_mobile**
   - 类型: NUMBER
   - 默认: 1
   - 范围: 1-3

4. **autoplay**
   - 类型: SWITCHER
   - 默认: yes

5. **autoplay_delay**
   - 类型: NUMBER
   - 默认: 5000
   - 单位: 毫秒
   - 条件: autoplay = yes

6. **loop**
   - 类型: SWITCHER
   - 默认: yes

7. **show_navigation**
   - 类型: SWITCHER
   - 默认: yes

8. **show_pagination**
   - 类型: SWITCHER
   - 默认: yes

9. **spacing**
   - 类型: NUMBER
   - 默认: 20
   - 单位: 像素

### 样式选项卡

#### 商品卡片部分

1. **image_aspect_ratio**
   - 类型: SELECT
   - 选项: 1/1, 4/3, 16/9, 3/4, 9/16
   - 默认: 1/1

2. **card_background_color**
   - 类型: COLOR
   - 默认: #ffffff

3. **card_border**
   - 类型: GROUP_CONTROL (Border)

4. **card_shadow**
   - 类型: GROUP_CONTROL (Box Shadow)

5. **card_padding**
   - 类型: DIMENSIONS
   - 默认: 15px 所有边

#### 标题部分

1. **title_color**
   - 类型: COLOR
   - 默认: #000000

2. **title_typography**
   - 类型: GROUP_CONTROL (Typography)

3. **title_alignment**
   - 类型: CHOOSE
   - 选项: left, center, right
   - 默认: left

#### 描述部分

1. **description_color**
   - 类型: COLOR
   - 默认: #666666

2. **description_typography**
   - 类型: GROUP_CONTROL (Typography)

## 渲染流程

### 前台渲染

1. **render() 方法**
   - 获取 Widget 设置
   - 生成 Swiper 配置
   - 输出容器 HTML

2. **render_product_item() 方法**
   - 遍历商品列表
   - 输出每个商品的 HTML
   - 处理链接和图片

3. **HTML 结构**
```html
<div class="elementor-product-carousel" data-carousel-config="...">
  <div class="swiper-container">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="product-card">
          <div class="product-image">
            <img src="..." alt="..." />
          </div>
          <div class="product-content">
            <h3 class="product-title">...</h3>
            <p class="product-description">...</p>
          </div>
        </div>
      </div>
    </div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    <div class="swiper-pagination"></div>
  </div>
</div>
```

### Swiper 配置

```javascript
{
  slidesPerView: 3,
  spaceBetween: 20,
  loop: true,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false
  },
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev'
  },
  pagination: {
    el: '.swiper-pagination',
    clickable: true
  },
  breakpoints: {
    320: { slidesPerView: 1 },
    768: { slidesPerView: 2 },
    1024: { slidesPerView: 3 }
  }
}
```

## 样式系统

### CSS 变量和选择器

**容器**:
- `.elementor-product-carousel` - 主容器
- `.swiper-container` - Swiper 容器

**卡片**:
- `.product-card` - 卡片容器
- `.product-image` - 图片容器
- `.product-content` - 内容容器

**文本**:
- `.product-title` - 标题
- `.product-description` - 描述

**导航**:
- `.swiper-button-prev` - 上一个按钮
- `.swiper-button-next` - 下一个按钮
- `.swiper-pagination` - 分页容器
- `.swiper-pagination-bullet` - 分页点

### 响应式断点

- **桌面**: 1024px+
- **平板**: 768px - 1023px
- **手机**: 320px - 767px

### 关键 CSS 属性

**aspect-ratio**: 锁定图片比例
```css
.product-image {
  aspect-ratio: 1 / 1;
}
```

**object-fit**: 防止图片拉伸
```css
.product-image img {
  object-fit: cover;
}
```

**-webkit-line-clamp**: 文本截断
```css
.product-title {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
```

## JavaScript 初始化

### 初始化流程

1. **检查 Swiper 库**
   - 确保 Swiper 已加载

2. **查找轮播容器**
   - 选择所有 `.elementor-product-carousel` 元素

3. **解析配置**
   - 从 `data-carousel-config` 属性读取 JSON 配置

4. **初始化 Swiper**
   - 创建 Swiper 实例

5. **事件监听**
   - 监听 Elementor 编辑器更新
   - 监听窗口大小改变

### 事件处理

**Elementor 编辑器更新**:
```javascript
window.elementor.on('document:save:after', function() {
  // 销毁旧实例
  // 重新初始化
});
```

**窗口大小改变**:
```javascript
window.addEventListener('resize', function() {
  // 更新 Swiper 实例
});
```

## PHP 8.2 兼容性

### 类型声明

**返回类型**:
```php
public function get_name(): string
public function render(): void
private function get_carousel_config(array $settings): array
```

**参数类型**:
```php
private function render_product_item(array $product, array $settings): void
```

**属性类型**:
```php
private static ?Plugin $instance = null;
```

### Null 安全

**使用 null 合并运算符**:
```php
$value = $settings['key'] ?? 'default';
$count = (int) ($settings['count'] ?? 0);
```

**避免向内置函数传递 null**:
```php
// ✓ 正确
$title = $product['title'] ?? '';
echo esc_html($title);

// ✗ 错误
echo esc_html($product['title']); // 可能传递 null
```

### 安全转义

**HTML 转义**:
```php
echo esc_html($text);
```

**URL 转义**:
```php
echo esc_url($url);
```

**属性转义**:
```php
echo esc_attr($value);
```

**JSON 转义**:
```php
echo wp_json_encode($array);
```

---

**文档版本**: 1.0.0
**最后更新**: 2026-03-21
