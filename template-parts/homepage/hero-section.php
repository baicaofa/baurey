<?php
/**
 * Homepage Hero Section
 * 
 * 首页英雄区域模板部分
 *
 * @package Baurey
 * @since 1.0.0
 */

// 获取自定义字段数据
$hero_title = get_theme_mod( 'baurey_hero_title', __( 'Modern Comfort Meets Natural Elegance', 'baurey' ) );
$hero_subtitle = get_theme_mod( 'baurey_hero_subtitle', __( 'Discover our iconic Togo Chair and handcrafted Rattan Collection, blending French design with sustainable craftsmanship.', 'baurey' ) );
$hero_button_text = get_theme_mod( 'baurey_hero_button_text', __( 'Shop Now', 'baurey' ) );
$hero_button_url = get_theme_mod( 'baurey_hero_button_url', wc_get_page_permalink( 'shop' ) );
$hero_background_image = get_theme_mod( 'baurey_hero_background_image', get_theme_file_uri( '/assets/images/hero-living-room.jpg' ) );
$hero_image_description = get_theme_mod( 'baurey_hero_image_description', __( 'modern living room with Togo Chair and natural lighting', 'baurey' ) );
?>

<section class="hero-section relative min-h-screen flex items-center">
    <!-- Background Image -->
    <div class="hero-background absolute inset-0 z-0">
        <div class="hero-image w-full h-full bg-cover bg-center bg-no-repeat" 
             style="background-image: url('<?php echo esc_url( $hero_background_image ); ?>');">
            <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        </div>
    </div>
    
    <!-- Hero Content -->
    <div class="hero-content relative z-10 container mx-auto px-4">
        <div class="max-w-2xl">
            <h1 class="hero-title text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">
                <?php echo esc_html( $hero_title ); ?>
            </h1>
            <p class="hero-subtitle text-xl text-white mb-8 leading-relaxed">
                <?php echo esc_html( $hero_subtitle ); ?>
            </p>
            <div class="hero-actions">
                <a href="<?php echo esc_url( $hero_button_url ); ?>" 
                   class="btn-primary inline-block text-lg px-8 py-4">
                    <?php echo esc_html( $hero_button_text ); ?>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Hero Image Description -->
    <?php if ( $hero_image_description ) : ?>
        <div class="hero-image-desc absolute top-8 right-8 z-10 hidden lg:block">
            <p class="text-white text-sm bg-black bg-opacity-50 px-3 py-2 rounded">
                <?php echo esc_html( $hero_image_description ); ?>
            </p>
        </div>
    <?php endif; ?>
</section>
