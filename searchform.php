<?php
/**
 * Search form template
 * 
 * 搜索表单模板
 *
 * @package Baurey
 * @since 1.0.0
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <div class="search-form-wrapper relative">
        <label class="screen-reader-text" for="search-field">
            <?php esc_html_e( 'Search for:', 'baurey' ); ?>
        </label>
        <input 
            type="search" 
            id="search-field" 
            class="search-field w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
            placeholder="<?php esc_attr_e( 'Search products...', 'baurey' ); ?>" 
            value="<?php echo get_search_query(); ?>" 
            name="s" 
        />
        <button type="submit" class="search-submit absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
            <i class="fas fa-search"></i>
            <span class="screen-reader-text">
                <?php esc_html_e( 'Search', 'baurey' ); ?>
            </span>
        </button>
    </div>
</form>
