# Workout Profile Manager

A comprehensive WordPress plugin for managing trainer-client workout relationships, including profile management, workout routines, and muscle tracking. Features secure API access for workout data management and JWT Authentication.

## Features

- Trainer and client profile management
- Workout routine creation and tracking
- Muscle group tracking and management
- Frontend login and registration
- Secure API endpoints for workout data
- JWT Authentication for REST API
- JSON Basic Authentication (legacy)

## JWT Authentication

The plugin now includes JWT (JSON Web Token) authentication for the REST API, which is more secure than the previous Basic Authentication method.

### How to Use JWT Authentication

1. **Obtain a Token**:
   ```
   POST /wp-json/crnm/v1/auth/token
   ```
   With body:
   ```json
   {
     "username": "your_username",
     "password": "your_password"
   }
   ```

2. **Use the Token**:
   Include the token in the Authorization header of all API requests:
   ```
   Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
   ```

3. **Validate a Token**:
   ```
   GET /wp-json/crnm/v1/auth/validate
   ```
   With the Authorization header.

### Security Considerations

- Tokens expire after 7 days by default
- Always use HTTPS to transmit tokens
- The secret key used to sign tokens is stored in the WordPress options table

## API Endpoints

The plugin provides several REST API endpoints:

- `/wp-json/crnm/v1/profile/{id}` - Get a user profile
- `/wp-json/crnm/v1/clients` - Get all clients
- `/wp-json/crnm/v1/muscles` - Get all muscles
- `/wp-json/crnm/v1/routines` - Get all routines
- `/wp-json/crnm/v1/workouts` - Get workouts by client
- `/wp-json/crnm/v1/trainers` - Get all trainers

## Examples

See the `examples` directory for examples of how to use the JWT authentication with PHP and JavaScript.

## Documentation

See the `docs` directory for more detailed documentation on the JWT authentication system.

## Security Improvements

The JWT authentication system provides several security improvements over the previous Basic Authentication:

1. **Token-based Authentication**: Instead of sending username and password with every request, a token is obtained once and then used for subsequent requests.

2. **Token Expiration**: Tokens expire after a set period (7 days by default), reducing the risk of token theft.

3. **Signature Verification**: Tokens are signed with a secret key, ensuring they haven't been tampered with.

4. **No Password Transmission**: Passwords are only sent once during token generation, not with every request.

## Future Improvements

- Add rate limiting to prevent brute force attacks
- Implement refresh tokens for longer sessions
- Add more granular permission controls
- Implement OAuth 2.0 for third-party applications 