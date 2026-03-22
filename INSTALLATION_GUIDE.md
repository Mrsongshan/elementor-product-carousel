# Elementor Product Carousel - 安装和激活指南

## 前置要求

在安装此插件之前，请确保你的系统满足以下要求：

- **WordPress**: 6.0 或更高版本
- **PHP**: 8.2 或更高版本
- **Elementor**: 3.0 或更高版本（免费版或专业版）
- **浏览器**: 现代浏览器（Chrome、Firefox、Safari、Edge）

## 安装方法

### 方法 1: 通过 WordPress 后台上传

1. 登录 WordPress 后台
2. 进入 **插件 > 安装插件**
3. 点击 **上传插件** 按钮
4. 选择 `elementor-product-carousel.zip` 文件
5. 点击 **现在安装** 按钮
6. 安装完成后，点击 **激活插件** 按钮

### 方法 2: 通过 FTP 上传

1. 使用 FTP 客户端连接到你的服务器
2. 导航到 `/wp-content/plugins/` 目录
3. 上传 `elementor-product-carousel` 文件夹
4. 登录 WordPress 后台
5. 进入 **插件** 页面
6. 找到 "Elementor Product Carousel" 插件
7. 点击 **激活** 按钮

### 方法 3: 通过命令行

```bash
# 进入 WordPress 根目录
cd /path/to/wordpress

# 下载插件
wget https://example.com/elementor-product-carousel.zip

# 解压到插件目录
unzip elementor-product-carousel.zip -d wp-content/plugins/

# 激活插件
wp plugin activate elementor-product-carousel
```

## 激活步骤

### 步骤 1: 验证安装

1. 登录 WordPress 后台
2. 进入 **插件** 页面
3. 查找 "Elementor Product Carousel" 插件
4. 确认插件状态为 "已激活"

### 步骤 2: 验证 Elementor 集成

1. 打开任何页面的 Elementor 编辑器
2. 在左侧面板搜索 "商品轮播"
3. 如果能找到该 Widget，说明安装成功

### 步骤 3: 测试功能

1. 将 "商品轮播" Widget 拖到页面中
2. 添加一个商品项目
3. 点击 **保存** 按钮
4. 在前台查看效果

## 常见安装问题

### 问题 1: 插件无法激活

**症状**: 点击激活按钮后没有反应或显示错误

**解决方案**:
1. 检查 PHP 版本是否为 8.2 或更高
2. 检查 Elementor 是否已激活
3. 查看 WordPress 调试日志（`/wp-content/debug.log`）
4. 尝试禁用其他插件后重新激活

### 问题 2: Widget 不显示在编辑器中

**症状**: 在 Elementor 编辑器中找不到 "商品轮播" Widget

**解决方案**:
1. 确认插件已激活
2. 清除浏览器缓存
3. 刷新 Elementor 编辑器页面
4. 检查浏览器控制台是否有 JavaScript 错误

### 问题 3: 样式不正确

**症状**: 轮播显示但样式混乱或不完整

**解决方案**:
1. 清除 WordPress 缓存
2. 清除浏览器缓存
3. 检查是否有其他插件冲突
4. 在浏览器开发者工具中检查 CSS 是否加载

### 问题 4: JavaScript 错误

**症状**: 浏览器控制台显示 JavaScript 错误

**解决方案**:
1. 检查 Swiper 库是否加载
2. 检查 jQuery 是否加载
3. 查看完整的错误信息
4. 禁用其他 JavaScript 插件进行测试

## 卸载插件

### 通过 WordPress 后台

1. 登录 WordPress 后台
2. 进入 **插件** 页面
3. 找到 "Elementor Product Carousel" 插件
4. 点击 **停用** 按钮
5. 点击 **删除** 按钮
6. 确认删除

### 通过 FTP

1. 使用 FTP 客户端连接到服务器
2. 导航到 `/wp-content/plugins/` 目录
3. 删除 `elementor-product-carousel` 文件夹

### 通过命令行

```bash
# 停用插件
wp plugin deactivate elementor-product-carousel

# 删除插件
wp plugin delete elementor-product-carousel
```

## 升级插件

### 自动升级

1. 登录 WordPress 后台
2. 进入 **插件** 页面
3. 如果有新版本，会显示升级提示
4. 点击 **升级** 按钮

### 手动升级

1. 下载最新版本的插件
2. 停用当前版本的插件
3. 删除旧版本的插件文件
4. 上传新版本的插件文件
5. 激活新版本的插件

## 系统检查清单

在使用插件前，请检查以下项目：

- [ ] WordPress 版本 ≥ 6.0
- [ ] PHP 版本 ≥ 8.2
- [ ] Elementor 已安装并激活
- [ ] 插件已激活
- [ ] Widget 在编辑器中可见
- [ ] 样式正确加载
- [ ] JavaScript 无错误
- [ ] 轮播功能正常

## 性能优化建议

### 1. 启用缓存

```php
// 在 wp-config.php 中添加
define('WP_CACHE', true);
```

### 2. 优化图片

- 使用适当大小的图片
- 压缩图片文件
- 使用 WebP 格式

### 3. 使用 CDN

- 为图片使用 CDN
- 加速全球访问

### 4. 启用 Gzip 压缩

```apache
# 在 .htaccess 中添加
<IfModule mod_deflate.c>
  AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript
</IfModule>
```

## 安全建议

### 1. 定期更新

- 保持 WordPress 最新
- 保持 Elementor 最新
- 保持 PHP 最新

### 2. 备份数据

- 定期备份数据库
- 定期备份文件

### 3. 使用安全插件

- 安装 Wordfence 或类似的安全插件
- 启用两步验证

### 4. 限制访问

- 限制 WordPress 后台访问
- 使用强密码

## 获取帮助

### 常见问题

查看 `readme.txt` 文件中的 FAQ 部分

### 文档

- `QUICK_REFERENCE.md` - 快速参考指南
- `CODE_DOCUMENTATION.md` - 代码文档

### 联系支持

如有问题，请联系开发者

## 许可证

此插件采用 GPL v2 或更高版本许可证

---

**安装指南版本**: 1.0.0
**最后更新**: 2026-03-21
