<?php
/**
 * JWT Authentication for WordPress REST API
 * 
 * @package CRNM_User_Profile
 */

if (!defined('ABSPATH')) exit;

/**
 * JWT Authentication class
 */
class CRNM_JWT_Auth {
    /**
     * The secret key used to sign the JWT
     * 
     * @var string
     */
    private $secret_key;
    
    /**
     * The token expiration time in seconds (default: 7 days)
     * 
     * @var int
     */
    private $token_expiration;
    
    /**
     * Constructor
     */
    public function __construct() {
        // For testing purposes, use a hardcoded secret key
        
        $this->secret_key = get_option('crnm_jwt_secret_key');
        if (empty($this->secret_key)) {
            $this->secret_key = wp_generate_password(32, true, true);
            update_option('crnm_jwt_secret_key', $this->secret_key);
        }
        
        // Set token expiration (7 days by default)
        $this->token_expiration = apply_filters('crnm_jwt_expiration', 7 * DAY_IN_SECONDS);
        
        // Add REST API authentication filter
        add_filter('rest_authentication_errors', array($this, 'authenticate_jwt_token'), 10);
        
        // Register REST API endpoints
        add_action('rest_api_init', array($this, 'register_jwt_endpoints'));
        
        // Debug REST API initialization
        add_action('init', function() {
            error_log('WordPress init hook fired');
            error_log('REST API enabled: ' . (function_exists('rest_api_init') ? 'yes' : 'no'));
        });
        
        // Debug REST API routes
        add_action('rest_api_init', function() {
            error_log('REST API init hook fired');
            global $wp_rest_server;
            error_log('REST server initialized: ' . (isset($wp_rest_server) ? 'yes' : 'no'));
        }, 9); // Run before our route registration
    }
    
    /**
     * Register JWT authentication endpoints
     */
    public function register_jwt_endpoints() {
        error_log('Registering JWT endpoints');
        
        // Add a simple test endpoint
        register_rest_route('crnm/v1', '/test', array(
            'methods' => 'GET',
            'callback' => function() {
                return array(
                    'status' => 'success',
                    'message' => 'JWT REST API is working',
                );
            },
            'permission_callback' => '__return_true',
        ));
        
        $result = register_rest_route('crnm/v1', '/auth/token', array(
            'methods' => 'POST',
            'callback' => array($this, 'generate_token'),
            'permission_callback' => '__return_true',
            'args' => array(
                'username' => array(
                    'required' => true,
                    'type' => 'string',
                ),
                'password' => array(
                    'required' => true,
                    'type' => 'string',
                ),
            ),
        ));
        
        error_log('JWT token endpoint registration result: ' . ($result ? 'success' : 'failed'));
        
        $result = register_rest_route('crnm/v1', '/auth/validate', array(
            'methods' => 'GET',
            'callback' => array($this, 'validate_token'),
            'permission_callback' => array($this, 'authenticate_jwt_token'),
        ));
        
        error_log('JWT validate endpoint registration result: ' . ($result ? 'success' : 'failed'));
        
        // List all registered routes for debugging
        global $wp_rest_server;
        if (isset($wp_rest_server) && method_exists($wp_rest_server, 'get_routes')) {
            $routes = $wp_rest_server->get_routes();
            error_log('Registered REST routes: ' . print_r(array_keys($routes), true));
        }
    }
    
    /**
     * Generate JWT token
     * 
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response|WP_Error The response object
     */
    public function generate_token($request) {
        $username = $request->get_param('username');
        $password = $request->get_param('password');
        
        // Authenticate user
        $user = wp_authenticate($username, $password);
        
        if (is_wp_error($user)) {
            return new WP_Error(
                'jwt_auth_failed',
                'Invalid credentials',
                array('status' => 403)
            );
        }
        
        // Generate token
        $issued_at = time();
        $not_before = $issued_at;
        $expire = $issued_at + $this->token_expiration;
        
        $token = array(
            'iss' => get_bloginfo('url'),
            'iat' => $issued_at,
            'nbf' => $not_before,
            'exp' => $expire,
            'data' => array(
                'user' => array(
                    'id' => $user->ID,
                    'username' => $user->user_login,
                    'email' => $user->user_email,
                    'roles' => $user->roles,
                ),
            ),
        );
        
        // Encode the token
        $jwt = $this->encode_token($token);
        
        return array(
            'token' => $jwt,
            'user_id' => $user->ID,
            'user_email' => $user->user_email,
            'user_nicename' => $user->user_nicename,
            'user_display_name' => $user->display_name,
            'expires' => $expire,
        );
    }
    
