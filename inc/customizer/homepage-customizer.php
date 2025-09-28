<?php
/**
 * Homepage Customizer Options
 * 
 * 首页定制器选项
 * 提供后台自定义首页内容的功能
 *
 * @package Baurey
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 添加首页定制器选项
 */
function baurey_homepage_customizer( $wp_customize ) {
    
    // 添加首页面板
    $wp_customize->add_panel( 'baurey_homepage', array(
        'title'    => __( 'Homepage Settings', 'baurey' ),
        'priority' => 30,
    ) );
    
    // 英雄区域设置
    $wp_customize->add_section( 'baurey_hero_section', array(
        'title'    => __( 'Hero Section', 'baurey' ),
        'panel'    => 'baurey_homepage',
        'priority' => 10,
    ) );
    
    // 英雄区域标题
    $wp_customize->add_setting( 'baurey_hero_title', array(
        'default'           => __( 'Modern Comfort Meets Natural Elegance', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_hero_title', array(
        'label'   => __( 'Hero Title', 'baurey' ),
        'section' => 'baurey_hero_section',
        'type'    => 'text',
    ) );
    
    // 英雄区域副标题
    $wp_customize->add_setting( 'baurey_hero_subtitle', array(
        'default'           => __( 'Discover our iconic Togo Chair and handcrafted Rattan Collection, blending French design with sustainable craftsmanship.', 'baurey' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    
    $wp_customize->add_control( 'baurey_hero_subtitle', array(
        'label'   => __( 'Hero Subtitle', 'baurey' ),
        'section' => 'baurey_hero_section',
        'type'    => 'textarea',
    ) );
    
    // 英雄区域按钮文字
    $wp_customize->add_setting( 'baurey_hero_button_text', array(
        'default'           => __( 'Shop Now', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_hero_button_text', array(
        'label'   => __( 'Hero Button Text', 'baurey' ),
        'section' => 'baurey_hero_section',
        'type'    => 'text',
    ) );
    
    // 英雄区域按钮链接
    $wp_customize->add_setting( 'baurey_hero_button_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'baurey_hero_button_url', array(
        'label'   => __( 'Hero Button URL', 'baurey' ),
        'section' => 'baurey_hero_section',
        'type'    => 'url',
    ) );
    
    // 英雄区域背景图片
    $wp_customize->add_setting( 'baurey_hero_background_image', array(
        'default'           => baurey_get_placeholder_image( 'Hero+Background', 1920, 1080, 'D2B48C', 'FFFFFF' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'baurey_hero_background_image', array(
        'label'   => __( 'Hero Background Image', 'baurey' ),
        'section' => 'baurey_hero_section',
    ) ) );
    
    // 英雄区域图片描述
    $wp_customize->add_setting( 'baurey_hero_image_description', array(
        'default'           => __( 'modern living room with Togo Chair and natural lighting', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_hero_image_description', array(
        'label'   => __( 'Hero Image Description', 'baurey' ),
        'section' => 'baurey_hero_section',
        'type'    => 'text',
    ) );
    
    // 折扣横幅设置
    $wp_customize->add_section( 'baurey_discount_section', array(
        'title'    => __( 'Discount Banner', 'baurey' ),
        'panel'    => 'baurey_homepage',
        'priority' => 20,
    ) );
    
    // 折扣横幅开关
    $wp_customize->add_setting( 'baurey_discount_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'baurey_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'baurey_discount_enabled', array(
        'label'   => __( 'Enable Discount Banner', 'baurey' ),
        'section' => 'baurey_discount_section',
        'type'    => 'checkbox',
    ) );
    
    // 折扣横幅文字
    $wp_customize->add_setting( 'baurey_discount_text', array(
        'default'           => __( 'Limited-Time Discount: 15% off all Rattan Collection with code NATURAL15', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_discount_text', array(
        'label'   => __( 'Discount Text', 'baurey' ),
        'section' => 'baurey_discount_section',
        'type'    => 'text',
    ) );
    
    // 产品系列设置
    $wp_customize->add_section( 'baurey_collections_section', array(
        'title'    => __( 'Collections Section', 'baurey' ),
        'panel'    => 'baurey_homepage',
        'priority' => 30,
    ) );
    
    // 产品系列开关
    $wp_customize->add_setting( 'baurey_collections_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'baurey_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'baurey_collections_enabled', array(
        'label'   => __( 'Enable Collections Section', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'checkbox',
    ) );
    
    // 产品系列标题
    $wp_customize->add_setting( 'baurey_collections_title', array(
        'default'           => __( 'Our Signature Collections', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collections_title', array(
        'label'   => __( 'Collections Title', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    // 产品系列1设置
    $wp_customize->add_setting( 'baurey_collection_1_title', array(
        'default'           => __( 'Togo Chair', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_1_title', array(
        'label'   => __( 'Collection 1 Title', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_1_description', array(
        'default'           => __( 'Modern leather sofa with French design inspiration', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_1_description', array(
        'label'   => __( 'Collection 1 Description', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_1_price', array(
        'default'           => '$1,299',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_1_price', array(
        'label'   => __( 'Collection 1 Price', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_1_image', array(
        'default'           => baurey_get_placeholder_image( 'Togo+Chair', 400, 300, 'D2B48C', 'FFFFFF' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'baurey_collection_1_image', array(
        'label'   => __( 'Collection 1 Image', 'baurey' ),
        'section' => 'baurey_collections_section',
    ) ) );
    
    $wp_customize->add_setting( 'baurey_collection_1_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_1_link', array(
        'label'   => __( 'Collection 1 Link', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'url',
    ) );
    
    // 产品系列2设置
    $wp_customize->add_setting( 'baurey_collection_2_title', array(
        'default'           => __( 'Rattan Chair', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_2_title', array(
        'label'   => __( 'Collection 2 Title', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_2_description', array(
        'default'           => __( 'Handwoven natural rattan with sustainable materials', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_2_description', array(
        'label'   => __( 'Collection 2 Description', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_2_price', array(
        'default'           => '$899',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_2_price', array(
        'label'   => __( 'Collection 2 Price', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_2_image', array(
        'default'           => baurey_get_placeholder_image( 'Rattan+Chair', 400, 300, '3B6B5A', 'FFFFFF' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'baurey_collection_2_image', array(
        'label'   => __( 'Collection 2 Image', 'baurey' ),
        'section' => 'baurey_collections_section',
    ) ) );
    
    $wp_customize->add_setting( 'baurey_collection_2_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_2_link', array(
        'label'   => __( 'Collection 2 Link', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'url',
    ) );
    
    // 产品系列3设置
    $wp_customize->add_setting( 'baurey_collection_3_title', array(
        'default'           => __( 'Rattan Series', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_3_title', array(
        'label'   => __( 'Collection 3 Title', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_3_description', array(
        'default'           => __( 'Complete collection of natural woven furniture', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_3_description', array(
        'label'   => __( 'Collection 3 Description', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_3_price', array(
        'default'           => __( 'From $599', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_3_price', array(
        'label'   => __( 'Collection 3 Price', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_collection_3_image', array(
        'default'           => baurey_get_placeholder_image( 'Rattan+Series', 400, 300, 'F5F0E8', '4A4A4A' ),
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'baurey_collection_3_image', array(
        'label'   => __( 'Collection 3 Image', 'baurey' ),
        'section' => 'baurey_collections_section',
    ) ) );
    
    $wp_customize->add_setting( 'baurey_collection_3_link', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( 'baurey_collection_3_link', array(
        'label'   => __( 'Collection 3 Link', 'baurey' ),
        'section' => 'baurey_collections_section',
        'type'    => 'url',
    ) );
    
    // 客户评价设置
    $wp_customize->add_section( 'baurey_testimonials_section', array(
        'title'    => __( 'Testimonials Section', 'baurey' ),
        'panel'    => 'baurey_homepage',
        'priority' => 40,
    ) );
    
    // 客户评价开关
    $wp_customize->add_setting( 'baurey_testimonials_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'baurey_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'baurey_testimonials_enabled', array(
        'label'   => __( 'Enable Testimonials Section', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'checkbox',
    ) );
    
    // 客户评价标题
    $wp_customize->add_setting( 'baurey_testimonials_title', array(
        'default'           => __( 'What Our Customers Say', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_testimonials_title', array(
        'label'   => __( 'Testimonials Title', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'text',
    ) );
    
    // 当前显示的评价
    $wp_customize->add_setting( 'baurey_current_testimonial', array(
        'default'           => 0,
        'sanitize_callback' => 'absint',
    ) );
    
    $wp_customize->add_control( 'baurey_current_testimonial', array(
        'label'   => __( 'Current Testimonial', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'select',
        'choices' => array(
            0 => __( 'Testimonial 1', 'baurey' ),
            1 => __( 'Testimonial 2', 'baurey' ),
            2 => __( 'Testimonial 3', 'baurey' ),
        ),
    ) );
    
    // 评价1设置
    $wp_customize->add_setting( 'baurey_testimonial_1_name', array(
        'default'           => 'Michael T.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_testimonial_1_name', array(
        'label'   => __( 'Testimonial 1 Name', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'baurey_testimonial_1_text', array(
        'default'           => __( 'I love the eco-friendly aspect of the Rattan Chair series. Knowing it\'s sustainably made makes enjoying its comfort even better. Perfect for my sunroom.', 'baurey' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    
    $wp_customize->add_control( 'baurey_testimonial_1_text', array(
        'label'   => __( 'Testimonial 1 Text', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'textarea',
    ) );
    
    $wp_customize->add_setting( 'baurey_testimonial_1_rating', array(
        'default'           => 5,
        'sanitize_callback' => 'absint',
    ) );
    
    $wp_customize->add_control( 'baurey_testimonial_1_rating', array(
        'label'   => __( 'Testimonial 1 Rating', 'baurey' ),
        'section' => 'baurey_testimonials_section',
        'type'    => 'select',
        'choices' => array(
            1 => '1 Star',
            2 => '2 Stars',
            3 => '3 Stars',
            4 => '4 Stars',
            5 => '5 Stars',
        ),
    ) );
    
    $wp_customize->add_setting( 'baurey_testimonial_1_avatar', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'baurey_testimonial_1_avatar', array(
        'label'   => __( 'Testimonial 1 Avatar', 'baurey' ),
        'section' => 'baurey_testimonials_section',
    ) ) );
    
    // 邮件订阅设置
    $wp_customize->add_section( 'baurey_newsletter_section', array(
        'title'    => __( 'Newsletter Section', 'baurey' ),
        'panel'    => 'baurey_homepage',
        'priority' => 50,
    ) );
    
    // 邮件订阅开关
    $wp_customize->add_setting( 'baurey_newsletter_enabled', array(
        'default'           => true,
        'sanitize_callback' => 'baurey_sanitize_checkbox',
    ) );
    
    $wp_customize->add_control( 'baurey_newsletter_enabled', array(
        'label'   => __( 'Enable Newsletter Section', 'baurey' ),
        'section' => 'baurey_newsletter_section',
        'type'    => 'checkbox',
    ) );
    
    // 邮件订阅标题
    $wp_customize->add_setting( 'baurey_newsletter_title', array(
        'default'           => __( 'Stay Updated', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_newsletter_title', array(
        'label'   => __( 'Newsletter Title', 'baurey' ),
        'section' => 'baurey_newsletter_section',
        'type'    => 'text',
    ) );
    
    // 邮件订阅描述
    $wp_customize->add_setting( 'baurey_newsletter_description', array(
        'default'           => __( 'Subscribe to our newsletter for exclusive offers and design inspiration.', 'baurey' ),
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    
    $wp_customize->add_control( 'baurey_newsletter_description', array(
        'label'   => __( 'Newsletter Description', 'baurey' ),
        'section' => 'baurey_newsletter_section',
        'type'    => 'textarea',
    ) );
    
    // 邮件订阅按钮文字
    $wp_customize->add_setting( 'baurey_newsletter_button_text', array(
        'default'           => __( 'Subscribe', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_newsletter_button_text', array(
        'label'   => __( 'Newsletter Button Text', 'baurey' ),
        'section' => 'baurey_newsletter_section',
        'type'    => 'text',
    ) );
    
    // 邮件订阅占位符
    $wp_customize->add_setting( 'baurey_newsletter_placeholder', array(
        'default'           => __( 'Enter your email address', 'baurey' ),
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'baurey_newsletter_placeholder', array(
        'label'   => __( 'Newsletter Placeholder', 'baurey' ),
        'section' => 'baurey_newsletter_section',
        'type'    => 'text',
    ) );
}

add_action( 'customize_register', 'baurey_homepage_customizer' );

/**
 * 复选框验证函数
 */
function baurey_sanitize_checkbox( $checked ) {
    return ( ( isset( $checked ) && true == $checked ) ? true : false );
}
