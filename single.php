<?php
/**
 * The template for displaying all single posts
 * 
 * 单篇文章模板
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
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'baurey-single-post' ); ?>>
                    <header class="post-header mb-8">
                        <h1 class="post-title text-4xl font-bold text-gray-900 mb-4">
                            <?php the_title(); ?>
                        </h1>
                        
                        <?php baurey_post_meta(); ?>
                    </header>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="post-thumbnail mb-8">
                            <?php the_post_thumbnail( 'baurey-blog-featured', array( 'class' => 'w-full h-64 md:h-96 object-cover rounded-lg' ) ); ?>
                        </div>
                    <?php endif; ?>

                    <div class="post-content prose prose-lg max-w-none">
                        <?php
                        the_content();

                        wp_link_pages( array(
                            'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'baurey' ),
                            'after'  => '</div>',
                        ) );
                        ?>
                    </div>

                    <footer class="post-footer mt-8 pt-8 border-t border-gray-200">
                        <?php if ( has_tag() ) : ?>
                            <div class="post-tags mb-4">
                                <h3 class="text-sm font-semibold text-gray-900 mb-2">
                                    <?php esc_html_e( 'Tags:', 'baurey' ); ?>
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <?php the_tags( '<span class="tag bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">', '</span><span class="tag bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">', '</span>' ); ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="post-share">
                            <h3 class="text-sm font-semibold text-gray-900 mb-2">
                                <?php esc_html_e( 'Share this post:', 'baurey' ); ?>
                            </h3>
                            <?php baurey_social_share(); ?>
                        </div>
                    </footer>
                </article>

                <!-- Post Navigation -->
                <nav class="post-navigation mt-8 pt-8 border-t border-gray-200">
                    <div class="flex justify-between">
                        <div class="nav-previous">
                            <?php
                            $prev_post = get_previous_post();
                            if ( $prev_post ) :
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" class="flex items-center text-gray-600 hover:text-gray-900">
                                    <i class="fas fa-arrow-left mr-2"></i>
                                    <div>
                                        <span class="text-sm text-gray-500"><?php esc_html_e( 'Previous Post', 'baurey' ); ?></span>
                                        <div class="font-medium"><?php echo esc_html( $prev_post->post_title ); ?></div>
                                    </div>
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <div class="nav-next">
                            <?php
                            $next_post = get_next_post();
                            if ( $next_post ) :
                            ?>
                                <a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" class="flex items-center text-gray-600 hover:text-gray-900">
                                    <div class="text-right">
                                        <span class="text-sm text-gray-500"><?php esc_html_e( 'Next Post', 'baurey' ); ?></span>
                                        <div class="font-medium"><?php echo esc_html( $next_post->post_title ); ?></div>
                                    </div>
                                    <i class="fas fa-arrow-right ml-2"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>

                <?php
                // 相关文章
                $related_posts = get_posts( array(
                    'category__in' => wp_get_post_categories( get_the_ID() ),
                    'numberposts'  => 3,
                    'post__not_in' => array( get_the_ID() ),
                ) );

                if ( $related_posts ) :
                ?>
                    <section class="related-posts mt-12 pt-8 border-t border-gray-200">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">
                            <?php esc_html_e( 'Related Posts', 'baurey' ); ?>
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <?php foreach ( $related_posts as $related_post ) : ?>
                                <article class="related-post bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                    <?php if ( has_post_thumbnail( $related_post->ID ) ) : ?>
                                        <div class="post-thumbnail">
                                            <a href="<?php echo esc_url( get_permalink( $related_post->ID ) ); ?>">
                                                <?php echo get_the_post_thumbnail( $related_post->ID, 'baurey-blog-thumbnail', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="post-content p-4">
                                        <h4 class="post-title text-lg font-semibold text-gray-900 mb-2">
                                            <a href="<?php echo esc_url( get_permalink( $related_post->ID ) ); ?>" class="hover:text-gray-600">
                                                <?php echo esc_html( $related_post->post_title ); ?>
                                            </a>
                                        </h4>
                                        <p class="post-excerpt text-gray-600 text-sm">
                                            <?php echo wp_trim_words( $related_post->post_content, 15 ); ?>
                                        </p>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>

                <?php
                // 评论
                if ( comments_open() || get_comments_number() ) :
                    comments_template();
                endif;
                ?>

            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
