<?php
/**
 * Helper Functions
 * 
 * 全局帮助函数
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 获取主题选项值
 * 
 * @param string $option_name 选项名称
 * @param mixed  $default     默认值
 * @return mixed 选项值
 * @since 1.0.0
 */
function baurey_get_option( $option_name, $default = false ) {
    return get_theme_mod( 'baurey_' . $option_name, $default );
}

/**
 * 安全输出 HTML 内容
 * 
 * @param string $content 要输出的内容
 * @param string $context 上下文类型
 * @return void
 * @since 1.0.0
 */
function baurey_safe_output( $content, $context = 'html' ) {
    switch ( $context ) {
        case 'html':
            echo wp_kses_post( $content );
            break;
        case 'attr':
            echo esc_attr( $content );
            break;
        case 'url':
            echo esc_url( $content );
            break;
        case 'js':
            echo esc_js( $content );
            break;
        default:
            echo esc_html( $content );
    }
}

/**
 * 获取产品图片
 * 
 * @param int    $product_id 产品 ID
 * @param string $size       图片尺寸
 * @param array  $attr       图片属性
 * @return string 图片 HTML
 * @since 1.0.0
 */
function baurey_get_product_image( $product_id, $size = 'baurey-product-thumbnail', $attr = array() ) {
    if ( ! $product_id ) {
        return '';
    }
    
    $default_attr = array(
        'class' => 'baurey-product-image',
        'loading' => 'lazy',
        'alt' => get_the_title( $product_id ),
    );
    
    $attr = wp_parse_args( $attr, $default_attr );
    
    return get_the_post_thumbnail( $product_id, $size, $attr );
}

/**
 * 格式化价格
 * 
 * @param float $price 价格
 * @param bool  $with_currency 是否包含货币符号
 * @return string 格式化后的价格
 * @since 1.0.0
 */
function baurey_format_price( $price, $with_currency = true ) {
    if ( ! is_numeric( $price ) ) {
        return '';
    }
    
    $formatted_price = number_format( $price, 2 );
    
    if ( $with_currency && function_exists( 'get_woocommerce_currency_symbol' ) ) {
        $currency_symbol = get_woocommerce_currency_symbol();
        $formatted_price = $currency_symbol . $formatted_price;
    }
    
    return $formatted_price;
}

/**
 * 获取面包屑导航
 * 
 * @return string 面包屑 HTML
 * @since 1.0.0
 */
function baurey_get_breadcrumb() {
    if ( is_front_page() ) {
        return '';
    }
    
    $breadcrumb = '<nav class="baurey-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'baurey' ) . '">';
    $breadcrumb .= '<ol class="flex items-center space-x-2 text-sm text-gray-600">';
    
    // 首页链接
    $breadcrumb .= '<li><a href="' . esc_url( home_url( '/' ) ) . '" class="hover:text-gray-900">' . esc_html__( 'Home', 'baurey' ) . '</a></li>';
    
    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( $category ) {
            $breadcrumb .= '<li><span class="mx-2">/</span></li>';
            $breadcrumb .= '<li><a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '" class="hover:text-gray-900">' . esc_html( $category[0]->name ) . '</a></li>';
        }
    }
    
    if ( is_single() ) {
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li class="text-gray-900">' . get_the_title() . '</li>';
    }
    
    if ( is_page() ) {
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li class="text-gray-900">' . get_the_title() . '</li>';
    }
    
    if ( is_shop() ) {
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li class="text-gray-900">' . esc_html__( 'Shop', 'baurey' ) . '</li>';
    }
    
    if ( is_product_category() ) {
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '" class="hover:text-gray-900">' . esc_html__( 'Shop', 'baurey' ) . '</a></li>';
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li class="text-gray-900">' . single_cat_title( '', false ) . '</li>';
    }
    
    if ( is_product() ) {
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '" class="hover:text-gray-900">' . esc_html__( 'Shop', 'baurey' ) . '</a></li>';
        $breadcrumb .= '<li><span class="mx-2">/</span></li>';
        $breadcrumb .= '<li class="text-gray-900">' . get_the_title() . '</li>';
    }
    
    $breadcrumb .= '</ol>';
    $breadcrumb .= '</nav>';
    
    return $breadcrumb;
}

