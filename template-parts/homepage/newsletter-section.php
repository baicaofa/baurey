<?php
/**
 * Homepage Newsletter Section
 * 
 * 首页邮件订阅模板部分
 *
 * @package Baurey
 * @since 1.0.0
 */

// 获取自定义字段数据
$newsletter_title = get_theme_mod( 'baurey_newsletter_title', __( 'Stay Updated', 'baurey' ) );
$newsletter_description = get_theme_mod( 'baurey_newsletter_description', __( 'Subscribe to our newsletter for exclusive offers and design inspiration.', 'baurey' ) );
$newsletter_button_text = get_theme_mod( 'baurey_newsletter_button_text', __( 'Subscribe', 'baurey' ) );
$newsletter_placeholder = get_theme_mod( 'baurey_newsletter_placeholder', __( 'Enter your email address', 'baurey' ) );
$newsletter_enabled = get_theme_mod( 'baurey_newsletter_enabled', true );

if ( ! $newsletter_enabled ) {
    return;
}
?>

<section class="newsletter-section py-16 bg-gray-900 text-white">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto text-center">
            <h2 class="newsletter-title text-3xl font-bold mb-4">
                <?php echo esc_html( $newsletter_title ); ?>
            </h2>
            <p class="newsletter-description text-gray-300 mb-8">
                <?php echo esc_html( $newsletter_description ); ?>
            </p>
            
            <form class="newsletter-form flex flex-col sm:flex-row gap-4 max-w-md mx-auto" 
                  action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" 
                  method="post">
                <?php wp_nonce_field( 'baurey_newsletter_subscribe', 'newsletter_nonce' ); ?>
                <input type="hidden" name="action" value="baurey_newsletter_subscribe">
                <input type="email" 
                       name="newsletter_email" 
                       placeholder="<?php echo esc_attr( $newsletter_placeholder ); ?>"
                       class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:ring-2 focus:ring-baurey-primary focus:outline-none"
                       required>
                <button type="submit" 
                        class="btn-secondary px-6 py-3 rounded-lg font-medium">
                    <?php echo esc_html( $newsletter_button_text ); ?>
                </button>
            </form>
        </div>
    </div>
</section>
