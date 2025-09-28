<?php
/**
 * Template Tags
 * 
 * 自定义模板标签函数
 *
 * @package Baurey
 * @since 1.0.0
 */

// 防止直接访问
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 显示页面标题
 * 
 * @since 1.0.0
 */
function baurey_page_title() {
    echo esc_html( baurey_get_page_title() );
}

/**
 * 显示面包屑导航
 * 
 * @since 1.0.0
 */
function baurey_breadcrumb() {
    echo baurey_get_breadcrumb();
}

/**
 * 显示产品图片
 * 
 * @param int    $product_id 产品 ID
 * @param string $size       图片尺寸
 * @param array  $attr       图片属性
 * @since 1.0.0
 */
function baurey_product_image( $product_id = 0, $size = 'baurey-product-thumbnail', $attr = array() ) {
    echo baurey_get_product_image( $product_id, $size, $attr );
}

/**
 * 显示产品评分
 * 
 * @param int $product_id 产品 ID
 * @since 1.0.0
 */
function baurey_product_rating( $product_id = 0 ) {
    echo baurey_get_product_rating( $product_id );
}

/**
 * 显示社交分享按钮
 * 
 * @param array $platforms 社交平台数组
 * @param array $args      参数
 * @since 1.0.0
 */
function baurey_social_share( $platforms = array( 'facebook', 'twitter', 'pinterest' ), $args = array() ) {
    if ( empty( $platforms ) ) {
        return;
    }
    
    $default_args = array(
        'class' => 'baurey-social-share',
        'show_text' => false,
    );
    $args = wp_parse_args( $args, $default_args );
    
    echo '<div class="' . esc_attr( $args['class'] ) . '">';
    
    foreach ( $platforms as $platform ) {
        $url = baurey_get_social_share_url( $platform, $args );
        $icon_class = 'baurey-icon-' . $platform;
        $platform_name = ucfirst( $platform );
        
        printf(
            '<a href="%s" target="_blank" rel="noopener" class="baurey-share-link baurey-share-%s" aria-label="%s">',
            esc_url( $url ),
            esc_attr( $platform ),
            esc_attr( sprintf( __( 'Share on %s', 'baurey' ), $platform_name ) )
        );
        
        echo '<i class="' . esc_attr( $icon_class ) . '"></i>';
        
        if ( $args['show_text'] ) {
            echo '<span>' . esc_html( $platform_name ) . '</span>';
        }
        
        echo '</a>';
    }
    
    echo '</div>';
}

/**
 * 显示阅读更多链接
 * 
 * @param string $text 链接文本
 * @param string $class CSS 类名
 * @since 1.0.0
 */
function baurey_read_more_link( $text = '', $class = 'baurey-read-more' ) {
    if ( empty( $text ) ) {
        $text = __( 'Read More', 'baurey' );
    }
    
    printf(
        '<a href="%s" class="%s">%s</a>',
        esc_url( get_permalink() ),
        esc_attr( $class ),
        esc_html( $text )
    );
}

/**
 * 显示文章元信息
 * 
 * @param array $args 参数
 * @since 1.0.0
 */
function baurey_post_meta( $args = array() ) {
    $default_args = array(
        'show_author'   => true,
        'show_date'     => true,
        'show_categories' => true,
        'show_tags'     => false,
        'show_comments' => true,
        'separator'     => ' | ',
        'class'         => 'baurey-post-meta',
    );
    $args = wp_parse_args( $args, $default_args );
    
    $meta_items = array();
    
    if ( $args['show_author'] ) {
        $meta_items[] = sprintf(
            '<span class="baurey-meta-author">%s <a href="%s">%s</a></span>',
            __( 'By', 'baurey' ),
            esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
            esc_html( get_the_author() )
        );
    }
    
    if ( $args['show_date'] ) {
        $meta_items[] = sprintf(
            '<span class="baurey-meta-date">%s</span>',
            get_the_date()
        );
    }
    
    if ( $args['show_categories'] && has_category() ) {
        $meta_items[] = sprintf(
            '<span class="baurey-meta-categories">%s %s</span>',
            __( 'In', 'baurey' ),
            get_the_category_list( ', ' )
        );
    }
    
    if ( $args['show_tags'] && has_tag() ) {
        $meta_items[] = sprintf(
            '<span class="baurey-meta-tags">%s %s</span>',
            __( 'Tagged', 'baurey' ),
            get_the_tag_list( '', ', ' )
        );
    }
    
    if ( $args['show_comments'] && comments_open() ) {
        $comments_count = get_comments_number();
        $meta_items[] = sprintf(
            '<span class="baurey-meta-comments"><a href="%s">%s %s</a></span>',
            esc_url( get_comments_link() ),
            $comments_count,
            _n( 'Comment', 'Comments', $comments_count, 'baurey' )
        );
    }
    
    if ( ! empty( $meta_items ) ) {
        printf(
            '<div class="%s">%s</div>',
            esc_attr( $args['class'] ),
            implode( $args['separator'], $meta_items )
        );
    }
}

