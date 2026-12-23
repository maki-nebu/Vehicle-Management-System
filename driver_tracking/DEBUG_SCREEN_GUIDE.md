# API Debug Console - User Guide

## Overview

The debug console is a built-in tool in the Flutter app that allows you to see exactly what the backend API is returning, including the raw JSON response and the profile_photo URL. This is essential for troubleshooting login issues and verifying that your backend is returning the correct data.

## How to Access the Debug Console

1. **Open the app** and navigate to the Login Screen
2. **Look at the top-right corner** of the login screen
3. You'll see **two buttons**:
   - 🔴 **Green button with `<>` symbol** = Debug Console (NEW)
   - 🔵 **Cyan/Blue button with gear symbol** = Server Settings

4. **Tap the green `<>` button** to open the API Debug Console

## Using the Debug Console

### Layout

The debug console is organized into several sections:

#### 1. **Server Configuration**
   - Shows the API base URL that the app is currently configured to use
   - Example: `http://192.168.246.201:8000/api`

#### 2. **Test Credentials**
   - Email field (defaults to `driver@example.com`)
   - Password field (defaults to `password`)
   - You can modify these to test different credentials

#### 3. **Action Buttons**
   - **"Send Login Request"** - Makes an actual API call to your backend login endpoint
   - **"Show cURL Command"** - Shows you the equivalent cURL command for testing in terminal

#### 4. **Response Section** (Appears after sending request)

   After you click "Send Login Request", the app will display:

   **a) Status Card**
   - Shows if login was successful or failed
   - Displays the HTTP status code (200, 401, 422, etc.)

   **b) Profile Photo URL** (highlighted in blue)
   - Shows the exact `profile_photo` URL returned from your backend
   - Displays the image if the URL is valid
   - Shows error if the image fails to load
   - Example values you might see:
     - `https://ui-avatars.com/api/?name=John+Doe&background=4C3E9F...`
     - `http://192.168.246.201:8000/storage/profile_photos/user_123.jpg`
     - `null` (if backend didn't return a profile photo)
     - Empty string `""` (if backend returned empty value)

   **c) Full Response (JSON)**
   - Complete JSON response formatted nicely
   - Shows all fields returned by your backend

   **d) Raw Response Body**
   - The exact raw JSON as returned from the server
   - Copy-paste this for debugging or reporting issues

   **e) Response Headers**
   - All HTTP headers returned by the server
   - Useful for checking content-type, authentication, etc.

## Common Scenarios

### Scenario 1: Profile Photo URL is Missing

**Problem**: `profile_photo` field is `null` or empty

**What to check**:
1. Is your backend returning a `profile_photo` field in the login response?
2. Should look like this in the JSON:
   ```json
   {
     "id": 1,
     "name": "John Doe",
     "email": "driver@example.com",
     "profile_photo": "https://example.com/photo.jpg",
     ...other fields...
   }
   ```

3. The debug screen shows exactly what's being returned - compare with expected response

### Scenario 2: Profile Photo URL is Wrong Format

**Problem**: URL is returned but image doesn't load

**What to check**:
1. Is the URL complete? (Should start with `http://` or `https://`)
2. Is the URL valid and accessible?
3. In debug screen, you'll see the image preview fail with an error icon
4. The exact URL is shown above the image preview - try opening it in browser

### Scenario 3: Wrong Status Code (Not 200)

**Problem**: Getting 401 (Unauthorized) or 422 (Validation Error)

**What to check**:
1. Are credentials correct?
2. Is the backend server running?
3. Look at the raw response body for error message
4. Try "Test Server Connection" button in settings first

### Scenario 4: Cannot Reach Server

**Problem**: Request times out or connection fails

**What to check**:
1. Is your backend server running?
2. Is the server URL correct in the Settings?
3. Are you on the same network as the server?
4. Check firewall settings

## Copy cURL Command and Test in Terminal

The debug console shows you the equivalent cURL command:

1. Click **"Show cURL Command"** button
2. The command appears in a code block
3. Copy the entire command
4. Open terminal/command prompt on your computer
5. Paste and run it
6. You'll see the exact same response as the app

**Example cURL output:**
```bash
curl -X POST "http://192.168.246.201:8000/api/mobile/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d "{\"email\":\"driver@example.com\",\"password\":\"password\"}"
```

## Understanding the Response Structure

The backend typically returns one of these structures:

### Success Response (200/201)
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "driver@example.com",
  "phone": "+1234567890",
  "profile_photo": "https://example.com/photo.jpg",
  "token": "abc123def456...",
  "license_number": "DL123456",
  "license_category": "public",
  "license_stage": 1,
  "gender": "Male",
  "company_name": "XYZ Transport",
  "available": 1,
  "assigned_car_id": 104
}
```

### Error Response (401/422)
```json
{
  "message": "Invalid credentials",
  "error": "Unauthorized"
}
```

## Troubleshooting Steps

### Step 1: Verify Backend is Running
1. Use the **"Test Server Connection"** button in Settings
2. It should show "Connected ✓" in green

### Step 2: Check Credentials
1. Open Debug Console
2. Enter email and password
3. Click "Send Login Request"
4. Look at the Status Card - what's the HTTP status?

### Step 3: Inspect Response
1. Scroll down to "Full Response (JSON)"
2. Check if `profile_photo` field exists
3. Check if it's `null`, empty, or has a URL

### Step 4: Test the URL
1. Look at the Profile Photo URL section
2. If it shows a URL, try opening it in your browser
3. If it fails, the URL is invalid
4. If it works, it's a display issue in the app (not the debug console's problem)

### Step 5: Copy Full Response
1. Use the Debug Console to copy the full JSON response
2. Paste it in a text editor
3. Compare with what your backend is supposed to return
4. Check for missing or incorrect fields

## API Response Path for profile_photo

The app looks for `profile_photo` in multiple places in the response (in priority order):

1. Direct field: `response['profile_photo']`
2. Nested in user: `response['user']['profile_photo']`
3. Nested in driver: `response['driver']['profile_photo']`

So if your backend returns:
```json
{
  "user": {
    "profile_photo": "https://example.com/photo.jpg",
    ...
  }
}
```

The app will find it in the "Profile Photo URL" section.

## When to Use Debug Console

✅ **Use it when:**
- Login not working
- Profile photo not showing
- Need to verify what backend is returning
- Backend was recently updated
- Testing different credentials
- Verifying API response structure
- Troubleshooting data display issues

❌ **Don't use it for:**
- Secure credentials (don't share debug screen screenshots with sensitive data)
- Performance testing (it's a debug tool, not optimized for load testing)
- Production debugging (use proper logging on backend)

## Tips & Tricks

1. **Screenshot the response** - Take a screenshot of the Full Response (JSON) for sharing with developers
2. **Compare responses** - Login with different users to see how responses differ
3. **Check headers** - Response Headers section can help diagnose CORS or auth issues
4. **Use cURL in CI/CD** - Copy the cURL command to test your API in automated tests
5. **Monitor status codes** - Different 4xx/5xx codes mean different things:
   - 200 = Success
   - 401 = Authentication failed (wrong credentials)
   - 422 = Validation error (usually wrong email format or missing fields)
   - 500 = Server error

## What If profile_photo Shows in Debug but Not in App?

This usually means:
1. The app code has a bug displaying the photo
2. The profile screen is looking in the wrong place for the URL
3. Image caching issue
4. File permissions issue

**Solution:**
1. Check that the URL shown in debug console is valid
2. Try opening it in browser
3. If it works in browser, the issue is in the app's display logic, not the backend

## Still Having Issues?

1. **Take a screenshot** of the debug console response
2. **Check the error message** in the Raw Response Body
3. **Verify backend logs** - Check what your backend server logged when you sent the request
4. **Test with cURL** - Use the cURL command to test directly from command line
5. **Contact support** - Share the debug console screenshot and cURL output

---

**Happy debugging! 🐛**
