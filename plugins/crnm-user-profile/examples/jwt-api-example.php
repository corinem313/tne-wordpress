<?php
/**
 * Example of using JWT Authentication with the Client Profile API
 * 
 * This file demonstrates how to authenticate with the JWT API and then
 * use the token to access protected endpoints.
 */

// Include WordPress
require_once('../../../wp-load.php');

/**
 * Get a JWT token
 * 
 * @param string $username WordPress username
 * @param string $password WordPress password
 * @return string|false JWT token or false on failure
 */
function get_jwt_token($username, $password) {
    $response = wp_remote_post(
        rest_url('crnm/v1/auth/token'),
        array(
            'body' => array(
                'username' => $username,
                'password' => $password,
            ),
        )
    );
    
    if (is_wp_error($response)) {
        echo "Error getting token: " . $response->get_error_message() . "\n";
        return false;
    }
    
    $body = json_decode(wp_remote_retrieve_body($response), true);
    
    if (isset($body['token'])) {
        return $body['token'];
    } else {
        echo "Error in response: " . print_r($body, true) . "\n";
        return false;
    }
}

/**
 * Make an authenticated request to the API
 * 
 * @param string $endpoint API endpoint
 * @param string $token JWT token
 * @return array|false Response data or false on failure
 */
function make_authenticated_request($endpoint, $token) {
    $response = wp_remote_get(
        rest_url("crnm/v1/$endpoint"),
        array(
            'headers' => array(
                'Authorization' => "Bearer $token",
            ),
        )
    );
    
    if (is_wp_error($response)) {
        echo "Error making request: " . $response->get_error_message() . "\n";
        return false;
    }
    
    $body = json_decode(wp_remote_retrieve_body($response), true);
    return $body;
}

/**
 * Validate a JWT token
 * 
 * @param string $token JWT token
 * @return bool Whether the token is valid
 */
function validate_token($token) {
    $response = wp_remote_get(
        rest_url('crnm/v1/auth/validate'),
        array(
            'headers' => array(
                'Authorization' => "Bearer $token",
            ),
        )
    );
    
    if (is_wp_error($response)) {
        echo "Error validating token: " . $response->get_error_message() . "\n";
        return false;
    }
    
    $body = json_decode(wp_remote_retrieve_body($response), true);
    return isset($body['code']) && $body['code'] === 'jwt_auth_valid_token';
}

// Example usage
$username = 'admin'; // Replace with your username
$password = 'password'; // Replace with your password

echo "Getting JWT token...\n";
$token = get_jwt_token($username, $password);

if ($token) {
    echo "Token obtained successfully!\n";
    echo "Token: " . substr($token, 0, 20) . "...\n\n";
    
    echo "Validating token...\n";
    if (validate_token($token)) {
        echo "Token is valid!\n\n";
        
        echo "Getting user profile...\n";
        $profile = make_authenticated_request('profile/1', $token);
        if ($profile) {
            echo "Profile data:\n";
            print_r($profile);
        }
        
        echo "\nGetting all clients...\n";
        $clients = make_authenticated_request('clients', $token);
        if ($clients) {
            echo "Found " . count($clients) . " clients\n";
            // Uncomment to see full client data
            // print_r($clients);
        }
        
        echo "\nGetting all trainers...\n";
        $trainers = make_authenticated_request('trainers', $token);
        if ($trainers) {
            echo "Found " . count($trainers) . " trainers\n";
            // Uncomment to see full trainer data
            // print_r($trainers);
        }
    } else {
        echo "Token validation failed!\n";
    }
} else {
    echo "Failed to get token!\n";
} 