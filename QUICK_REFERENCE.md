# Elementor Product Carousel - 快速参考指南

## 插件信息

- **插件名称**: Elementor Product Carousel
- **版本**: 1.0.0
- **作者**: songshan
- **许可证**: GPL v2 or later
- **最低要求**: WordPress 6.0, PHP 8.2, Elementor 3.0

## 文件结构

```
elementor-product-carousel/
├── elementor-product-carousel.php          # 主入口文件
├── includes/
│   ├── class-plugin.php                    # 插件主类
│   └── widgets/
│       └── class-product-carousel.php      # Widget 核心类
├── assets/
│   ├── css/
│   │   └── carousel.css                    # 样式文件
│   └── js/
│       └── carousel.js                     # 初始化脚本
├── languages/
│   └── elementor-product-carousel.pot      # 翻译文件
└── readme.txt                              # 插件说明
```

## 核心功能

### 1. 商品项目管理
- 使用 Repeater 控制器添加/删除商品
- 支持商品图片、标题、描述、链接

### 2. 轮播配置
- 响应式列数（桌面/平板/手机）
- 自动播放（可配置延迟时间）
- 循环播放
- 导航箭头和分页指示器
- 商品间距调整

### 3. 样式定制
- 图片长宽比（1:1、4:3、16:9、3:4、9:16）
- 卡片背景色、边框、阴影
- 标题和描述的颜色、排版、对齐

## 使用方法

### 安装
1. 将插件文件夹放在 `/wp-content/plugins/` 目录
2. 在 WordPress 后台激活插件
3. 确保 Elementor 已激活

### 使用
1. 打开 Elementor 编辑器
2. 搜索"商品轮播" Widget
3. 添加商品项目
4. 配置轮播设置
5. 自定义样式

## 技术特点

### PHP 8.2 兼容性
- 使用类型声明（参数、返回值、属性）
- 避免向内置函数传递 null 值
- 使用 null 合并运算符 (`??`)

### 安全性
- 使用 WordPress 转义函数（esc_html, esc_url, esc_attr）
- 使用 wp_json_encode 转义 JSON
- 防止直接访问（ABSPATH 检查）

### 性能
- 使用 Elementor 内置 Swiper.js
- 轻量级代码，无重复加载
- 支持图片懒加载

## 代码架构

### 单例模式
插件主类使用单例模式确保只有一个实例：
```php
$plugin = \ElementorProductCarousel\Plugin::instance();
```

### 命名空间
所有类都在 `ElementorProductCarousel` 命名空间下：
- `ElementorProductCarousel\Plugin`
- `ElementorProductCarousel\Widgets\Product_Carousel`

### 钩子系统
- `elementor/loaded` - 初始化插件
- `elementor/widgets/register` - 注册 Widget
- `wp_enqueue_scripts` - 加载前端资源
- `elementor/editor/after_enqueue_scripts` - 加载编辑器资源

## 自定义扩展

### 添加新的控制项
在 `register_content_controls()` 或 `register_style_controls()` 方法中添加：
```php
$this->add_control(
    'control_id',
    [
        'label' => esc_html__('Label', 'elementor-product-carousel'),
        'type' => Controls_Manager::TEXT,
        'default' => 'Default Value',
    ]
);
```

### 修改样式
编辑 `assets/css/carousel.css` 文件，所有样式都有清晰的注释。

### 修改 JavaScript 行为
编辑 `assets/js/carousel.js` 文件，修改 Swiper 配置或添加事件监听。

## 常见问题

### Q: 如何修改轮播速度？
A: 在 Widget 编辑器中的"轮播设置"中修改"自动播放延迟"。

### Q: 如何改变图片比例？
A: 在"样式"选项卡中的"商品卡片"部分修改"图片长宽比"。

### Q: 如何隐藏导航箭头？
A: 在"轮播设置"中关闭"显示导航箭头"开关。

### Q: 支持多语言吗？
A: 是的，所有文本都已国际化，可以通过翻译文件进行翻译。

## 调试

### 启用 WordPress 调试
在 `wp-config.php` 中添加：
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### 检查浏览器控制台
打开浏览器开发者工具，查看 Console 标签中的错误信息。

### 检查 PHP 错误
查看 `/wp-content/debug.log` 文件中的错误日志。

## 性能优化建议

1. **使用 CDN** - 为图片使用 CDN 加速
2. **图片优化** - 压缩图片大小
3. **缓存** - 使用 WordPress 缓存插件
4. **懒加载** - 已内置支持

## 浏览器兼容性

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- 移动浏览器（iOS Safari, Chrome Mobile）

## 许可证

GPL v2 or later - 详见 LICENSE 文件

## 支持

如有问题或建议，请联系开发者。

---

**最后更新**: 2026-03-21
**版本**: 1.0.0
