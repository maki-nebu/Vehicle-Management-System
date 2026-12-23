# Complete Profile Photo Testing Procedure

## Step-by-Step Fix and Test

### Step 1: Database Update
**Goal**: Ensure makda driver has profile_photo set to `drivers/makda_profile.jpg`

**Option A - PhpMyAdmin (Visual)**
1. Open browser: `http://192.168.8.170/phpmyadmin`
2. Select database: `final1`
3. Select table: `drivers`
4. Find row where `email = 'makda@gmail.com'`
5. Edit the `profile_photo` column
6. Change to: `drivers/makda_profile.jpg`
7. Click Save

**Option B - SQL Command (if MySQL is accessible)**
```sql
UPDATE drivers 
SET profile_photo = 'drivers/makda_profile.jpg' 
WHERE email = 'makda@gmail.com';
```

**Verification**: Check that column has value `drivers/makda_profile.jpg`

---

### Step 2: Verify File Exists
The profile photo file must exist at:
```
storage/app/public/drivers/makda_profile.jpg
```

**Status**: ✓ File exists and is ready

---

### Step 3: Verify Storage Link
Laravel needs a symlink from `public/storage` to `storage/app/public`

**Check if link exists**:
1. Navigate to project root
2. Check if `public/storage` exists and is a symlink

**If not, create it**:
```bash
php artisan storage:link
```

---

### Step 4: Test API Response
Once database is updated, test the API:

**Windows PowerShell**:
```powershell
$body = @{email = "makda@gmail.com"; password = "password"} | ConvertTo-Json
$response = Invoke-WebRequest -Uri "http://192.168.8.170:8000/api/mobile/login" -Method POST -ContentType "application/json" -Body $body -UseBasicParsing
$response.Content | ConvertFrom-Json | ConvertTo-Json -Depth 5
```

**Expected output** should include:
```json
{
  "id": 8,
  "name": "Makda Nebyu",
  "email": "makda@gmail.com",
  "profile_photo": "http://192.168.8.170:8000/storage/drivers/makda_profile.jpg",
  "phone": "+251911234567",
  "company_name": "ITDB",
  "token": "mobile_..."
}
```

---

### Step 5: Test Image URL
Once API returns the profile_photo URL, test if the image is accessible:

```powershell
$imageUrl = "http://192.168.8.170:8000/storage/drivers/makda_profile.jpg"
$response = Invoke-WebRequest -Uri $imageUrl -UseBasicParsing
Write-Host "Status: $($response.StatusCode)"
Write-Host "Content-Type: $($response.Headers['Content-Type'])"
Write-Host "Size: $($response.RawContentLength) bytes"
```

**Expected**: Status 200, Content-Type: image/jpeg

---

### Step 6: Clear Flutter App Cache
```bash
cd c:\Users\user\Desktop\driver_tracking
flutter clean
```

---

### Step 7: Rebuild and Run
```bash
flutter run
```

---

### Step 8: Test in App
1. Wait for app to load on device
2. Go to login screen
3. Enter credentials:
   - Email: `makda@gmail.com`
   - Password: `password`
4. Tap login
5. App should navigate to dashboard
6. Open drawer (hamburger menu)
7. **LOOK**: Top of drawer should show profile photo (not just "M" initial)

---

## Debugging Checklist

If profile photo still doesn't display:

- [ ] Database updated? Check `profile_photo` column for makda row
- [ ] File exists? Verify at `storage/app/public/drivers/makda_profile.jpg`
- [ ] Storage link created? Check if `public/storage` exists
- [ ] API returns profile_photo? Test API endpoint in Step 4
- [ ] Image URL accessible? Test image URL directly in Step 5
- [ ] Flutter app cleared? Run `flutter clean`
- [ ] App rebuilt? Run `flutter run` after clean
- [ ] Check network? Phone and PC on same WiFi (192.168.8.x)
- [ ] Check IP? Use PC IP `192.168.8.170` (not other IPs)

---

## API Code Changed
**File**: `Vehicle Management System/.../routes/api.php`
**Route**: `/api/mobile/login` (inside `Route::prefix('mobile')`)
**Change**: Added `profile_photo` field to response with full URL conversion

**Code snippet**:
```php
// Build profile photo URL if it exists
$profilePhotoUrl = null;
if (!empty($driver->profile_photo)) {
    if (strpos($driver->profile_photo, 'http') === 0) {
        $profilePhotoUrl = $driver->profile_photo;
    } else {
        $profilePhotoUrl = asset('storage/' . $driver->profile_photo);
    }
}

// In response array:
'profile_photo' => $profilePhotoUrl,
```

---

## Files Involved
1. **Backend**: `routes/api.php` - Login route ✓ UPDATED
2. **Database**: `final1`.`drivers` - profile_photo column ⏳ NEEDS UPDATE
3. **Storage**: `storage/app/public/drivers/makda_profile.jpg` ✓ EXISTS
4. **Flutter Model**: `lib/models/user_model.dart` - profilePhotoUrl getter ✓ OK
5. **Flutter UI**: `lib/screens/dashboard_screen.dart` - Drawer display ✓ OK

---

## Key Points
- The profile photo is **now** being returned by the API ✓
- The database **needs** the correct profile_photo path value
- The file **already** exists in the storage directory ✓
- The Flutter app will **automatically** use the URL once database is updated

**Next Action**: Update the database with `drivers/makda_profile.jpg` for makda@gmail.com
