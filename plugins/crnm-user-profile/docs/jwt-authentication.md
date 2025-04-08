# JWT Authentication for WordPress REST API

This document explains how to use the JWT (JSON Web Token) authentication system implemented in the Client Profile plugin.

## Overview

JWT authentication provides a more secure way to authenticate API requests compared to Basic Authentication. Instead of sending username and password with every request, a token is obtained once and then used for subsequent requests.

## How It Works

1. The client authenticates with username and password to obtain a JWT token
2. The client includes this token in the Authorization header of subsequent requests
3. The server validates the token and authenticates the user

## API Endpoints

### Obtain a Token

```
POST /wp-json/crnm/v1/auth/token
```

**Request Body:**
```json
{
  "username": "your_username",
  "password": "your_password"
}
```

**Response:**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "user_id": 1,
  "user_email": "user@example.com",
  "user_nicename": "username",
  "user_display_name": "User Name",
  "expires": 1625097600
}
```

### Validate a Token

```
GET /wp-json/crnm/v1/auth/validate
```

**Headers:**
```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

**Response:**
```json
{
  "code": "jwt_auth_valid_token",
  "message": "Token is valid",
  "data": {
    "status": 200
  }
}
```

## Using the Token

Include the token in the Authorization header of all API requests:

```
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
```

## Security Considerations

1. **Token Expiration**: Tokens expire after 7 days by default. This can be modified using the `crnm_jwt_expiration` filter.
2. **HTTPS**: Always use HTTPS to transmit tokens.
3. **Secret Key**: The secret key used to sign tokens is stored in the WordPress options table. It's automatically generated if not present.

## Example Usage with JavaScript

```javascript
// Obtain a token
async function getToken(username, password) {
  const response = await fetch('/wp-json/crnm/v1/auth/token', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({ username, password }),
  });
  
  return await response.json();
}

// Make an authenticated request
async function makeAuthenticatedRequest(endpoint, token) {
  const response = await fetch(`/wp-json/crnm/v1/${endpoint}`, {
    headers: {
      'Authorization': `Bearer ${token}`,
    },
  });
  
  return await response.json();
}

// Example usage
async function example() {
  // Get token
  const auth = await getToken('username', 'password');
  
  // Use token for subsequent requests
  const profile = await makeAuthenticatedRequest('profile/1', auth.token);
  console.log(profile);
}
```

## Example Usage with PHP

```php
// Obtain a token
function get_token($username, $password) {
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
        return false;
    }
    
    $body = json_decode(wp_remote_retrieve_body($response), true);
    return $body['token'] ?? false;
}

// Make an authenticated request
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
        return false;
    }
    
    return json_decode(wp_remote_retrieve_body($response), true);
}

// Example usage
$token = get_token('username', 'password');
if ($token) {
    $profile = make_authenticated_request('profile/1', $token);
    print_r($profile);
}
``` 