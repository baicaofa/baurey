<?php
/**
 * The template for displaying 404 pages (not found)
 * 
 * 404 错误页面模板
 *
 * @package Baurey
 * @since 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-16">
        <div class="error-404 text-center max-w-2xl mx-auto">
            <div class="error-icon mb-8">
                <i class="fas fa-exclamation-triangle text-6xl text-gray-400"></i>
            </div>
            
            <h1 class="error-title text-6xl font-bold text-gray-900 mb-4">
                <?php esc_html_e( '404', 'baurey' ); ?>
            </h1>
            
            <h2 class="error-subtitle text-2xl font-semibold text-gray-700 mb-6">
                <?php esc_html_e( 'Page Not Found', 'baurey' ); ?>
            </h2>
            
            <p class="error-description text-lg text-gray-600 mb-8">
                <?php esc_html_e( 'Sorry, the page you are looking for could not be found. It might have been moved, deleted, or you entered the wrong URL.', 'baurey' ); ?>
            </p>
            
            <div class="error-actions space-y-4 sm:space-y-0 sm:space-x-4 sm:flex sm:justify-center">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition-colors duration-200">
                    <i class="fas fa-home mr-2"></i>
                    <?php esc_html_e( 'Go Home', 'baurey' ); ?>
                </a>
                
                <a href="javascript:history.back()" class="inline-block bg-gray-100 text-gray-900 px-6 py-3 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <?php esc_html_e( 'Go Back', 'baurey' ); ?>
                </a>
            </div>
            
            <div class="error-search mt-12">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <?php esc_html_e( 'Search for something else:', 'baurey' ); ?>
                </h3>
                <?php get_search_form(); ?>
            </div>
            
            <!-- Popular Products (if WooCommerce is active) -->
            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                <div class="popular-products mt-16">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8">
                        <?php esc_html_e( 'Popular Products', 'baurey' ); ?>
                    </h3>
                    
                    <?php
                    $popular_products = wc_get_products( array(
                        'limit'  => 4,
                        'status' => 'publish',
                        'orderby' => 'popularity',
                    ) );
                    
                    if ( $popular_products ) :
                    ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            <?php foreach ( $popular_products as $product ) : ?>
                                <div class="product-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                    <div class="product-image">
                                        <a href="<?php echo esc_url( $product->get_permalink() ); ?>">
                                            <?php echo $product->get_image( 'baurey-product-thumbnail', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
                                        </a>
                                    </div>
                                    
                                    <div class="product-content p-4">
                                        <h4 class="product-title text-lg font-semibold text-gray-900 mb-2">
                                            <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="hover:text-gray-600">
                                                <?php echo esc_html( $product->get_name() ); ?>
                                            </a>
                                        </h4>
                                        
                                        <div class="product-price text-xl font-bold text-gray-900 mb-3">
                                            <?php echo $product->get_price_html(); ?>
                                        </div>
                                        
                                        <a href="<?php echo esc_url( $product->get_permalink() ); ?>" class="inline-block bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-800 transition-colors duration-200">
                                            <?php esc_html_e( 'View Product', 'baurey' ); ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
