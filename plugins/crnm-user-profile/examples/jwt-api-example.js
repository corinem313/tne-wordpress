/**
 * Example of using JWT Authentication with the Client Profile API
 * 
 * This file demonstrates how to authenticate with the JWT API and then
 * use the token to access protected endpoints.
 */

/**
 * Get a JWT token
 * 
 * @param {string} username WordPress username
 * @param {string} password WordPress password
 * @returns {Promise<string>} JWT token
 */
async function getJwtToken(username, password) {
    try {
        const response = await fetch('/wp-json/crnm/v1/auth/token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ username, password }),
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        return data.token;
    } catch (error) {
        console.error('Error getting token:', error);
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
        const response = await fetch('/wp-json/crnm/v1/auth/validate', {
            headers: {
                'Authorization': `Bearer ${token}`,
            },
        });
        
        if (!response.ok) {
            return false;
        }
        
        const data = await response.json();
        return data.code === 'jwt_auth_valid_token';
    } catch (error) {
        console.error('Error validating token:', error);
        return false;
    }
}

/**
 * Make an authenticated request to the API
 * 
 * @param {string} endpoint API endpoint
 * @param {string} token JWT token
 * @returns {Promise<object>} Response data
 */
async function makeAuthenticatedRequest(endpoint, token) {
    try {
        const response = await fetch(`/wp-json/crnm/v1/${endpoint}`, {
            headers: {
                'Authorization': `Bearer ${token}`,
            },
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error(`Error making request to ${endpoint}:`, error);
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
        console.log('Getting JWT token...');
        const token = await getJwtToken(username, password);
        
        console.log('Token obtained successfully!');
        console.log(`Token: ${token.substring(0, 20)}...`);
        
        console.log('Validating token...');
        const isValid = await validateToken(token);
        
        if (isValid) {
            console.log('Token is valid!');
            
            console.log('Getting user profile...');
            const profile = await makeAuthenticatedRequest('profile/1', token);
            console.log('Profile data:', profile);
            
            console.log('Getting all clients...');
            const clients = await makeAuthenticatedRequest('clients', token);
            console.log(`Found ${clients.length} clients`);
            // Uncomment to see full client data
            // console.log('Clients:', clients);
            
            console.log('Getting all trainers...');
            const trainers = await makeAuthenticatedRequest('trainers', token);
            console.log(`Found ${trainers.length} trainers`);
            // Uncomment to see full trainer data
            // console.log('Trainers:', trainers);
        } else {
            console.log('Token validation failed!');
        }
    } catch (error) {
        console.error('Error in example:', error);
    }
}

// Run the example
// example();

/**
 * Example of storing and retrieving the token from localStorage
 */
function storeToken(token) {
    localStorage.setItem('jwt_token', token);
}

function getStoredToken() {
    return localStorage.getItem('jwt_token');
}

function removeStoredToken() {
    localStorage.removeItem('jwt_token');
}

/**
 * Example of a login function that stores the token
 */
async function login(username, password) {
    try {
        const token = await getJwtToken(username, password);
        storeToken(token);
        return token;
    } catch (error) {
        console.error('Login failed:', error);
        throw error;
    }
}

/**
 * Example of a logout function that removes the token
 */
function logout() {
    removeStoredToken();
}

/**
 * Example of checking if the user is logged in
 */
async function isLoggedIn() {
    const token = getStoredToken();
    if (!token) {
        return false;
    }
    
    return await validateToken(token);
}

/**
 * Example of making an authenticated request using the stored token
 */
async function apiRequest(endpoint) {
    const token = getStoredToken();
    if (!token) {
        throw new Error('Not logged in');
    }
    
    return await makeAuthenticatedRequest(endpoint, token);
}

/* 
 * Example of a React/JavaScript application using these functions
 * 
 * import React, { useState, useEffect } from 'react';
 * 
 * function App() {
 *     const [isAuthenticated, setIsAuthenticated] = useState(false);
 *     const [username, setUsername] = useState('');
 *     const [password, setPassword] = useState('');
 *     const [error, setError] = useState('');
 *     
 *     useEffect(() => {
 *         // Check if user is already logged in
 *         isLoggedIn().then(setIsAuthenticated);
 *     }, []);
 *     
 *     const handleLogin = async (e) => {
 *         e.preventDefault();
 *         try {
 *             await login(username, password);
 *             setIsAuthenticated(true);
 *             setError('');
 *         } catch (error) {
 *             setError('Login failed: ' + error.message);
 *         }
 *     };
 *     
 *     const handleLogout = () => {
 *         logout();
 *         setIsAuthenticated(false);
 *     };
 *     
 *     if (isAuthenticated) {
 *         return (
 *             <div>
 *                 <h1>Welcome!</h1>
 *                 <button onClick={handleLogout}>Logout</button>
 *                 {}
 *             </div>
 *         );
 *     }
 *     
 *     return (
 *         <div>
 *             <h1>Login</h1>
 *             {error && <p style={{ color: 'red' }}>{error}</p>}
 *             <form onSubmit={handleLogin}>
 *                 <div>
 *                     <label>Username:</label>
 *                     <input
 *                         type="text"
 *                         value={username}
 *                         onChange={(e) => setUsername(e.target.value)}
 *                     />
 *                 </div>
 *                 <div>
 *                     <label>Password:</label>
 *                     <input
 *                         type="password"
 *                         value={password}
 *                         onChange={(e) => setPassword(e.target.value)}
 *                     />
 *                 </div>
 *                 <button type="submit">Login</button>
 *             </form>
 *         </div>
 *     );
 * }
 * 
 * export default App;
 */ 