    /**
     * Validate JWT token
     * 
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response The response object
     */
    public function validate_token($request) {
        return array(
            'code' => 'jwt_auth_valid_token',
            'message' => 'Token is valid',
            'data' => array(
                'status' => 200,
            ),
        );
    }
    
    /**
     * Authenticate JWT token
     * 
     * @param WP_Error|null|bool $error The error object
     * @return WP_Error|null|bool The error object
     */
    public function authenticate_jwt_token($error) {
        // If a previous authentication check was applied, pass that result along
        if (true === $error || is_wp_error($error)) {
            return $error;
        }
        
        // Get the authorization header
        $auth_header = $this->get_auth_header();
        
        // If no authorization header, return null
        if (!$auth_header) {
            return null;
        }
        
        // Get the token from the header
        $token = $this->get_token_from_header($auth_header);
        
        // If no token, return null
        if (!$token) {
            return null;
        }
        
        // Decode the token
        $decoded_token = $this->decode_token($token);
        
        // If token is invalid, return error
        if (is_wp_error($decoded_token)) {
            return $decoded_token;
        }
        
        // Set the current user
        $user_id = $decoded_token->data->user->id;
        wp_set_current_user($user_id);
        
        return true;
    }
    
    /**
     * Get the authorization header
     * 
     * @return string|null The authorization header
     */
    private function get_auth_header() {
        $auth_header = null;
        
        // Check for Authorization header
        if (isset($_SERVER['Authorization'])) {
            $auth_header = $_SERVER['Authorization'];
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
        } elseif (function_exists('apache_request_headers')) {
            $request_headers = apache_request_headers();
            if (isset($request_headers['Authorization'])) {
                $auth_header = $request_headers['Authorization'];
            }
        }
        
        return $auth_header;
    }
    
