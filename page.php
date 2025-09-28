<?php
/**
 * The template for displaying all pages
 * 
 * 页面模板
 *
 * @package Baurey
 * @since 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <?php baurey_breadcrumb(); ?>
        
        <div class="content-area max-w-4xl mx-auto">
            <?php while ( have_posts() ) : the_post(); ?>
                <article id="page-<?php the_ID(); ?>" <?php post_class( 'baurey-page' ); ?>>
                    <header class="page-header mb-8">
                        <h1 class="page-title text-4xl font-bold text-gray-900">
                            <?php the_title(); ?>
                        </h1>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="page-thumbnail mb-8">
                            <?php the_post_thumbnail( 'baurey-blog-featured', array( 'class' => 'w-full h-64 md:h-96 object-cover rounded-lg' ) ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="page-content prose prose-lg max-w-none">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'baurey' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <?php
                    // 如果页面允许评论
                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                    ?>
                </article>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
