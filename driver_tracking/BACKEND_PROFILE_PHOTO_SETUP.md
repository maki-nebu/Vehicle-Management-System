# Backend Setup - profile_photo Field

## Overview

The Flutter app expects the login endpoint to return a `profile_photo` field containing a URL to the user's profile image.

## Required Response Format

```json
{
  "id": 1,
  "name": "John Doe",
  "email": "driver@example.com",
  "profile_photo": "https://your-domain.com/storage/profile_photos/user_1.jpg",
  "token": "eyJ0eXAiOiJKV1QiLC...",
  ...other fields...
}
```

## Key Points

1. **profile_photo must be a full URL** (not relative path)
   - ✅ Good: `https://example.com/storage/photo.jpg`
   - ❌ Bad: `/storage/photo.jpg`

2. **Can be null/empty if user has no photo**
   ```json
   "profile_photo": null   // App will generate placeholder
   ```

3. **Alternative nested structures work too**
   ```json
   { "user": { "profile_photo": "..." }, "token": "..." }
   { "driver": { "profile_photo": "..." }, "token": "..." }
   ```

## Laravel Implementation Example

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        
        // Convert relative path to full URL
        $profilePhotoUrl = null;
        if ($user->profile_photo) {
            if (strpos($user->profile_photo, 'http') === false) {
                $profilePhotoUrl = asset('storage/' . $user->profile_photo);
            } else {
                $profilePhotoUrl = $user->profile_photo;
            }
        }
        
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'profile_photo' => $profilePhotoUrl,  // ← IMPORTANT!
            'token' => $user->createToken('auth_token')->plainTextToken,
            // ... other fields
        ], 200);
    }

    return response()->json(['message' => 'Invalid credentials'], 401);
}
```

## Testing with Debug Console

1. Open Flutter app
2. Tap green `<>` button on login screen
3. Click "Send Login Request"
4. Check "Profile Photo URL" section
5. Debug console shows exactly what backend returned

## Status Codes

- `200/201` - Success, return profile_photo
- `401` - Auth failed, don't need profile_photo
- `422` - Validation error, don't need profile_photo
