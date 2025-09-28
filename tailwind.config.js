/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./template-parts/**/*.php",
    "./woocommerce/**/*.php",
    "./inc/**/*.php",
    "./src/**/*.css",
    "./src/**/*.js",
    "./tailwind-test.html"
  ],
  theme: {
    extend: {
      colors: {
        'baurey-primary': '#D2B48C',      // 浅棕色/驼色
        'baurey-secondary': '#3B6B5A',    // 森林绿
        'baurey-background': '#F5F0E8',   // 米白色
        'baurey-text': '#4A4A4A',         // 深灰色
      },
      fontFamily: {
        'sans': ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'Noto Sans', 'sans-serif'],
      },
      spacing: {
        '18': '4.5rem',
        '88': '22rem',
      },
      maxWidth: {
        '8xl': '88rem',
        '9xl': '96rem',
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-in-out',
        'slide-up': 'slideUp 0.3s ease-out',
        'bounce-slow': 'bounce 2s infinite',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(10px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        },
      },
    },
  },
  plugins: [],
  // 优化编译性能
  corePlugins: {
    // 只包含实际使用的功能
    preflight: true,
    container: false,
    accessibility: false,
    pointerEvents: false,
    visibility: false,
    position: true,
    inset: true,
    isolation: false,
    zIndex: true,
    order: false,
    gridColumn: false,
    gridColumnStart: false,
    gridColumnEnd: false,
    gridRow: false,
    gridRowStart: false,
    gridRowEnd: false,
    float: false,
    clear: false,
    objectFit: true,
    objectPosition: true,
    overflow: true,
    overscrollBehavior: false,
    position: true,
    inset: true,
    visibility: false,
    zIndex: true,
  },
  // 生产环境优化
  future: {
    hoverOnlyWhenSupported: true,
  },
}
