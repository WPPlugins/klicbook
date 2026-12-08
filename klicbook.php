<?php
/**
 * Plugin Name:       KlicBook
 * Description:       Book management for WooCommerce.
 * Version:           1.0.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            abdarraouf
 * Author URI:        https://profiles.wordpress.org/abdarraouf/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       klicbook
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'KLICBOOK_VERSION', '1.0.0' );
define( 'KLICBOOK_PATH', plugin_dir_path( __FILE__ ) );
define( 'KLICBOOK_URL', plugin_dir_url( __FILE__ ) );

$klicbook_autoload = KLICBOOK_PATH . 'vendor/autoload.php';

if ( ! file_exists( $klicbook_autoload ) ) {
    add_action( 'admin_notices', function () {
        if ( ! current_user_can( 'activate_plugins' ) ) {
            return;
        }
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html__( 'KlicBook: Composer autoloader is missing. Run `composer install` in the plugin directory.', 'klicbook' )
        );
    } );
    return;
}

require_once $klicbook_autoload;

register_activation_hook( __FILE__, function () {
    update_option( 'klicbook_flush_rewrite_rules', '1' );
} );

add_action( 'init', function () {
    if ( get_option( 'klicbook_flush_rewrite_rules' ) ) {
        flush_rewrite_rules();
        delete_option( 'klicbook_flush_rewrite_rules' );
    }
}, 99 );

register_deactivation_hook( __FILE__, function () {
    flush_rewrite_rules();
    delete_option( 'klicbook_flush_rewrite_rules' );
} );

if ( class_exists( 'KlicBook\\Plugin' ) ) {
    KlicBook\Plugin::instance();
}