# Session Configuration Guide

## ✅ Session Settings Applied

### 1. Session Lifetime Configuration

**File: `.env`**
```env
SESSION_LIFETIME=1440      # 24 hours (1440 minutes)
SESSION_EXPIRE_ON_CLOSE=false
SESSION_SECURE_COOKIE=false
SESSION_SAME_SITE=lax
```

**File: `config/session.php`**
- Session lifetime: **1440 minutes (24 hours)**
- Expire on close: **false** (session persists after browser close)
- HTTP Only: **true** (JavaScript cannot access session cookie)
- Same-site: **lax** (CSRF protection)

### 2. Session Activity Tracking

**New Middleware: `UpdateLastActivity.php`**
- Automatically updates `last_activity` timestamp on every request
- Tracks user activity across all guards
- Registered in `Kernel.php` web middleware group

### 3. Session Security Features

#### On Login:
```php
$request->session()->regenerate();           // Prevent session fixation
$request->session()->put('last_activity', time());  // Track activity
```

#### On Logout:
```php
$request->session()->invalidate();           // Destroy session
$request->session()->regenerateToken();     // New CSRF token
```

## 🔧 How Sessions Work Now

### Session Flow:
1. **User logs in** → New session created with 24-hour lifetime
2. **User checks "Remember Me"** → Remember token stored (long-lived)
3. **Every page request** → `last_activity` timestamp updated
4. **After 24 hours of inactivity** → Session expires (requires re-login)
5. **Browser closes** → Session cookie persists (if Remember Me was checked)

### Session Storage:
- **Location**: `storage/framework/sessions/`
- **Format**: File-based session storage
- **Cleanup**: Automatic garbage collection (Laravel handles this)

## 🧪 Testing Session Persistence

### Test 1: Normal Session (Without Remember Me)
1. Login without checking "Remember Me"
2. Navigate through pages for 30 minutes
3. Result: Should stay logged in
4. Close browser → Re-open after 24 hours
5. Result: Should require login (session expired)

### Test 2: Remember Me Session
1. Login WITH "Remember Me" checked
2. Close browser
3. Re-open browser after 1 week
4. Result: Should still be logged in (remember token valid)

### Test 3: Inactivity Timeout
1. Login normally
2. Leave browser idle for 24 hours
3. Try to navigate
4. Result: Session expired, redirect to login

## 🛠️ Troubleshooting

### Issue: Session expires too quickly

**Solution 1: Check environment config**
```bash
php artisan config:clear
php artisan cache:clear
```

**Solution 2: Verify session files are being created**
- Check: `storage/framework/sessions/` has files
- Permissions: Ensure Laravel can write to this directory

**Solution 3: Check PHP session settings**
```bash
php -i | findstr session.gc_maxlifetime
php -i | findstr session.cookie_lifetime
```

### Issue: Session not persisting after browser close

**Check:** 
- `SESSION_EXPIRE_ON_CLOSE=false` in `.env`
- "Remember Me" checkbox is checked during login
- Browser is not in "Private/Incognito" mode
- Browser is not set to clear cookies on close

## 📊 Session Monitoring

### Check Active Sessions:
```bash
# Count session files
dir storage\framework\sessions | measure

# View session content (for debugging)
php artisan tinker
>>> session()->all();
```

### Session Data Structure:
```php
[
    '_token' => 'csrf_token_here',
    'last_activity' => 1234567890,
    'login_web_xxxxx' => 'user_id',  // Auth guard session
    'url' => [...],  // Previous URLs
]
```

## 🔒 Security Considerations

### Session Security Features:
1. ✅ **Session Regeneration** - New session ID after login
2. ✅ **CSRF Protection** - Token validation on all POST requests
3. ✅ **HTTP Only Cookies** - JavaScript cannot access session
4. ✅ **Same-Site Cookies** - CSRF attack mitigation
5. ✅ **Activity Tracking** - Monitor user session activity
6. ✅ **Secure Flag** - Enable when using HTTPS (set `SESSION_SECURE_COOKIE=true`)

## 📝 Best Practices

### For Production (HTTPS):
```env
SESSION_SECURE_COOKIE=true     # Force HTTPS-only cookies
SESSION_SAME_SITE=strict       # Stricter CSRF protection
APP_DEBUG=false                # Disable debug mode
```

### Session Lifetime Recommendations:
- **Admin/Super Admin**: 2-4 hours (120-240 minutes)
- **Staff Users**: 8-12 hours (480-720 minutes)
- **Public Users**: 24 hours (1440 minutes)

### Remember Me Token:
- Valid for: **5 years** (Laravel default)
- Stored in: Database `remember_token` column
- Regenerated: On each "Remember Me" login

## 🚀 Commands

```bash
# Clear all cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Check session config
php artisan tinker
>>> config('session.lifetime')
>>> config('session.expire_on_close')

# Create new session encryption key (if needed)
php artisan key:generate
```

## ✅ Verification Checklist

- [x] Session lifetime set to 1440 minutes (24 hours)
- [x] Session persist after browser close (expire_on_close=false)
- [x] Session regenerated on login (security)
- [x] Last activity tracking implemented
- [x] Remember token working for all guards
- [x] Security headers applied
- [x] CSRF protection enabled
- [x] HTTP-only cookies enabled
- [x] Same-site cookie policy set

---

## 📞 Need Help?

If sessions are still expiring:
1. Check browser console for errors
2. Verify `.env` file is being read (run `php artisan config:clear`)
3. Check Laravel logs: `storage/logs/laravel.log`
4. Verify session files are created in `storage/framework/sessions/`
5. Test with a fresh browser session (clear all cookies)
