<?php
/**
 * Newsletter AJAX Handler
 * 
 * 邮件订阅 AJAX 处理
 *
 * @package Baurey
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 处理邮件订阅 AJAX 请求
 */
function baurey_handle_newsletter_subscription() {
    // 验证 nonce
    if ( ! wp_verify_nonce( $_POST['newsletter_nonce'], 'baurey_newsletter_subscribe' ) ) {
        wp_die( __( 'Security check failed', 'baurey' ) );
    }
    
    // 获取邮箱地址
    $email = sanitize_email( $_POST['newsletter_email'] );
    
    // 验证邮箱格式
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array(
            'message' => __( 'Please enter a valid email address.', 'baurey' )
        ) );
    }
    
    // 检查邮箱是否已存在
    $existing_subscriber = get_option( 'baurey_newsletter_subscribers', array() );
    
    if ( in_array( $email, $existing_subscriber ) ) {
        wp_send_json_error( array(
            'message' => __( 'This email is already subscribed to our newsletter.', 'baurey' )
        ) );
    }
    
    // 添加新订阅者
    $existing_subscriber[] = $email;
    update_option( 'baurey_newsletter_subscribers', $existing_subscriber );
    
    // 发送成功响应
    wp_send_json_success( array(
        'message' => __( 'Thank you for subscribing to our newsletter!', 'baurey' )
    ) );
}

// 注册 AJAX 处理函数
add_action( 'wp_ajax_baurey_newsletter_subscribe', 'baurey_handle_newsletter_subscription' );
add_action( 'wp_ajax_nopriv_baurey_newsletter_subscribe', 'baurey_handle_newsletter_subscription' );

/**
 * 获取订阅者列表（管理员功能）
 */
function baurey_get_newsletter_subscribers() {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( __( 'You do not have sufficient permissions to access this page.', 'baurey' ) );
    }
    
    $subscribers = get_option( 'baurey_newsletter_subscribers', array() );
    
    echo '<div class="wrap">';
    echo '<h1>' . __( 'Newsletter Subscribers', 'baurey' ) . '</h1>';
    echo '<p>' . sprintf( __( 'Total subscribers: %d', 'baurey' ), count( $subscribers ) ) . '</p>';
    
    if ( ! empty( $subscribers ) ) {
        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead><tr><th>' . __( 'Email Address', 'baurey' ) . '</th><th>' . __( 'Subscription Date', 'baurey' ) . '</th></tr></thead>';
        echo '<tbody>';
        
        foreach ( $subscribers as $email ) {
            echo '<tr>';
            echo '<td>' . esc_html( $email ) . '</td>';
            echo '<td>' . __( 'N/A', 'baurey' ) . '</td>';
            echo '</tr>';
        }
        
        echo '</tbody></table>';
    } else {
        echo '<p>' . __( 'No subscribers yet.', 'baurey' ) . '</p>';
    }
    
    echo '</div>';
}

// 添加管理菜单
add_action( 'admin_menu', function() {
    add_management_page(
        __( 'Newsletter Subscribers', 'baurey' ),
        __( 'Newsletter', 'baurey' ),
        'manage_options',
        'baurey-newsletter',
        'baurey_get_newsletter_subscribers'
    );
});
