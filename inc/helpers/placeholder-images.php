<?php
/**
 * Placeholder Images Helper
 * 
 * 占位图片生成器
 * 用于演示和开发阶段
 *
 * @package Baurey
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 获取占位图片 URL
 * 
 * @param string $text 图片上的文字
 * @param int $width 图片宽度
 * @param int $height 图片高度
 * @param string $bg_color 背景颜色
 * @param string $text_color 文字颜色
 * @return string 占位图片 URL
 */
function baurey_get_placeholder_image( $text = 'Image', $width = 800, $height = 600, $bg_color = 'D2B48C', $text_color = '4A4A4A' ) {
    $text = urlencode( $text );
    return "https://via.placeholder.com/{$width}x{$height}/{$bg_color}/{$text_color}?text={$text}";
}

/**
 * 获取首页占位图片
 * 
 * @return array 首页占位图片数组
 */
function baurey_get_homepage_placeholder_images() {
    return array(
        'hero' => baurey_get_placeholder_image( 'Hero+Background', 1920, 1080, 'D2B48C', 'FFFFFF' ),
        'togo_chair' => baurey_get_placeholder_image( 'Togo+Chair', 400, 300, 'D2B48C', 'FFFFFF' ),
        'rattan_chair' => baurey_get_placeholder_image( 'Rattan+Chair', 400, 300, '3B6B5A', 'FFFFFF' ),
        'rattan_series' => baurey_get_placeholder_image( 'Rattan+Series', 400, 300, 'F5F0E8', '4A4A4A' ),
    );
}

/**
 * 设置默认占位图片
 * 
 * @param string $setting_name 设置名称
 * @param string $placeholder_key 占位图片键名
 * @return string 图片 URL
 */
function baurey_get_default_placeholder( $setting_name, $placeholder_key ) {
    $placeholders = baurey_get_homepage_placeholder_images();
    
    if ( isset( $placeholders[ $placeholder_key ] ) ) {
        return $placeholders[ $placeholder_key ];
    }
    
    return get_theme_file_uri( '/assets/images/placeholder.jpg' );
}
