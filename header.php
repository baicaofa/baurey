<?php
/**
 * The header template
 * 
 * 头部模板文件
 *
 * @package Baurey
 * @since 1.0.0
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class( 'baurey-body' ); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#main">
        <?php esc_html_e( 'Skip to content', 'baurey' ); ?>
    </a>

    <header id="masthead" class="site-header bg-white shadow-sm sticky top-0 z-50">
        <!-- Top Bar -->
        <div class="top-bar bg-gray-100 py-2">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center text-sm text-gray-600">
                    <div class="top-bar-left">
                        <span class="mr-4">
                            <i class="fas fa-phone mr-1"></i>
                            <?php echo esc_html( baurey_get_option( 'phone', '+1 (555) 123-4567' ) ); ?>
                        </span>
                        <span>
                            <i class="fas fa-envelope mr-1"></i>
                            <?php echo esc_html( baurey_get_option( 'email', 'info@baurey.com' ) ); ?>
                        </span>
                    </div>
                    <div class="top-bar-right">
                        <div class="flex items-center space-x-4">
                            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="hover:text-gray-900">
                                    <i class="fas fa-user mr-1"></i>
                                    <?php esc_html_e( 'My Account', 'baurey' ); ?>
                                </a>
                                <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="hover:text-gray-900">
                                    <i class="fas fa-shopping-cart mr-1"></i>
                                    <?php esc_html_e( 'Cart', 'baurey' ); ?>
                                    <span class="cart-count">(<?php echo WC()->cart->get_cart_contents_count(); ?>)</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="main-header py-4">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between">
                    <!-- Logo -->
                    <div class="site-branding">
                        <?php if ( has_custom_logo() ) : ?>
                            <div class="site-logo">
                                <?php the_custom_logo(); ?>
                            </div>
                        <?php else : ?>
                            <div class="site-title">
                                <h1 class="text-2xl font-bold text-gray-900">
                                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                        <?php bloginfo( 'name' ); ?>
                                    </a>
                                </h1>
                                <?php
                                $description = get_bloginfo( 'description', 'display' );
                                if ( $description || is_customize_preview() ) :
                                ?>
                                    <p class="site-description text-sm text-gray-600">
                                        <?php echo $description; ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Search Form -->
                    <div class="header-search hidden md:block">
                        <?php get_search_form(); ?>
                    </div>

                    <!-- Header Actions -->
                    <div class="header-actions flex items-center space-x-4">
                        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                            <!-- Wishlist -->
                            <a href="#" class="wishlist-btn text-gray-600 hover:text-gray-900">
                                <i class="fas fa-heart"></i>
                            </a>
                            
                            <!-- Cart -->
                            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="cart-btn text-gray-600 hover:text-gray-900 relative">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                    <?php echo WC()->cart->get_cart_contents_count(); ?>
                                </span>
                            </a>
                        <?php endif; ?>
                        
                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-toggle md:hidden text-gray-600 hover:text-gray-900" aria-label="<?php esc_attr_e( 'Toggle mobile menu', 'baurey' ); ?>">
                            <i class="fas fa-bars"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav id="site-navigation" class="main-navigation bg-gray-50">
            <div class="container mx-auto px-4">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'menu_class'     => 'main-menu flex space-x-8 py-4',
                    'container'      => false,
                    'fallback_cb'    => 'baurey_fallback_menu',
                ) );
                ?>
            </div>
        </nav>
    </header>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu hidden md:hidden bg-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <?php
            wp_nav_menu( array(
                'theme_location' => 'mobile',
                'menu_id'        => 'mobile-menu-list',
                'menu_class'     => 'mobile-menu-list space-y-2',
                'container'      => false,
                'fallback_cb'    => 'baurey_fallback_menu',
            ) );
            ?>
        </div>
    </div>

    <div id="content" class="site-content">
