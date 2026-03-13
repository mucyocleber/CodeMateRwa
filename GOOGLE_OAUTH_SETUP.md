# Google OAuth Setup Guide

**Current Status**: Google OAuth is temporarily disabled with helpful setup messages.

To enable Google Sign-In for your CodeMateRwa website, follow these steps:

## Quick Setup (5 minutes)

### 1. Create Google Cloud Project
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project (e.g., "CodeMateRwa")
3. Enable **Google Identity Services API**

### 2. Create OAuth 2.0 Credentials
1. Go to **APIs & Services** > **Credentials**
2. Click **Create Credentials** > **OAuth 2.0 Client IDs**
3. Choose **Web application**
4. Add authorized origins:
   - `http://localhost` (for local development)
   - `http://localhost:3000` (if using different port)
   - Your production domain
5. **Copy the Client ID** (looks like: `123456789-abc123.apps.googleusercontent.com`)

### 3. Update Configuration
1. Open `config/google-config.php`
2. Replace the client ID:
   ```php
   define('GOOGLE_CLIENT_ID', 'YOUR_ACTUAL_CLIENT_ID_HERE');
   ```
3. Open `includes/auth-modals.php`
4. Update the JavaScript client ID (around line 850):
   ```javascript
   client_id: 'YOUR_ACTUAL_CLIENT_ID_HERE',
   ```

### 4. Enable Google OAuth
1. In `includes/auth-modals.php`, replace the error messages with:
   ```javascript
   function loginWithGoogle() {
       if (typeof google !== 'undefined' && google.accounts) {
           google.accounts.id.prompt();
       } else {
           showError('login', 'Google Sign-In is loading...');
       }
   }
   ```

## Testing
1. Refresh your website
2. Click "Continue with Google"
3. Google sign-in popup should appear

## Common Issues
- **400 Error**: Usually means client ID is incorrect or domain not authorized
- **"Google Sign-In is not available"**: Check if script is loading
- **"Invalid client ID"**: Verify client ID matches exactly

## Production Notes
- Use environment variables for client ID
- Add your production domain to authorized origins
- Consider using Google's One Tap sign-in for better UX