/**
 * 检查是否为移动设备
 * 
 * @return bool 是否为移动设备
 * @since 1.0.0
 */
function baurey_is_mobile() {
    return wp_is_mobile();
}

/**
 * 获取页面标题
 * 
 * @return string 页面标题
 * @since 1.0.0
 */
function baurey_get_page_title() {
    if ( is_home() ) {
        return esc_html__( 'Blog', 'baurey' );
    }
    
    if ( is_category() ) {
        return single_cat_title( '', false );
    }
    
    if ( is_tag() ) {
        return single_tag_title( '', false );
    }
    
    if ( is_author() ) {
        return get_the_author();
    }
    
    if ( is_date() ) {
        return get_the_date();
    }
    
    if ( is_search() ) {
        return sprintf( esc_html__( 'Search Results for: %s', 'baurey' ), get_search_query() );
    }
    
    if ( is_404() ) {
        return esc_html__( 'Page Not Found', 'baurey' );
    }
    
    if ( is_shop() ) {
        return esc_html__( 'Shop', 'baurey' );
    }
    
    if ( is_product_category() ) {
        return single_cat_title( '', false );
    }
    
    if ( is_product() ) {
        return get_the_title();
    }
    
    if ( is_page() ) {
        return get_the_title();
    }
    
    return get_the_title();
}

/**
 * 获取社交分享链接
 * 
 * @param string $platform 社交平台
 * @param array  $args     参数
 * @return string 分享链接
 * @since 1.0.0
 */
function baurey_get_social_share_url( $platform, $args = array() ) {
    $url = get_permalink();
    $title = get_the_title();
    
    switch ( $platform ) {
        case 'facebook':
            return 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode( $url );
            
        case 'twitter':
            $text = isset( $args['text'] ) ? $args['text'] : $title;
            return 'https://twitter.com/intent/tweet?url=' . urlencode( $url ) . '&text=' . urlencode( $text );
            
        case 'pinterest':
            $image = isset( $args['image'] ) ? $args['image'] : get_the_post_thumbnail_url( get_the_ID(), 'large' );
            return 'https://pinterest.com/pin/create/button/?url=' . urlencode( $url ) . '&media=' . urlencode( $image ) . '&description=' . urlencode( $title );
            
        case 'linkedin':
            return 'https://www.linkedin.com/sharing/share-offsite/?url=' . urlencode( $url );
            
        case 'whatsapp':
            return 'https://wa.me/?text=' . urlencode( $title . ' ' . $url );
            
        default:
            return $url;
    }
}

/**
 * 获取产品评分
 * 
 * @param int $product_id 产品 ID
 * @return string 评分 HTML
 * @since 1.0.0
 */
function baurey_get_product_rating( $product_id = 0 ) {
    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    
    if ( ! function_exists( 'wc_get_product' ) ) {
        return '';
    }
    
    $product = wc_get_product( $product_id );
    if ( ! $product ) {
        return '';
    }
    
    $rating = $product->get_average_rating();
    $review_count = $product->get_review_count();
    
    if ( $rating == 0 ) {
        return '<div class="baurey-product-rating text-gray-300">★★★★★</div>';
    }
    
    $stars = '';
    $full_stars = floor( $rating );
    $half_star = ( $rating - $full_stars ) >= 0.5;
    
    for ( $i = 1; $i <= 5; $i++ ) {
        if ( $i <= $full_stars ) {
            $stars .= '★';
        } elseif ( $i == $full_stars + 1 && $half_star ) {
            $stars .= '☆';
        } else {
            $stars .= '☆';
        }
    }
    
    return sprintf(
        '<div class="baurey-product-rating text-yellow-400" title="%s">%s <span class="text-sm text-gray-600">(%d)</span></div>',
        esc_attr( sprintf( __( 'Rated %s out of 5', 'baurey' ), $rating ) ),
        $stars,
        $review_count
    );
}

/**
 * 清理和优化输出
 * 
 * @param string $content 内容
 * @return string 清理后的内容
 * @since 1.0.0
 */
function baurey_clean_output( $content ) {
    // 移除多余的空格和换行
    $content = preg_replace( '/\s+/', ' ', $content );
    $content = trim( $content );
    
    return $content;
}
