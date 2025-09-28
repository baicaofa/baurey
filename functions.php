<?php
/**
 * Baurey Theme Functions
 * 
 * 主函数文件，用于引用 /inc/ 目录中的核心功能文件
 * 遵循模块化原则，避免在此文件中编写过多逻辑
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 定义主题常量
define( 'BAUREY_VERSION', '1.0.0' );
define( 'BAUREY_THEME_DIR', get_template_directory() );
define( 'BAUREY_THEME_URI', get_template_directory_uri() );
define( 'BAUREY_ASSETS_DIR', BAUREY_THEME_DIR . '/assets' );
define( 'BAUREY_ASSETS_URI', BAUREY_THEME_URI . '/assets' );
define( 'BAUREY_SRC_DIR', BAUREY_THEME_DIR . '/src' );
define( 'BAUREY_SRC_URI', BAUREY_THEME_URI . '/src' );

/**
 * 主题设置和初始化
 */
require_once BAUREY_THEME_DIR . '/inc/setup.php';

/**
 * 脚本和样式排队
 */
require_once BAUREY_THEME_DIR . '/inc/enqueue.php';

/**
 * 全局帮助函数
 */
require_once BAUREY_THEME_DIR . '/inc/helpers.php';

/**
 * 占位图片帮助函数
 */
require_once BAUREY_THEME_DIR . '/inc/helpers/placeholder-images.php';

/**
 * 自定义模板标签
 */
require_once BAUREY_THEME_DIR . '/inc/template-tags.php';

/**
 * 后备菜单
 */
require_once BAUREY_THEME_DIR . '/inc/fallback-menu.php';

/**
 * WooCommerce 集成
 */
if ( class_exists( 'WooCommerce' ) ) {
    require_once BAUREY_THEME_DIR . '/inc/woocommerce/woocommerce.php';
}

/**
 * 主题定制器选项
 */
require_once BAUREY_THEME_DIR . '/inc/customizer/homepage-customizer.php';

/**
 * AJAX 处理
 */
require_once BAUREY_THEME_DIR . '/inc/ajax/newsletter-ajax.php';

/**
 * 主题初始化
 * 
 * 在主题加载后执行初始化操作
 */
function baurey_theme_init() {
    // 加载主题文本域
    load_theme_textdomain( 'baurey', BAUREY_THEME_DIR . '/languages' );
    
    // 执行主题特定的初始化操作
    do_action( 'baurey_theme_init' );
}
add_action( 'after_setup_theme', 'baurey_theme_init' );

/**
 * 检查 PHP 版本兼容性
 * 
 * @since 1.0.0
 */
function baurey_check_php_version() {
    if ( version_compare( PHP_VERSION, '8.0', '<' ) ) {
        add_action( 'admin_notices', 'baurey_php_version_notice' );
    }
}
add_action( 'admin_init', 'baurey_check_php_version' );

/**
 * PHP 版本不兼容提示
 * 
 * @since 1.0.0
 */
function baurey_php_version_notice() {
    printf(
        '<div class="notice notice-error"><p>%s</p></div>',
        esc_html__( 'Baurey theme requires PHP 8.0 or higher. Please upgrade your PHP version.', 'baurey' )
    );
}
