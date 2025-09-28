<?php
/**
 * The footer template
 * 
 * 底部模板文件
 *
 * @package Baurey
 * @since 1.0.0
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer bg-gray-900 text-white">
        <!-- Footer Widgets -->
        <?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>
            <div class="footer-widgets py-12">
                <div class="container mx-auto px-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <?php dynamic_sidebar( 'footer-widgets' ); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Footer Info -->
        <div class="footer-info bg-gray-800 py-8">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <!-- Copyright -->
                    <div class="copyright mb-4 md:mb-0">
                        <p class="text-sm text-gray-400">
                            &copy; <?php echo date( 'Y' ); ?> 
                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-white hover:text-gray-300">
                                <?php bloginfo( 'name' ); ?>
                            </a>
                            <?php esc_html_e( 'All rights reserved.', 'baurey' ); ?>
                        </p>
                    </div>

                    <!-- Footer Menu -->
                    <?php if ( has_nav_menu( 'footer' ) ) : ?>
                        <div class="footer-menu">
                            <?php
                            wp_nav_menu( array(
                                'theme_location' => 'footer',
                                'menu_class'     => 'footer-menu-list flex flex-wrap space-x-6 text-sm',
                                'container'      => false,
                                'depth'          => 1,
                            ) );
                            ?>
                        </div>
                    <?php endif; ?>

                    <!-- Social Links -->
                    <div class="social-links mt-4 md:mt-0">
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200" aria-label="Facebook">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200" aria-label="Twitter">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200" aria-label="Instagram">
                                <i class="fab fa-instagram"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200" aria-label="Pinterest">
                                <i class="fab fa-pinterest"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <div class="payment-methods bg-gray-700 py-4">
                <div class="container mx-auto px-4">
                    <div class="text-center">
                        <p class="text-sm text-gray-400 mb-2">
                            <?php esc_html_e( 'We Accept', 'baurey' ); ?>
                        </p>
                        <div class="flex justify-center space-x-4">
                            <i class="fab fa-cc-visa text-2xl text-gray-400"></i>
                            <i class="fab fa-cc-mastercard text-2xl text-gray-400"></i>
                            <i class="fab fa-cc-paypal text-2xl text-gray-400"></i>
                            <i class="fab fa-cc-stripe text-2xl text-gray-400"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </footer>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="back-to-top fixed bottom-8 right-8 bg-gray-900 text-white p-3 rounded-full shadow-lg hover:bg-gray-800 transition-all duration-300 opacity-0 invisible">
        <i class="fas fa-arrow-up"></i>
    </button>

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
