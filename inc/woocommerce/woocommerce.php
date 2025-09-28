<?php
/**
 * WooCommerce Integration
 * 
 * WooCommerce 集成文件
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * WooCommerce 主题支持
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_support() {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 3,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ),
    ) );
}
add_action( 'after_setup_theme', 'baurey_woocommerce_support' );

/**
 * 移除 WooCommerce 默认样式
 * 
 * @since 1.0.0
 */
function baurey_remove_woocommerce_styles() {
    remove_action( 'wp_head', array( $GLOBALS['woocommerce'], 'generator' ) );
}
add_action( 'init', 'baurey_remove_woocommerce_styles' );

/**
 * 自定义 WooCommerce 样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_styles() {
    wp_enqueue_style( 
        'baurey-woocommerce-style', 
        BAUREY_ASSETS_URI . '/css/woocommerce.css', 
        array( 'baurey-main-style' ), 
        BAUREY_VERSION 
    );
}
add_action( 'wp_enqueue_scripts', 'baurey_woocommerce_styles' );

/**
 * 修改 WooCommerce 包装器
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_wrapper_start() {
    echo '<div class="woocommerce-wrapper container mx-auto px-4 py-8">';
}
add_action( 'woocommerce_before_main_content', 'baurey_woocommerce_wrapper_start', 10 );

function baurey_woocommerce_wrapper_end() {
    echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'baurey_woocommerce_wrapper_end', 10 );

/**
 * 移除 WooCommerce 默认侧边栏
 * 
 * @since 1.0.0
 */
function baurey_remove_woocommerce_sidebar() {
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
}
add_action( 'init', 'baurey_remove_woocommerce_sidebar' );

/**
 * 添加自定义侧边栏
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_sidebar() {
    if ( is_active_sidebar( 'shop-sidebar' ) ) {
        echo '<aside class="woocommerce-sidebar mt-8 lg:mt-0">';
        dynamic_sidebar( 'shop-sidebar' );
        echo '</aside>';
    }
}
add_action( 'woocommerce_sidebar', 'baurey_woocommerce_sidebar', 10 );

/**
 * 修改产品循环每页显示数量
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_products_per_page() {
    return 12;
}
add_filter( 'loop_shop_per_page', 'baurey_woocommerce_products_per_page', 20 );

/**
 * 修改产品循环列数
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_loop_columns() {
    return 4;
}
add_filter( 'loop_shop_columns', 'baurey_woocommerce_loop_columns' );

/**
 * 自定义产品循环开始
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_product_loop_start() {
    echo '<div class="products grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">';
}
add_action( 'woocommerce_before_shop_loop', 'baurey_woocommerce_product_loop_start', 5 );

/**
 * 自定义产品循环结束
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_product_loop_end() {
    echo '</div>';
}
add_action( 'woocommerce_after_shop_loop', 'baurey_woocommerce_product_loop_end', 25 );

/**
 * 修改产品卡片结构
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_before_shop_loop_item() {
    echo '<div class="product-card group">';
}
add_action( 'woocommerce_before_shop_loop_item', 'baurey_woocommerce_before_shop_loop_item', 5 );

function baurey_woocommerce_after_shop_loop_item() {
    echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item', 'baurey_woocommerce_after_shop_loop_item', 25 );

/**
 * 添加产品图片包装器
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_before_shop_loop_item_title() {
    echo '<div class="product-image relative overflow-hidden">';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'baurey_woocommerce_before_shop_loop_item_title', 5 );

function baurey_woocommerce_after_shop_loop_item_title() {
    echo '</div>';
}
add_action( 'woocommerce_after_shop_loop_item_title', 'baurey_woocommerce_after_shop_loop_item_title', 25 );

/**
 * 添加产品内容包装器
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_shop_loop_item_title() {
    echo '<div class="product-content p-4">';
    echo '<h3 class="product-title text-lg font-semibold text-gray-900 mb-2 group-hover:text-amber-600 transition-colors duration-200">';
    echo '<a href="' . get_permalink() . '">' . get_the_title() . '</a>';
    echo '</h3>';
}
add_action( 'woocommerce_shop_loop_item_title', 'baurey_woocommerce_shop_loop_item_title', 10 );

/**
 * 自定义添加到购物车按钮
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_loop_add_to_cart_link( $link, $product ) {
    return sprintf(
        '<a href="%s" data-quantity="%s" class="%s btn-primary w-full text-center block mt-3" %s>%s</a>',
        esc_url( $product->add_to_cart_url() ),
        esc_attr( isset( $args['quantity'] ) ? $args['quantity'] : 1 ),
        esc_attr( isset( $args['class'] ) ? $args['class'] : 'button' ),
        isset( $args['attributes'] ) ? wc_implode_html_attributes( $args['attributes'] ) : '',
        esc_html( $product->add_to_cart_text() )
    );
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'baurey_woocommerce_loop_add_to_cart_link', 10, 2 );

/**
 * 修改分页样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_pagination_args( $args ) {
    $args['prev_text'] = '<i class="fas fa-arrow-left"></i> ' . __( 'Previous', 'baurey' );
    $args['next_text'] = __( 'Next', 'baurey' ) . ' <i class="fas fa-arrow-right"></i>';
    $args['class'] = 'baurey-pagination flex justify-center items-center space-x-2 mt-8';
    return $args;
}
add_filter( 'woocommerce_pagination_args', 'baurey_woocommerce_pagination_args' );

/**
 * 修改分页链接样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_pagination_link_class( $class ) {
    return $class . ' px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-md hover:bg-gray-50 hover:text-gray-700';
}
add_filter( 'woocommerce_pagination_link_class', 'baurey_woocommerce_pagination_link_class' );

/**
 * 修改当前分页链接样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_pagination_current_class( $class ) {
    return $class . ' px-3 py-2 text-sm font-medium text-white bg-amber-200 border border-amber-200 rounded-md';
}
add_filter( 'woocommerce_pagination_current_class', 'baurey_woocommerce_pagination_current_class' );

/**
 * AJAX 添加到购物车
 * 
 * @since 1.0.0
 */
