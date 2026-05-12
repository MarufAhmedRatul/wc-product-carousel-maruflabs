<?php
/**
 * Plugin Name: WC Product Carousel MarufLabs
 * Plugin URI:  https://maruflabs.com/
 * Description: A premium WooCommerce Product Carousel widget for Elementor, following theme aesthetics and optimized for mobile.
 * Version:     1.0.2
 * Author:      Maruf Ahmed
 * Author URI:  https://maruflabs.com/
 * Text Domain: wc-product-carousel-maruflabs
 * WC requires at least: 7.0
 * Elementor requires at least: 3.0
 */

defined('ABSPATH') || exit;

define('WCPCML_VERSION', '1.0.2');
define('WCPCML_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WCPCML_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Check dependencies and load plugin
 */
add_action('plugins_loaded', function() {
    
    // Check WooCommerce
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', function() {
            echo '<div class="notice notice-error"><p>' . esc_html__('WC Product Carousel MarufLabs requires WooCommerce to be installed and active.', 'wc-product-carousel-maruflabs') . '</p></div>';
        });
        return;
    }

    // Elementor integration
    if (class_exists('Elementor\Plugin')) {
        add_action('elementor/widgets/register', function($widgets_manager) {
            require_once WCPCML_PLUGIN_DIR . 'includes/class-widget.php';
            if (class_exists('WCPCML_Elementor_Widget')) {
                $widgets_manager->register(new WCPCML_Elementor_Widget());
            }
        });

        add_action('wp_enqueue_scripts', function() {
            wp_enqueue_style('wcpcml-frontend', WCPCML_PLUGIN_URL . 'assets/css/frontend.css', [], WCPCML_VERSION);
            wp_register_style('splide', WCPCML_PLUGIN_URL . 'assets/css/splide.min.css', [], '4.1.4');
            wp_enqueue_script('wcpcml-frontend', WCPCML_PLUGIN_URL . 'assets/js/frontend.js', ['jquery', 'elementor-frontend'], WCPCML_VERSION, true);
            wp_register_script('splide', WCPCML_PLUGIN_URL . 'assets/js/splide.min.js', [], '4.1.4', true);
            wp_register_script('splide-grid', WCPCML_PLUGIN_URL . 'assets/js/splide-extension-grid.min.js', ['splide'], '0.4.1', true);
        });
    }
});

/**
 * Activation/Deactivation
 */
register_activation_hook(__FILE__, 'flush_rewrite_rules');
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
