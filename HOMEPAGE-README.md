# Baurey 主题首页模块化说明

## 概述

Baurey 主题的首页已经完全模块化，支持通过 WordPress 定制器在后台自定义所有内容，包括图片、文案、链接等。

## 模块结构

### 1. 模板文件
- `front-page.php` - 主首页模板文件
- `template-parts/homepage/` - 首页模块模板部分
  - `hero-section.php` - 英雄区域
  - `discount-banner.php` - 折扣横幅
  - `collections-section.php` - 产品系列展示
  - `testimonials-section.php` - 客户评价
  - `newsletter-section.php` - 邮件订阅

### 2. 自定义字段
- `inc/customizer/homepage-customizer.php` - 定制器选项
- `inc/ajax/newsletter-ajax.php` - 邮件订阅 AJAX 处理
- `inc/helpers/placeholder-images.php` - 占位图片生成器

## 后台设置

### 访问定制器
1. 登录 WordPress 后台
2. 进入 **外观 > 定制器**
3. 找到 **Homepage Settings** 面板

### 可自定义的内容

#### 英雄区域 (Hero Section)
- 主标题
- 副标题
- 按钮文字和链接
- 背景图片
- 图片描述文字

#### 折扣横幅 (Discount Banner)
- 启用/禁用开关
- 横幅文字内容

#### 产品系列 (Collections Section)
- 启用/禁用开关
- 系列标题
- 3个产品系列，每个包含：
  - 标题
  - 描述
  - 价格
  - 图片
  - 链接

#### 客户评价 (Testimonials Section)
- 启用/禁用开关
- 评价区域标题
- 当前显示的评价
- 3个评价，每个包含：
  - 客户姓名
  - 评价内容
  - 评分（1-5星）
  - 头像图片

#### 邮件订阅 (Newsletter Section)
- 启用/禁用开关
- 标题
- 描述文字
- 按钮文字
- 输入框占位符

## 技术特性

### 1. 响应式设计
- 使用 TailwindCSS 实现完全响应式布局
- 移动端优化的交互体验

### 2. 性能优化
- 模块化加载，按需引入资源
- 图片懒加载支持
- 优化的 CSS 和 JavaScript

### 3. 安全性
- 所有用户输入都经过安全验证
- AJAX 请求使用 nonce 保护
- 输出数据都经过转义处理

### 4. 可扩展性
- 模块化设计，易于添加新功能
- 钩子和过滤器支持
- 自定义字段可轻松扩展

## 配色方案

主题使用温暖自然系配色：
- 主色：米白色 (#F5F0E8)
- 浅棕色/驼色 (#D2B48C)
- 深灰色 (#4A4A4A)
- 森林绿 (#3B6B5A)

## 使用说明

### 1. 设置首页
1. 进入 **设置 > 阅读**
2. 选择 **静态页面**
3. 将首页设置为使用 `front-page.php` 模板

### 2. 自定义内容
1. 进入 **外观 > 定制器**
2. 选择 **Homepage Settings**
3. 根据需要修改各个模块的内容
4. 点击 **发布** 保存更改

### 3. 添加真实图片
1. 在定制器中点击图片上传按钮
2. 上传或选择媒体库中的图片
3. 建议图片尺寸：
   - 英雄区域背景：1920x1080px
   - 产品系列图片：400x300px
   - 客户头像：150x150px

## 开发说明

### 添加新模块
1. 在 `template-parts/homepage/` 创建新的模板文件
2. 在 `front-page.php` 中添加 `get_template_part()` 调用
3. 在 `homepage-customizer.php` 中添加相应的定制器选项

### 修改样式
- 主要样式在 `src/css/main.css` 中
- 使用 TailwindCSS 类名
- 自定义样式使用 `@layer components` 指令

### JavaScript 功能
- 主要脚本在 `src/js/main.js` 中
- 包含移动端菜单、邮件订阅、评价轮播等功能
- 使用 jQuery 编写，确保兼容性

## 故障排除

### 常见问题
1. **图片不显示**：检查图片 URL 是否正确，确保图片文件存在
2. **样式不生效**：确保 TailwindCSS 已正确编译
3. **AJAX 不工作**：检查 nonce 验证和权限设置

### 调试模式
在 `wp-config.php` 中启用调试模式：
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## 更新日志

### v1.0.0
- 初始版本发布
- 完整的首页模块化
- 后台自定义支持
- 响应式设计
- 邮件订阅功能
