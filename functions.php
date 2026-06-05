<?php

// Theme setup
function snowboard_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ]);

    register_nav_menus([
        'primary' => __('Primary Menu', 'snowboard-theme'),
    ]);
}
add_action('after_setup_theme', 'snowboard_setup');

// Enqueue styles and scripts
function snowboard_scripts() {
    wp_enqueue_style(
        'snowboard-style',
        get_stylesheet_uri(),
        [],
        '1.0.0'
    );
    wp_enqueue_script(
        'snowboard-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'snowboard_scripts');

// WooCommerce - remove default wrappers
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

add_action('woocommerce_before_main_content', function() {
    echo '<main id="main-content" class="woo-main">';
});

add_action('woocommerce_after_main_content', function() {
    echo '</main>';
});

// Add ACF snowboard specs to product page
function snowboard_display_specs() {
    global $post;
    
    $board_length  = get_field('board_length', $post->ID);
    $skill_level   = get_field('skill_level', $post->ID);
    $terrain_type  = get_field('terrain_type', $post->ID);
    $flex_rating   = get_field('flex_rating', $post->ID);
    $core_material = get_field('core_material', $post->ID);
    $weight_limit  = get_field('weight_limit', $post->ID);

    if (!$board_length && !$skill_level) return;

    echo '<div class="snowboard-specs">';
    echo '<h3 class="snowboard-specs__title">Tech Specs</h3>';
    echo '<table class="snowboard-specs__table">';
    
    $specs = [
        'Board Length'  => $board_length,
        'Skill Level'   => $skill_level,
        'Terrain Type'  => $terrain_type,
        'Flex Rating'   => $flex_rating ? $flex_rating . '/10' : '',
        'Core Material' => $core_material,
        'Weight Limit'  => $weight_limit,
    ];

    foreach ($specs as $label => $value) {
        if (!$value) continue;
        echo '<tr>';
        echo '<td class="spec-label">' . esc_html($label) . '</td>';
        echo '<td class="spec-value">' . esc_html($value) . '</td>';
        echo '</tr>';
    }

    echo '</table>';
    echo '</div>';
}
add_action('woocommerce_after_single_product_summary', 'snowboard_display_specs', 5);

// Custom excerpt length
add_filter('excerpt_length', fn() => 20);

add_filter('woocommerce_show_page_title', '__return_true');

function snowboard_remove_sidebar() {
    remove_action(
        'woocommerce_sidebar',
        'woocommerce_get_sidebar',
        10
    );
}
add_action('init', 'snowboard_remove_sidebar');

// Force related products to show 4 columns
add_filter('woocommerce_output_related_products_args', function($args) {
    $args['posts_per_page'] = 4;
    $args['columns'] = 4;
    return $args;
});

function snowboard_enqueue_styles() {
    wp_enqueue_style(
        'theme-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        '1.0'
    );

    if ( is_account_page() ) {
        wp_enqueue_style(
            'theme-my-account',
            get_template_directory_uri() . '/assets/css/my-account.css',
            ['theme-main'],
            '1.0'
        );
    }

    if ( is_cart() ) {
        wp_enqueue_style(
            'theme-cart',
            get_template_directory_uri() . '/assets/css/cart.css',
            ['theme-main'],
            '1.0'
        );
    }

    if ( is_checkout() ) {
        wp_enqueue_style(
            'theme-checkout',
            get_template_directory_uri() . '/assets/css/checkout.css',
            ['theme-main'],
            '1.0'
        );
    }
}

add_action('wp_enqueue_scripts', 'snowboard_enqueue_styles');