/**
 * 显示产品价格
 * 
 * @param int $product_id 产品 ID
 * @since 1.0.0
 */
function baurey_product_price( $product_id = 0 ) {
    if ( ! function_exists( 'wc_get_product' ) ) {
        return;
    }
    
    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    
    $product = wc_get_product( $product_id );
    if ( ! $product ) {
        return;
    }
    
    $price_html = $product->get_price_html();
    
    if ( $price_html ) {
        printf(
            '<div class="baurey-product-price">%s</div>',
            $price_html
        );
    }
}

/**
 * 显示添加到购物车按钮
 * 
 * @param int $product_id 产品 ID
 * @param array $args 参数
 * @since 1.0.0
 */
function baurey_add_to_cart_button( $product_id = 0, $args = array() ) {
    if ( ! function_exists( 'wc_get_product' ) ) {
        return;
    }
    
    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    
    $product = wc_get_product( $product_id );
    if ( ! $product ) {
        return;
    }
    
    $default_args = array(
        'class' => 'baurey-add-to-cart-btn',
        'text' => __( 'Add to Cart', 'baurey' ),
    );
    $args = wp_parse_args( $args, $default_args );
    
    if ( $product->is_type( 'simple' ) ) {
        printf(
            '<a href="%s" class="%s button" data-product_id="%d">%s</a>',
            esc_url( $product->add_to_cart_url() ),
            esc_attr( $args['class'] ),
            esc_attr( $product_id ),
            esc_html( $args['text'] )
        );
    } else {
        printf(
            '<a href="%s" class="%s button">%s</a>',
            esc_url( $product->get_permalink() ),
            esc_attr( $args['class'] ),
            esc_html( $args['text'] )
        );
    }
}

/**
 * 显示产品特色标签
 * 
 * @param int $product_id 产品 ID
 * @since 1.0.0
 */
function baurey_product_badges( $product_id = 0 ) {
    if ( ! function_exists( 'wc_get_product' ) ) {
        return;
    }
    
    if ( ! $product_id ) {
        $product_id = get_the_ID();
    }
    
    $product = wc_get_product( $product_id );
    if ( ! $product ) {
        return;
    }
    
    $badges = array();
    
    // 销售标签
    if ( $product->is_on_sale() ) {
        $badges[] = '<span class="baurey-badge baurey-badge-sale">' . __( 'Sale', 'baurey' ) . '</span>';
    }
    
    // 新品标签
    $is_new = get_post_meta( $product_id, '_baurey_is_new', true );
    if ( $is_new ) {
        $badges[] = '<span class="baurey-badge baurey-badge-new">' . __( 'New', 'baurey' ) . '</span>';
    }
    
    // 库存状态
    if ( ! $product->is_in_stock() ) {
        $badges[] = '<span class="baurey-badge baurey-badge-out-of-stock">' . __( 'Out of Stock', 'baurey' ) . '</span>';
    }
    
    if ( ! empty( $badges ) ) {
        printf(
            '<div class="baurey-product-badges">%s</div>',
            implode( '', $badges )
        );
    }
}

/**
 * 显示分页导航
 * 
 * @param array $args 参数
 * @since 1.0.0
 */
function baurey_pagination( $args = array() ) {
    global $wp_query;
    
    $default_args = array(
        'total'     => $wp_query->max_num_pages,
        'current'   => max( 1, get_query_var( 'paged' ) ),
        'format'    => '?paged=%#%',
        'show_all'  => false,
        'type'      => 'plain',
        'end_size'  => 1,
        'mid_size'  => 2,
        'prev_text' => __( 'Previous', 'baurey' ),
        'next_text' => __( 'Next', 'baurey' ),
        'class'     => 'baurey-pagination',
    );
    $args = wp_parse_args( $args, $default_args );
    
    $pagination = paginate_links( $args );
    
    if ( $pagination ) {
        printf(
            '<nav class="%s" aria-label="%s">%s</nav>',
            esc_attr( $args['class'] ),
            esc_attr__( 'Pagination', 'baurey' ),
            $pagination
        );
    }
}
