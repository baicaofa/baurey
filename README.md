# Baurey WordPress Theme

一款专为 Togo Chair 和 Rattan Chair 产品设计的高性能 WooCommerce WordPress 主题。

## 主题特色

- 🚀 **高性能**：优化的代码结构和资源加载
- 🛒 **WooCommerce 集成**：完整的电商功能支持
- 📱 **响应式设计**：完美适配所有设备
- 🎨 **TailwindCSS**：现代化的 CSS 框架
- 🔒 **安全优先**：遵循 WordPress 安全最佳实践
- 🧩 **模块化架构**：易于维护和扩展

## 技术栈

- **PHP**: 8.0+
- **CSS**: TailwindCSS + 自定义样式 (本地编译)
- **JavaScript**: 原生 JavaScript (无需构建工具)
- **WordPress**: 5.0+
- **WooCommerce**: 最新版本

## 安装要求

- WordPress 5.0 或更高版本
- PHP 8.0 或更高版本
- WooCommerce 插件 (可选，用于电商功能)
- MySQL 5.6 或更高版本

## 安装方法

1. 将主题文件夹上传到 `/wp-content/themes/` 目录
2. 在 WordPress 后台激活主题
3. 安装并激活 WooCommerce 插件 (如需要电商功能)
4. 配置主题选项和菜单

## 主题结构

```
Baurey/
├── assets/                 # 编译后的资源文件
│   ├── css/               # 编译后的 CSS
│   ├── js/                # 编译后的 JavaScript
│   └── images/            # 图片资源
├── src/                   # 源文件
│   ├── css/               # CSS 源文件
│   └── js/                # JavaScript 源文件
├── inc/                   # PHP 核心文件
│   ├── classes/           # PHP 类
│   ├── woocommerce/       # WooCommerce 集成
│   ├── setup.php          # 主题设置
│   ├── enqueue.php        # 资源排队
│   ├── helpers.php        # 帮助函数
│   └── template-tags.php  # 模板标签
├── template-parts/        # 可重用模板片段
├── woocommerce/           # WooCommerce 模板覆盖
├── functions.php          # 主函数文件
└── style.css              # 主题信息
```

## 主要功能

### 1. 响应式设计
- 移动端优先的设计理念
- 完美适配手机、平板、桌面设备
- 流畅的用户体验

### 2. WooCommerce 集成
- 产品展示和购买流程
- 购物车和结账功能
- 产品搜索和筛选
- AJAX 购物车更新

### 3. 性能优化
- 懒加载图片
- 条件加载资源
- 优化的数据库查询
- 压缩和缓存支持

### 4. 安全特性
- 数据转义和验证
- CSRF 保护
- SQL 注入防护
- XSS 攻击防护

## 自定义选项

### 主题色彩
主题使用温暖自然的配色方案：
- **主色**: 米白色 (#F5F0E8) - 背景色
- **辅助色**: 浅棕色 (#D2B48C) - 产品展示
- **强调色**: 森林绿 (#3B6B5A) - CTA 按钮
- **文字色**: 深灰色 (#4A4A4A) - 内容文字

### 自定义组件
主题提供了多个可重用的 TailwindCSS 组件：
- `.btn-primary` - 主要按钮
- `.btn-secondary` - 次要按钮
- `.card` - 卡片组件
- `.product-card` - 产品卡片
- `.input-field` - 输入框

## 开发指南

### 构建工具
主题使用 TailwindCSS 进行样式编译，JavaScript 使用原生代码：
- **CSS**: TailwindCSS CLI 编译
- **JavaScript**: 原生 JavaScript，无需构建工具
- **构建命令**: `npm run build` 或 `npm run watch`

### 自定义样式
在 `src/css/main.css` 中添加自定义样式，使用 TailwindCSS 的 `@apply` 指令：

```css
@layer components {
    .my-custom-component {
        @apply bg-white rounded-lg shadow-md p-4;
    }
}
```

### 添加新功能
1. 在 `inc/` 目录下创建新的 PHP 文件
2. 在 `functions.php` 中引入文件
3. 在 `assets/js/main.js` 中添加 JavaScript 功能
4. 在 `src/css/main.css` 中添加自定义样式
5. 使用 WordPress Hooks 添加功能
6. 遵循主题的编码规范

## 浏览器支持

- Chrome (最新版本)
- Firefox (最新版本)
- Safari (最新版本)
- Edge (最新版本)
- Internet Explorer 11+

## 更新日志

### 1.0.0
- 初始版本发布
- 基础主题功能
- WooCommerce 集成
- 响应式设计
- TailwindCSS 支持

## 支持

如果您在使用过程中遇到问题，请：
1. 检查 WordPress 和 PHP 版本要求
2. 确保所有插件都是最新版本
3. 查看浏览器控制台是否有错误
4. 联系技术支持

## 许可证

GPL v2 或更高版本

## 致谢

感谢以下开源项目：
- WordPress
- WooCommerce
- TailwindCSS
- Font Awesome

---

**Baurey Theme** - 为家具电商而生的 WordPress 主题
