<?php
/**
 * Homepage Discount Banner
 * 
 * 首页折扣横幅模板部分
 *
 * @package Baurey
 * @since 1.0.0
 */

// 获取自定义字段数据
$discount_enabled = get_theme_mod( 'baurey_discount_enabled', true );
$discount_text = get_theme_mod( 'baurey_discount_text', __( 'Limited-Time Discount: 15% off all Rattan Collection with code NATURAL15', 'baurey' ) );

if ( ! $discount_enabled ) {
    return;
}
?>

<section class="discount-banner bg-baurey-secondary text-white py-4">
    <div class="container mx-auto px-4 text-center">
        <p class="text-lg font-medium">
            <?php echo esc_html( $discount_text ); ?>
        </p>
    </div>
</section>
