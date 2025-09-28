<?php
/**
 * Homepage Testimonials Section
 * 
 * 首页客户评价模板部分
 *
 * @package Baurey
 * @since 1.0.0
 */

// 获取自定义字段数据
$testimonials_title = get_theme_mod( 'baurey_testimonials_title', __( 'What Our Customers Say', 'baurey' ) );
$testimonials_enabled = get_theme_mod( 'baurey_testimonials_enabled', true );

if ( ! $testimonials_enabled ) {
    return;
}

// 获取评价数据
$testimonials = array(
    array(
        'name' => get_theme_mod( 'baurey_testimonial_1_name', 'Michael T.' ),
        'rating' => get_theme_mod( 'baurey_testimonial_1_rating', 5 ),
        'text' => get_theme_mod( 'baurey_testimonial_1_text', __( 'I love the eco-friendly aspect of the Rattan Chair series. Knowing it\'s sustainably made makes enjoying its comfort even better. Perfect for my sunroom.', 'baurey' ) ),
        'avatar' => get_theme_mod( 'baurey_testimonial_1_avatar', '' ),
    ),
    array(
        'name' => get_theme_mod( 'baurey_testimonial_2_name', 'Sarah M.' ),
        'rating' => get_theme_mod( 'baurey_testimonial_2_rating', 5 ),
        'text' => get_theme_mod( 'baurey_testimonial_2_text', __( 'The Togo Chair exceeded my expectations. The quality is outstanding and it fits perfectly in my modern living room.', 'baurey' ) ),
        'avatar' => get_theme_mod( 'baurey_testimonial_2_avatar', '' ),
    ),
    array(
        'name' => get_theme_mod( 'baurey_testimonial_3_name', 'David L.' ),
        'rating' => get_theme_mod( 'baurey_testimonial_3_rating', 5 ),
        'text' => get_theme_mod( 'baurey_testimonial_3_text', __( 'Beautiful craftsmanship and sustainable materials. These pieces are truly investment-worthy furniture.', 'baurey' ) ),
        'avatar' => get_theme_mod( 'baurey_testimonial_3_avatar', '' ),
    ),
);

$current_testimonial = get_theme_mod( 'baurey_current_testimonial', 0 );
$current_testimonial = isset( $testimonials[ $current_testimonial ] ) ? $testimonials[ $current_testimonial ] : $testimonials[0];
?>

<section class="customer-testimonials py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title text-4xl font-bold text-gray-900 mb-4">
                <?php echo esc_html( $testimonials_title ); ?>
            </h2>
        </div>
        
        <div class="testimonials-wrapper max-w-4xl mx-auto">
            <div class="testimonial-card bg-gray-50 rounded-lg p-8 text-center">
                <div class="testimonial-avatar w-16 h-16 bg-baurey-primary rounded-full flex items-center justify-center mx-auto mb-4">
                    <?php if ( $current_testimonial['avatar'] ) : ?>
                        <img src="<?php echo esc_url( $current_testimonial['avatar'] ); ?>" 
                             alt="<?php echo esc_attr( $current_testimonial['name'] ); ?>"
                             class="w-full h-full rounded-full object-cover">
                    <?php else : ?>
                        <span class="text-2xl font-bold text-gray-900">
                            <?php echo esc_html( substr( $current_testimonial['name'], 0, 1 ) ); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="testimonial-rating text-yellow-400 text-xl mb-4">
                    <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                        <i class="fas fa-star<?php echo $i <= $current_testimonial['rating'] ? '' : '-o'; ?>"></i>
                    <?php endfor; ?>
                </div>
                <h4 class="testimonial-author text-lg font-semibold text-gray-900 mb-2">
                    <?php echo esc_html( $current_testimonial['name'] ); ?>
                </h4>
                <blockquote class="testimonial-text text-gray-600 text-lg leading-relaxed">
                    "<?php echo esc_html( $current_testimonial['text'] ); ?>"
                </blockquote>
            </div>
            
            <!-- Testimonial Navigation Dots -->
            <div class="testimonial-dots flex justify-center mt-8 space-x-2">
                <?php foreach ( $testimonials as $index => $testimonial ) : ?>
                    <div class="dot w-3 h-3 rounded-full cursor-pointer transition-colors duration-200 <?php echo $index === $current_testimonial ? 'bg-baurey-primary' : 'bg-gray-300'; ?>"
                         data-testimonial="<?php echo esc_attr( $index ); ?>"></div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
