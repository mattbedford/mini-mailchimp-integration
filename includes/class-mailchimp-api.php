<?php
/**
 * MailChimp API Handler
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Mini_MC_API {
    
    private $api_key;
    private $data_center;
    private $api_url;
    
    public function __construct() {
        $this->api_key = get_option( 'mailchimp_api_secret' );
        
        if ( $this->api_key ) {
            // Extract data center from API key (format: xxxxx-us19)
            $parts = explode( '-', $this->api_key );
            $this->data_center = isset( $parts[1] ) ? $parts[1] : 'us1';
            $this->api_url = "https://{$this->data_center}.api.mailchimp.com/3.0/";
        }
    }
    
    public function add_subscriber( $list_id, $email, $merge_fields = array() ) {
        
        if ( empty( $this->api_key ) ) {
            return new WP_Error( 'no_api_key', 'MailChimp API key not configured' );
        }
        
        $endpoint = $this->api_url . "lists/{$list_id}/members";
        
        $data = array(
            'email_address' => $email,
            'status'        => 'subscribed',
        );
        
        if ( ! empty( $merge_fields ) ) {
            $data['merge_fields'] = $merge_fields;
        }
        
        $response = wp_remote_post( $endpoint, array(
            'headers' => array(
                'Authorization' => 'Basic ' . base64_encode( 'user:' . $this->api_key ),
                'Content-Type'  => 'application/json',
            ),
            'body'    => wp_json_encode( $data ),
            'timeout' => 15,
        ) );
        
        if ( is_wp_error( $response ) ) {
            return $response;
        }
        
        $body = json_decode( wp_remote_retrieve_body( $response ), true );
        $code = wp_remote_retrieve_response_code( $response );
        
        if ( $code !== 200 ) {
            $error_message = isset( $body['detail'] ) ? $body['detail'] : 'Unknown error';
            return new WP_Error( 'mailchimp_error', $error_message, array( 'status' => $code ) );
        }
        
        return $body;
    }
}