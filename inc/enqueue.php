<?php
/**
 * Scripts and Styles
 * 
 * 脚本和样式文件排队管理
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 前端样式和脚本
 * 
 * @since 1.0.0
 */
function baurey_enqueue_scripts() {
    // 主样式表
    wp_enqueue_style( 
        'baurey-style', 
        get_stylesheet_uri(), 
        array(), 
        BAUREY_VERSION 
    );
    
    // 主题主样式 (包含 TailwindCSS 编译后的样式)
    wp_enqueue_style( 
        'baurey-main-style', 
        BAUREY_ASSETS_URI . '/css/main.css', 
        array(), 
        BAUREY_VERSION 
    );
    
    // 主 JavaScript 文件
    wp_enqueue_script( 
        'baurey-main-js', 
        BAUREY_ASSETS_URI . '/js/main.js', 
        array( 'jquery' ), 
        BAUREY_VERSION, 
        true 
    );
    
    // 本地化脚本数据
    wp_localize_script( 'baurey-main-js', 'baurey_ajax', array(
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'nonce'    => wp_create_nonce( 'baurey_nonce' ),
        'strings'  => array(
            'loading'        => esc_html__( 'Loading...', 'baurey' ),
            'error'          => esc_html__( 'An error occurred. Please try again.', 'baurey' ),
            'added_to_cart'  => esc_html__( 'Added to cart', 'baurey' ),
            'view_cart'      => esc_html__( 'View Cart', 'baurey' ),
        ),
    ) );
    
    // 条件加载脚本
    if ( is_shop() || is_product_category() || is_product_tag() || is_product() ) {
        wp_enqueue_script( 
            'baurey-shop-js', 
            BAUREY_ASSETS_URI . '/js/shop.js', 
            array( 'jquery', 'baurey-main-js' ), 
            BAUREY_VERSION, 
            true 
        );
    }
    
    // 评论回复脚本
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'baurey_enqueue_scripts' );

/**
 * 管理后台样式和脚本
 * 
 * @since 1.0.0
 */
function baurey_admin_enqueue_scripts( $hook ) {
    // 只在特定页面加载管理样式
    if ( 'post.php' === $hook || 'post-new.php' === $hook ) {
        wp_enqueue_style( 
            'baurey-admin-style', 
            BAUREY_ASSETS_URI . '/css/admin.css', 
            array(), 
            BAUREY_VERSION 
        );
        
        wp_enqueue_script( 
            'baurey-admin-js', 
            BAUREY_ASSETS_URI . '/js/admin.js', 
            array( 'jquery' ), 
            BAUREY_VERSION, 
            true 
        );
    }
}
add_action( 'admin_enqueue_scripts', 'baurey_admin_enqueue_scripts' );

/**
 * 自定义样式输出
 * 
 * @since 1.0.0
 */
function baurey_custom_styles() {
    $custom_css = '';
    
    // 主题色彩变量
    $primary_color = get_theme_mod( 'baurey_primary_color', '#D2B48C' );
    $secondary_color = get_theme_mod( 'baurey_secondary_color', '#3B6B5A' );
    $background_color = get_theme_mod( 'baurey_background_color', '#F5F0E8' );
    $text_color = get_theme_mod( 'baurey_text_color', '#4A4A4A' );
    
    $custom_css .= "
        :root {
            --baurey-primary: {$primary_color};
            --baurey-secondary: {$secondary_color};
            --baurey-background: {$background_color};
            --baurey-text: {$text_color};
        }
    ";
    
    // 输出自定义样式
    if ( ! empty( $custom_css ) ) {
        wp_add_inline_style( 'baurey-main-style', $custom_css );
    }
}
add_action( 'wp_enqueue_scripts', 'baurey_custom_styles', 20 );

/**
 * 预加载关键资源
 * 
 * @since 1.0.0
 */
function baurey_preload_resources() {
    echo '<link rel="preload" href="' . BAUREY_ASSETS_URI . '/css/main.css" as="style">';
    echo '<link rel="preload" href="' . BAUREY_ASSETS_URI . '/js/main.js" as="script">';
}
add_action( 'wp_head', 'baurey_preload_resources', 1 );

