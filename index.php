<?php
/**
 * The main template file
 * 
 * 主模板文件，用于显示博客文章列表
 *
 * @package Baurey
 * @since 1.0.0
 */

get_header(); ?>

<main id="main" class="site-main">
    <div class="container mx-auto px-4 py-8">
        <?php baurey_breadcrumb(); ?>
        
        <header class="page-header mb-8">
            <h1 class="page-title text-3xl font-bold text-gray-900">
                <?php baurey_page_title(); ?>
            </h1>
        </header>

        <div class="content-area">
            <?php if ( have_posts() ) : ?>
                <div class="posts-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class( 'baurey-post-card bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="post-thumbnail">
                                    <a href="<?php the_permalink(); ?>" class="block">
                                        <?php the_post_thumbnail( 'baurey-blog-thumbnail', array( 'class' => 'w-full h-48 object-cover' ) ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <div class="post-content p-6">
                                <header class="post-header mb-4">
                                    <?php baurey_post_meta( array( 'show_author' => false, 'show_comments' => false ) ); ?>
                                    
                                    <h2 class="post-title text-xl font-semibold text-gray-900 mb-2">
                                        <a href="<?php the_permalink(); ?>" class="hover:text-gray-600 transition-colors duration-200">
                                            <?php the_title(); ?>
                                        </a>
                                    </h2>
                                </header>
                                
                                <div class="post-excerpt text-gray-600 mb-4">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <footer class="post-footer">
                                    <?php baurey_read_more_link(); ?>
                                </footer>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                
                <div class="pagination-wrapper mt-8">
                    <?php baurey_pagination(); ?>
                </div>
                
            <?php else : ?>
                <div class="no-posts text-center py-12">
                    <h2 class="text-2xl font-semibold text-gray-900 mb-4">
                        <?php esc_html_e( 'No posts found', 'baurey' ); ?>
                    </h2>
                    <p class="text-gray-600">
                        <?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'baurey' ); ?>
                    </p>
                    <?php get_search_form(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
