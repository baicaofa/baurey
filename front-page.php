<?php
/**
 * The front page template
 * 
 * 首页模板文件
 * 根据设计稿创建 ModernNature 风格的首页
 * 使用模块化模板部分，支持后台自定义
 *
 * @package Baurey
 * @since 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <?php
    // 英雄区域
    get_template_part( 'template-parts/homepage/hero-section' );
    
    // 折扣横幅
    get_template_part( 'template-parts/homepage/discount-banner' );
    
    // 产品系列展示
    get_template_part( 'template-parts/homepage/collections-section' );
    
    // 客户评价
    get_template_part( 'template-parts/homepage/testimonials-section' );
    
    // 邮件订阅
    get_template_part( 'template-parts/homepage/newsletter-section' );
    ?>
</main>

<?php get_footer(); ?>
