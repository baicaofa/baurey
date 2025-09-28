<?php
/**
 * Homepage Collections Section
 * 
 * 首页产品系列展示模板部分
 *
 * @package Baurey
 * @since 1.0.0
 */

// 获取自定义字段数据
$collections_title = get_theme_mod( 'baurey_collections_title', __( 'Our Signature Collections', 'baurey' ) );
$collections_enabled = get_theme_mod( 'baurey_collections_enabled', true );

if ( ! $collections_enabled ) {
    return;
}

// 获取产品系列数据
$collections = array(
    array(
        'title' => get_theme_mod( 'baurey_collection_1_title', __( 'Togo Chair', 'baurey' ) ),
        'description' => get_theme_mod( 'baurey_collection_1_description', __( 'Modern leather sofa with French design inspiration', 'baurey' ) ),
        'price' => get_theme_mod( 'baurey_collection_1_price', '$1,299' ),
        'image' => get_theme_mod( 'baurey_collection_1_image', get_theme_file_uri( '/assets/images/togo-chair-collection.jpg' ) ),
        'link' => get_theme_mod( 'baurey_collection_1_link', '#' ),
    ),
    array(
        'title' => get_theme_mod( 'baurey_collection_2_title', __( 'Rattan Chair', 'baurey' ) ),
        'description' => get_theme_mod( 'baurey_collection_2_description', __( 'Handwoven natural rattan with sustainable materials', 'baurey' ) ),
        'price' => get_theme_mod( 'baurey_collection_2_price', '$899' ),
        'image' => get_theme_mod( 'baurey_collection_2_image', get_theme_file_uri( '/assets/images/rattan-chair-collection.jpg' ) ),
        'link' => get_theme_mod( 'baurey_collection_2_link', '#' ),
    ),
    array(
        'title' => get_theme_mod( 'baurey_collection_3_title', __( 'Rattan Series', 'baurey' ) ),
        'description' => get_theme_mod( 'baurey_collection_3_description', __( 'Complete collection of natural woven furniture', 'baurey' ) ),
        'price' => get_theme_mod( 'baurey_collection_3_price', __( 'From $599', 'baurey' ) ),
        'image' => get_theme_mod( 'baurey_collection_3_image', get_theme_file_uri( '/assets/images/rattan-series-collection.jpg' ) ),
        'link' => get_theme_mod( 'baurey_collection_3_link', '#' ),
    ),
);
?>

<section class="signature-collections py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="section-title text-4xl font-bold text-gray-900 mb-4">
                <?php echo esc_html( $collections_title ); ?>
            </h2>
        </div>
        
        <div class="collections-grid grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ( $collections as $index => $collection ) : ?>
                <div class="collection-card product-card group cursor-pointer">
                    <div class="collection-image relative overflow-hidden">
                        <img src="<?php echo esc_url( $collection['image'] ); ?>" 
                             alt="<?php echo esc_attr( $collection['title'] ); ?>"
                             class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300"></div>
                    </div>
                    <div class="collection-content p-6">
                        <h3 class="collection-title text-xl font-semibold text-gray-900 mb-2">
                            <?php echo esc_html( $collection['title'] ); ?>
                        </h3>
                        <p class="collection-description text-gray-600 mb-4">
                            <?php echo esc_html( $collection['description'] ); ?>
                        </p>
                        <div class="collection-price text-2xl font-bold text-baurey-primary mb-4">
                            <?php echo esc_html( $collection['price'] ); ?>
                        </div>
                        <div class="collection-arrow text-gray-400 group-hover:text-baurey-primary transition-colors duration-200">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
