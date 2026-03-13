<?php
// Google OAuth Configuration
// To set up Google OAuth:
// 1. Go to https://console.developers.google.com/
// 2. Create a new project or select existing one
// 3. Enable Google+ API
// 4. Create OAuth 2.0 credentials
// 5. Add your domain to authorized origins
// 6. Replace the client ID below with your actual client ID

define('GOOGLE_CLIENT_ID', '796675389563-e84sgdnaqnkvgp2sohavrfmgs64132c1.apps.googleusercontent.com');

// For development/testing, you can use a demo client ID
// For production, you MUST replace this with your actual Google Client ID

function getGoogleClientId() {
    return GOOGLE_CLIENT_ID;
}

// Verify if Google OAuth is properly configured
function isGoogleOAuthConfigured() {
    return GOOGLE_CLIENT_ID !== '1234567890-abcdefghijklmnopqrstuvwxyz123456.apps.googleusercontent.com';
}

// Get redirect URI
function getGoogleRedirectUri() {
    return 'http://localhost/codematerwa/oauth2callback.php';
}
?>