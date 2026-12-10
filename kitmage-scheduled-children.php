<?php
/**
 * Plugin Name: KitMage Scheduled Children
 * Description: An Elementor grid of published and scheduled child posts with automatic release countdowns, plus a post metadata shortcode.
 * Version: 1.0.4
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * Author: KitMage
 * Text Domain: kitmage-scheduled-children
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'KMSC_VERSION', '1.0.4' );

add_action( 'init', function () {
    wp_register_style( 'kmsc-grid', plugins_url( 'assets/grid.css', __FILE__ ), array(), KMSC_VERSION );
    wp_register_script( 'kmsc-grid', plugins_url( 'assets/grid.js', __FILE__ ), array( 'wp-i18n' ), KMSC_VERSION, true );
} );

add_action( 'elementor/widgets/register', function ( $manager ) {
    require_once __DIR__ . '/includes/widget.php';
    $manager->register( new KMSC_Widget() );
} );

add_action( 'admin_notices', function () {
    if ( ! did_action( 'elementor/loaded' ) && current_user_can( 'activate_plugins' ) ) {
        echo '<div class="notice notice-warning"><p>' . esc_html__( 'KitMage Scheduled Children requires Elementor to display its grid widget. Activate Elementor to use it.', 'kitmage-scheduled-children' ) . '</p></div>';
    }
} );

require_once __DIR__ . '/includes/parents.php';
require_once __DIR__ . '/includes/grid.php';

require_once __DIR__ . '/includes/magic-meta.php';
