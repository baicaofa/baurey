# Baurey Theme 构建指南

## 环境要求

- Node.js 16+ 
- npm 或 yarn
- PHP 8.0+
- WordPress 5.0+

## 安装依赖

```bash
npm install
```

## 构建命令

### 开发模式
```bash
npm run dev
```
这会编译 CSS 文件用于开发环境。

### 生产构建
```bash
npm run build
```
这会编译并压缩 CSS 文件用于生产环境。

### 监听模式
```bash
npm run watch
```
持续监听文件变化并自动重新编译 CSS。

### 生产环境构建
```bash
npm run build:prod
```
这会扫描所有 PHP 文件，只编译实际使用的 CSS 类。

## 文件结构

### 源文件 (src/)
- `src/css/main.css` - 主样式文件，包含 TailwindCSS 指令和自定义组件

### 编译后文件 (assets/)
- `assets/css/main.css` - 编译后的 CSS 文件（包含 TailwindCSS 基础样式和自定义组件）
- `assets/js/main.js` - 原生 JavaScript 文件（无需编译）

## 自定义配置

### TailwindCSS 配置
编辑 `tailwind.config.js` 文件来自定义：
- 颜色主题
- 字体
- 间距
- 动画
- 插件

### 添加新的 CSS 类
在 `src/css/main.css` 中使用 `@layer` 指令：

```css
@layer components {
    .my-custom-button {
        @apply bg-baurey-primary text-white px-6 py-3 rounded-lg hover:bg-baurey-secondary transition-colors duration-300;
    }
}
```

### 添加新的 JavaScript 功能
在 `assets/js/main.js` 中的 `Baurey` 对象中添加新方法：

```javascript
const Baurey = {
    // 现有方法...
    
    // 新功能
    myNewFeature: function() {
        // 功能代码
    }
};
```

## 开发工作流

1. 在 `src/css/main.css` 中编辑样式源文件
2. 在 `assets/js/main.js` 中编辑 JavaScript 文件
3. 运行 `npm run watch` 监听 CSS 变化
4. 在浏览器中测试更改
5. 提交更改到版本控制

## 生产部署

1. 运行 `npm run build:prod` 编译并优化 CSS
2. 将整个主题文件夹上传到 WordPress
3. 在 WordPress 后台激活主题
4. 配置主题选项

## 故障排除

### CSS 不更新
- 确保 TailwindCSS 正在运行
- 检查文件路径是否正确
- 清除浏览器缓存

### JavaScript 错误
- 检查浏览器控制台
- 确保 jQuery 已加载
- 验证 AJAX 端点配置

### 样式不生效
- 检查 TailwindCSS 配置
- 确保类名拼写正确
- 验证 CSS 文件路径

## 性能优化

### CSS 优化
- 使用 TailwindCSS 的 purge 功能移除未使用的样式
- 压缩 CSS 文件
- 使用关键 CSS

### JavaScript 优化
- 使用原生 JavaScript，无需构建工具
- 代码已经过优化，直接使用
- 可以手动压缩 JavaScript 文件（可选）

## 版本控制

建议在 `.gitignore` 中包含：
```
node_modules/
*.log
.DS_Store
Thumbs.db
```

但保留 `package.json` 和 `tailwind.config.js` 等配置文件。
