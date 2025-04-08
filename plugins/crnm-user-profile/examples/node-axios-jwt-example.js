/**
 * Example of using JWT Authentication with Node.js and Axios
 * 
 * This file demonstrates how to authenticate with the JWT API using Node.js and Axios,
 * including token refresh functionality when tokens expire.
 */

const axios = require('axios');
const fs = require('fs');
const path = require('path');

// Configuration
const config = {
  baseURL: 'http://your-wordpress-site.com', // Replace with your WordPress site URL
  apiPath: '/wp-json/crnm/v1',
  tokenFilePath: path.join(__dirname, 'token.json'),
  // Token expiration time in seconds (default is 24 hours)
  tokenExpiration: 24 * 60 * 60,
};

// Create an Axios instance with default configuration
const api = axios.create({
  baseURL: `${config.baseURL}${config.apiPath}`,
  headers: {
    'Content-Type': 'application/json',
  },
});

/**
 * Get a JWT token
 * 
 * @param {string} username WordPress username
 * @param {string} password WordPress password
 * @returns {Promise<{token: string, expiration: number}>} JWT token and expiration time
 */
async function getJwtToken(username, password) {
  try {
    const response = await axios.post(`${config.baseURL}${config.apiPath}/auth/token`, {
      username,
      password,
    });
    
    if (response.data && response.data.token) {
      // Calculate expiration time (current time + token expiration)
      const expiration = Math.floor(Date.now() / 1000) + config.tokenExpiration;
      
      return {
        token: response.data.token,
        expiration,
      };
    } else {
      throw new Error('Token not found in response');
    }
  } catch (error) {
    console.error('Error getting token:', error.message);
    if (error.response) {
      console.error('Response data:', error.response.data);
    }
    throw error;
  }
}

/**
 * Validate a JWT token
 * 
 * @param {string} token JWT token
 * @returns {Promise<boolean>} Whether the token is valid
 */
async function validateToken(token) {
  try {
    const response = await axios.get(`${config.baseURL}${config.apiPath}/auth/validate`, {
      headers: {
        'Authorization': `Bearer ${token}`,
      },
    });
    
    return response.data && response.data.code === 'jwt_auth_valid_token';
  } catch (error) {
    console.error('Error validating token:', error.message);
    return false;
  }
}

/**
 * Save token to file
 * 
 * @param {string} token JWT token
 * @param {number} expiration Token expiration timestamp
 */
function saveToken(token, expiration) {
  const tokenData = {
    token,
    expiration,
  };
  
  fs.writeFileSync(config.tokenFilePath, JSON.stringify(tokenData, null, 2));
  console.log('Token saved to file');
}

/**
 * Load token from file
 * 
 * @returns {{token: string, expiration: number} | null} Token data or null if not found
 */
function loadToken() {
  try {
    if (fs.existsSync(config.tokenFilePath)) {
      const tokenData = JSON.parse(fs.readFileSync(config.tokenFilePath, 'utf8'));
      return tokenData;
    }
  } catch (error) {
    console.error('Error loading token:', error.message);
  }
  
  return null;
}

/**
 * Check if token is expired
 * 
 * @param {number} expiration Token expiration timestamp
 * @returns {boolean} Whether the token is expired
 */
function isTokenExpired(expiration) {
  // Add a 5-minute buffer to refresh token before it actually expires
  const bufferTime = 5 * 60; // 5 minutes in seconds
  return Math.floor(Date.now() / 1000) + bufferTime >= expiration;
}

/**
 * Refresh token if needed
 * 
 * @param {string} username WordPress username
 * @param {string} password WordPress password
 * @returns {Promise<{token: string, expiration: number}>} Token data
 */
async function refreshTokenIfNeeded(username, password) {
  const tokenData = loadToken();
  
  // If no token exists or token is expired, get a new one
  if (!tokenData || isTokenExpired(tokenData.expiration)) {
    console.log('Token expired or not found, getting a new one...');
    const newTokenData = await getJwtToken(username, password);
    saveToken(newTokenData.token, newTokenData.expiration);
    return newTokenData;
  }
  
  // Validate the existing token
  const isValid = await validateToken(tokenData.token);
  if (!isValid) {
    console.log('Token is invalid, getting a new one...');
    const newTokenData = await getJwtToken(username, password);
    saveToken(newTokenData.token, newTokenData.expiration);
    return newTokenData;
  }
  
  console.log('Using existing valid token');
  return tokenData;
}

/**
 * Make an authenticated request to the API
 * 
 * @param {string} endpoint API endpoint
 * @param {string} username WordPress username
 * @param {string} password WordPress password
 * @param {string} method HTTP method (default: 'GET')
 * @param {object} data Request data (for POST, PUT, etc.)
 * @returns {Promise<object>} Response data
 */
async function makeAuthenticatedRequest(endpoint, username, password, method = 'GET', data = null) {
  try {
    // Get a valid token
    const tokenData = await refreshTokenIfNeeded(username, password);
    
    // Make the request with the token
    const response = await api({
      method,
      url: endpoint,
      headers: {
        'Authorization': `Bearer ${tokenData.token}`,
      },
      data,
    });
    
    return response.data;
  } catch (error) {
    console.error(`Error making request to ${endpoint}:`, error.message);
    if (error.response) {
      console.error('Response data:', error.response.data);
    }
    throw error;
  }
}

/**
 * Example usage
 */
async function example() {
  const username = 'admin'; // Replace with your username
  const password = 'password'; // Replace with your password
  
  try {
    console.log('Getting user profile...');
    const profile = await makeAuthenticatedRequest('profile/1', username, password);
    console.log('Profile data:', profile);
    
    console.log('Getting all clients...');
    const clients = await makeAuthenticatedRequest('clients', username, password);
    console.log(`Found ${clients.length} clients`);
    
    console.log('Getting all trainers...');
    const trainers = await makeAuthenticatedRequest('trainers', username, password);
    console.log(`Found ${trainers.length} trainers`);
    
    // Example of a POST request
    console.log('Creating a new client...');
    const newClient = await makeAuthenticatedRequest(
      'clients',
      username,
      password,
      'POST',
      {
        name: 'John Doe',
        email: 'john@example.com',
        // Add other client fields as needed
      }
    );
    console.log('New client created:', newClient);
    
  } catch (error) {
    console.error('Error in example:', error.message);
  }
}

/**
 * Example of using the API in an Express.js application
 */
/*
const express = require('express');
const app = express();
const port = 3000;

// Middleware to parse JSON bodies
app.use(express.json());

// Store credentials securely (in a real app, use environment variables)
const credentials = {
  username: 'admin',
  password: 'password',
};

// API endpoint to get user profile
app.get('/api/profile/:id', async (req, res) => {
  try {
    const profile = await makeAuthenticatedRequest(
      `profile/${req.params.id}`,
      credentials.username,
      credentials.password
    );
    res.json(profile);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// API endpoint to get all clients
app.get('/api/clients', async (req, res) => {
  try {
    const clients = await makeAuthenticatedRequest(
      'clients',
      credentials.username,
      credentials.password
    );
    res.json(clients);
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});

// Start the server
app.listen(port, () => {
  console.log(`Server running at http://localhost:${port}`);
});
*/

// Run the example
// example();

module.exports = {
  getJwtToken,
  validateToken,
  refreshTokenIfNeeded,
  makeAuthenticatedRequest,
}; 