    /**
     * Get the token from the authorization header
     * 
     * @param string $auth_header The authorization header
     * @return string|null The token
     */
    private function get_token_from_header($auth_header) {
        // Check if the header starts with "Bearer "
        if (preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    
    /**
     * Encode a token
     * 
     * @param array $token The token data
     * @return string The encoded token
     */
    private function encode_token($token) {
        // Create header with proper JSON encoding options
        $header = json_encode(array('typ' => 'JWT', 'alg' => 'HS256'), JSON_UNESCAPED_UNICODE);
        error_log('Header JSON: ' . $header);
        
        // Encode header
        $header_encoded = $this->base64url_encode($header);
        error_log('Header encoded: ' . $header_encoded);
        
        // Create payload with proper JSON encoding options
        $payload = json_encode($token, JSON_UNESCAPED_UNICODE);
        error_log('Payload JSON: ' . $payload);
        
        // Encode payload
        $payload_encoded = $this->base64url_encode($payload);
        error_log('Payload encoded: ' . $payload_encoded);
        
        // Create signature
        $signature_input = $header_encoded . '.' . $payload_encoded;
        error_log('Signature input: ' . $signature_input);
        error_log('Secret key length: ' . strlen($this->secret_key));
        
        $signature = hash_hmac('sha256', $signature_input, $this->secret_key, true);
        $signature_encoded = $this->base64url_encode($signature);
        error_log('Signature encoded: ' . $signature_encoded);
        
        // Combine parts
        $jwt = $header_encoded . '.' . $payload_encoded . '.' . $signature_encoded;
        error_log('Final JWT: ' . $jwt);
        
        return $jwt;
    }
    
    /**
     * Decode a token
     * 
     * @param string $token The encoded token
     * @return object|WP_Error The decoded token or error
     */
    private function decode_token($token) {
        error_log('Decoding token: ' . $token);
        
        $token_parts = explode('.', $token);
        error_log('Token parts count: ' . count($token_parts));
        
        if (count($token_parts) != 3) {
            return new WP_Error(
                'jwt_auth_invalid_token',
                'Invalid token format',
                array('status' => 403)
            );
        }
        
        // Decode header
        $header_encoded = $token_parts[0];
        error_log('Header encoded: ' . $header_encoded);
        
        $header_decoded = $this->base64url_decode($header_encoded);
        error_log('Header decoded length: ' . strlen($header_decoded));
        
        // No need to base64_decode again, the header_decoded is already decoded
        $header = $header_decoded;
        error_log('Header: ' . $header);
        
        // Decode payload
        $payload_encoded = $token_parts[1];
        error_log('Payload encoded: ' . $payload_encoded);
        
        $payload_decoded = $this->base64url_decode($payload_encoded);
        error_log('Payload decoded length: ' . strlen($payload_decoded));
        
        // No need to base64_decode again, the payload_decoded is already decoded
        $payload = $payload_decoded;
        error_log('Payload: ' . $payload);
        
        // Decode signature
        $signature_encoded = $token_parts[2];
        error_log('Signature encoded: ' . $signature_encoded);
        
        $signature = $this->base64url_decode($signature_encoded);
        error_log('Signature decoded length: ' . strlen($signature));
        
        // Verify signature
        $signature_input = $header_encoded . '.' . $payload_encoded;
        error_log('Signature input for verification: ' . $signature_input);
        
        $valid_signature = hash_hmac('sha256', $signature_input, $this->secret_key, true);
        $valid_signature_encoded = $this->base64url_encode($valid_signature);
        error_log('Valid signature encoded: ' . $valid_signature_encoded);
        
        if ($signature_encoded !== $valid_signature_encoded) {
            error_log('Signature mismatch!');
            error_log('Expected: ' . $valid_signature_encoded);
            error_log('Received: ' . $signature_encoded);
            
            return new WP_Error(
                'jwt_auth_invalid_token',
                'Invalid token signature',
                array('status' => 403)
            );
        }
        
        // Decode payload with proper JSON decoding options
        $payload_obj = json_decode($payload, false, 512, JSON_UNESCAPED_UNICODE);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('JSON decode error: ' . json_last_error_msg());
            error_log('Payload that failed to decode: ' . $payload);
            return new WP_Error(
                'jwt_auth_invalid_token',
                'Invalid token payload: ' . json_last_error_msg(),
                array('status' => 403)
            );
        }
        
        // Check if token is expired
        if (isset($payload_obj->exp) && $payload_obj->exp < time()) {
            return new WP_Error(
                'jwt_auth_expired_token',
                'Token has expired',
                array('status' => 403)
            );
        }
        
        return $payload_obj;
    }
    
    /**
     * Base64URL encode
     * 
     * @param string $data The data to encode
     * @return string The encoded data
     */
    private function base64url_encode($data) {
        // Ensure the data is properly encoded as UTF-8
        if (is_string($data)) {
            $data = utf8_encode($data);
        }
        
        // Encode to base64 and make URL-safe
        $encoded = base64_encode($data);
        $encoded = strtr($encoded, '+/', '-_');
        $encoded = rtrim($encoded, '=');
        
        return $encoded;
    }
    
    /**
     * Base64URL decode
     * 
     * @param string $data The data to decode
     * @return string The decoded data
     */
    private function base64url_decode($data) {
        // Add padding
        $padding = strlen($data) % 4;
        if ($padding) {
            $data .= str_repeat('=', 4 - $padding);
        }
        
        // Replace URL-safe characters
        $data = strtr($data, '-_', '+/');
        
        // Decode
        $decoded = base64_decode($data);
        
        // Convert from UTF-8 if needed
        if (function_exists('mb_detect_encoding') && mb_detect_encoding($decoded, 'UTF-8', true)) {
            $decoded = utf8_decode($decoded);
        }
        
        return $decoded;
    }
}

/**
 * Initialize the JWT authentication
 * This function is hooked to 'init' to ensure WordPress is fully loaded
 */
function crnm_init_jwt_auth() {
    global $crnm_jwt_auth;
    $crnm_jwt_auth = new CRNM_JWT_Auth();
}
add_action('init', 'crnm_init_jwt_auth'); 