function baurey_ajax_add_to_cart() {
    check_ajax_referer( 'baurey_nonce', 'nonce' );
    
    $product_id = intval( $_POST['product_id'] );
    $quantity = intval( $_POST['quantity'] ) ?: 1;
    
    $cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity );
    
    if ( $cart_item_key ) {
        wp_send_json_success( array(
            'message' => __( 'Product added to cart successfully', 'baurey' ),
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_cart_total(),
        ) );
    } else {
        wp_send_json_error( array(
            'message' => __( 'Failed to add product to cart', 'baurey' ),
        ) );
    }
}
add_action( 'wp_ajax_baurey_add_to_cart', 'baurey_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_baurey_add_to_cart', 'baurey_ajax_add_to_cart' );

/**
 * AJAX 快速查看产品
 * 
 * @since 1.0.0
 */
function baurey_ajax_quick_view() {
    check_ajax_referer( 'baurey_nonce', 'nonce' );
    
    $product_id = intval( $_POST['product_id'] );
    $product = wc_get_product( $product_id );
    
    if ( ! $product ) {
        wp_send_json_error( array(
            'message' => __( 'Product not found', 'baurey' ),
        ) );
    }
    
    $product_data = array(
        'id' => $product->get_id(),
        'title' => $product->get_name(),
        'price' => $product->get_price_html(),
        'image' => wp_get_attachment_image_url( $product->get_image_id(), 'baurey-product-single' ),
        'description' => wp_trim_words( $product->get_short_description(), 20 ),
        'url' => get_permalink( $product_id ),
    );
    
    wp_send_json_success( $product_data );
}
add_action( 'wp_ajax_baurey_quick_view', 'baurey_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_baurey_quick_view', 'baurey_ajax_quick_view' );

/**
 * 修改购物车页面样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_cart_page_styles() {
    if ( is_cart() ) {
        echo '<style>
            .woocommerce-cart .woocommerce {
                margin: 0;
            }
            .cart-collaterals {
                margin-top: 2rem;
            }
            .cart_totals {
                background: #f9fafb;
                padding: 1.5rem;
                border-radius: 0.5rem;
            }
        </style>';
    }
}
add_action( 'wp_head', 'baurey_woocommerce_cart_page_styles' );

/**
 * 修改结账页面样式
 * 
 * @since 1.0.0
 */
function baurey_woocommerce_checkout_page_styles() {
    if ( is_checkout() ) {
        echo '<style>
            .woocommerce-checkout .woocommerce {
                margin: 0;
            }
            .woocommerce-billing-fields,
            .woocommerce-shipping-fields {
                background: #f9fafb;
                padding: 1.5rem;
                border-radius: 0.5rem;
                margin-bottom: 1.5rem;
            }
            .woocommerce-checkout-review-order {
                background: #f9fafb;
                padding: 1.5rem;
                border-radius: 0.5rem;
            }
        </style>';
    }
}
add_action( 'wp_head', 'baurey_woocommerce_checkout_page_styles' );
