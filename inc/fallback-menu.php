<?php
/**
 * Fallback Menu
 * 
 * 当没有设置菜单时的后备菜单
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 后备菜单函数
 * 
 * @since 1.0.0
 */
function baurey_fallback_menu() {
    echo '<ul class="main-menu flex space-x-8 py-4">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '" class="text-gray-700 hover:text-amber-600 transition-colors duration-200">' . esc_html__( 'Home', 'baurey' ) . '</a></li>';
    
    if ( class_exists( 'WooCommerce' ) ) {
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '" class="text-gray-700 hover:text-amber-600 transition-colors duration-200">' . esc_html__( 'Shop', 'baurey' ) . '</a></li>';
    }
    
    echo '<li><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '" class="text-gray-700 hover:text-amber-600 transition-colors duration-200">' . esc_html__( 'Blog', 'baurey' ) . '</a></li>';
    echo '<li><a href="' . esc_url( get_permalink( get_option( 'page_for_posts' ) ) ) . '" class="text-gray-700 hover:text-amber-600 transition-colors duration-200">' . esc_html__( 'About', 'baurey' ) . '</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact' ) ) . '" class="text-gray-700 hover:text-amber-600 transition-colors duration-200">' . esc_html__( 'Contact', 'baurey' ) . '</a></li>';
    echo '</ul>';
}
