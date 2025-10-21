<?php
/**
 * REST API Handler for form submissions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Mini_MC_REST_Handler {

     const LIST_ID = 'YOUR_LIST_ID_HERE';
    
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }
    
    public function register_routes() {
        register_rest_route( 'mini-mc/v1', '/subscribe', array(
            'methods'             => 'POST',
            'callback'            => array( $this, 'handle_subscription' ),
            'permission_callback' => array( $this, 'verify_nonce' ),
        ) );
    }
    
    public function verify_nonce( $request ) {
        $nonce = $request->get_header( 'X-WP-Nonce' );
        return wp_verify_nonce( $nonce, 'wp_rest' );
    }
    
    public function handle_subscription( $request ) {
    $email = sanitize_email( $request->get_param( 'email' ) );
    $fname = sanitize_text_field( $request->get_param( 'fname' ) );
    $lname = sanitize_text_field( $request->get_param( 'lname' ) );
    $gdpr  = $request->get_param( 'gdpr_consent' );
    
    // Validate
    if ( empty( $email ) || ! is_email( $email ) ) {
        return new WP_Error( 'invalid_email', 'Please provide a valid email address', array( 'status' => 400 ) );
    }
    
    if ( ! $gdpr ) {
        return new WP_Error( 'gdpr_required', 'You must consent to receive emails', array( 'status' => 400 ) );
    }
    
    // Send to MailChimp
    $mc_api = new Mini_MC_API();
    
    $merge_fields = array();
    if ( ! empty( $fname ) ) {
        $merge_fields['FNAME'] = $fname;
    }
    if ( ! empty( $lname ) ) {
        $merge_fields['LNAME'] = $lname;
    }
    
    // TODO: We need to get the list ID from somewhere
        $list_id = self::LIST_ID;
        
        $result = $mc_api->add_subscriber( $list_id, $email, $merge_fields );
        
        if ( is_wp_error( $result ) ) {
            return $result;
        }
        
        return rest_ensure_response( array(
            'success' => true,
            'message' => 'Thank you for subscribing!'
        ) );
    }
}

new Mini_MC_REST_Handler();