<?php
/**
 * Theme Setup
 * 
 * 主题基础设置和功能支持
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 主题设置
 * 
 * @since 1.0.0
 */
function baurey_setup() {
    // 添加主题支持
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    add_theme_support( 'customize-selective-refresh-widgets' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'align-wide' );
    
    // WooCommerce 支持
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    
    // 注册导航菜单
    register_nav_menus( array(
        'primary'   => esc_html__( 'Primary Menu', 'baurey' ),
        'footer'    => esc_html__( 'Footer Menu', 'baurey' ),
        'mobile'    => esc_html__( 'Mobile Menu', 'baurey' ),
    ) );
    
    // 设置内容宽度
    if ( ! isset( $content_width ) ) {
        $content_width = 1200;
    }
}
add_action( 'after_setup_theme', 'baurey_setup' );

/**
 * 注册侧边栏
 * 
 * @since 1.0.0
 */
function baurey_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Main Sidebar', 'baurey' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in your sidebar.', 'baurey' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    
    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'baurey' ),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__( 'Add widgets here to appear in your shop sidebar.', 'baurey' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );
    
    register_sidebar( array(
        'name'          => esc_html__( 'Footer Widgets', 'baurey' ),
        'id'            => 'footer-widgets',
        'description'   => esc_html__( 'Add widgets here to appear in your footer.', 'baurey' ),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'baurey_widgets_init' );

/**
 * 设置图片尺寸
 * 
 * @since 1.0.0
 */
function baurey_image_sizes() {
    // 产品图片尺寸
    add_image_size( 'baurey-product-thumbnail', 300, 300, true );
    add_image_size( 'baurey-product-gallery', 600, 600, true );
    add_image_size( 'baurey-product-single', 800, 800, true );
    
    // 博客图片尺寸
    add_image_size( 'baurey-blog-thumbnail', 400, 250, true );
    add_image_size( 'baurey-blog-featured', 800, 400, true );
    
    // 横幅图片尺寸
    add_image_size( 'baurey-hero-banner', 1920, 600, true );
    add_image_size( 'baurey-banner', 1200, 400, true );
}
add_action( 'after_setup_theme', 'baurey_image_sizes' );

/**
 * 添加编辑器样式
 * 
 * @since 1.0.0
 */
function baurey_add_editor_styles() {
    add_editor_style( 'assets/css/editor-style.css' );
}
add_action( 'admin_init', 'baurey_add_editor_styles' );

/**
 * 自定义登录页面样式
 * 
 * @since 1.0.0
 */
function baurey_login_styles() {
    wp_enqueue_style( 'baurey-login', BAUREY_ASSETS_URI . '/css/login.css', array(), BAUREY_VERSION );
}
add_action( 'login_enqueue_scripts', 'baurey_login_styles' );

/**
 * 修改登录页面链接
 * 
 * @since 1.0.0
 */
function baurey_login_logo_url() {
    return home_url();
}
add_filter( 'login_headerurl', 'baurey_login_logo_url' );

/**
 * 修改登录页面标题
 * 
 * @since 1.0.0
 */
function baurey_login_logo_title() {
    return get_bloginfo( 'name' );
}
add_filter( 'login_headertitle', 'baurey_login_logo_title' );
