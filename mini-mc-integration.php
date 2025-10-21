<?php
/**
 * Plugin Name: Mini MailChimp Integration
 * Description: Simple MailChimp subscription form block
 * Version: 1.0.0
 * Author: Matt Bedford
 * Text Domain: mini-mc-integration
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'MINI_MC_VERSION', '1.0.0' );
define( 'MINI_MC_PATH', plugin_dir_path( __FILE__ ) );
define( 'MINI_MC_URL', plugin_dir_url( __FILE__ ) );

// Load classes
require_once MINI_MC_PATH . 'includes/class-mailchimp-api.php';
require_once MINI_MC_PATH . 'includes/class-rest-handler.php';

// Register the block
function mini_mc_register_block() {
    register_block_type( MINI_MC_PATH . 'build' );
}
add_action( 'init', 'mini_mc_register_block' );