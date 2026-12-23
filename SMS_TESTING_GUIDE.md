# ✅ SMS ETHIOPIA - TESTING GUIDE

## 🔧 Setup Complete!

### Files Updated:
1. ✅ `.env` - Added `SMSETHIOPIA_API_KEY`
2. ✅ `config/services.php` - Added SMS Ethiopia config
3. ✅ `app/Services/SmsService.php` - Updated to official API format

---

## 📋 Step-by-Step Testing

### Step 1: Clear Laravel Config Cache
```bash
cd "C:\Users\user\Desktop\Vehicle Management System\Vehicle Management System\Vehicle Management System\Vehicle Management System"

php artisan config:clear
```

### Step 2: Whitelist Your Test Phone
1. Go to https://smsethiopia.com
2. Login with: `makdanebyu60@gmail.com` / `Makisms123`
3. Go to **Console → API Keys**
4. Find your API key: `5G6ZO5MJMVHNOY5CB24D5UUUD27AGL80NXPTK6IY`
5. **Whitelist** the driver's phone number (the one you want to test)

**Important**: SMS Ethiopia requires phone whitelisting for testing!

### Step 3: Test SMS via Tinker
```bash
php artisan tinker
```

Then run:
```php
app(\App\Services\SmsService::class)->send(
    '0912345678',  // Replace with actual driver phone (whitelisted)
    'ሰላም! ይህ የሙከራ መልእክት ነው። - VMS'
);
```

**Expected Response**:
```
{
    "status": "success",
    "message": "Accepted Successfully"
}
```

---

## 🧪 Test Real Trip Assignment

### Method 1: Assign Trip from Website
1. Login to website as Vehicle Manager
2. Go to **Requests**
3. Approve a pending request
4. Assign driver (make sure driver phone is whitelisted!)
5. Click **Approve**
6. **Driver should receive SMS!** 📱

### Method 2: Test via Tinker
```bash
php artisan tinker
```

```php
// Get a driver
$driver = \App\Models\Driver::find(1); // Replace 1 with actual driver ID

// Get a trip/request
$trip = \App\Models\VehicleRequest::find(1); // Replace with actual trip ID

// Send SMS
$sms = new \App\Services\SmsService();
$result = $sms->sendTripAssignmentNotification($driver, $trip);
print_r($result);
```

---

## 📱 Phone Number Format

### ✅ Accepted Formats:
- `0912345678` → Converts to `251912345678`
- `+251912345678` → Converts to `251912345678`
- `251912345678` → Uses as is

### ❌ SMS Ethiopia API Requirement:
- Format: `251912345678` (NO + sign)
- Must be Ethiopian number (starts with 251)
- Must be whitelisted in SMS Ethiopia console

---

## 🔍 Check SMS Logs

### View Laravel Logs:
```bash
# Windows PowerShell
Get-Content "storage/logs/laravel.log" -Tail 50 | Select-String "SMS"
```

**Success Log:**
```
SMS sent
- phone: 251912345678
- status: 200
- response: {"status":"success","message":"Accepted Successfully"}
```

**Error Log:**
```
SMS failed
- phone: 251912345678
- error: {"status":"error","message":"Phone not whitelisted"}
```

---

## ⚠️ Troubleshooting

### Issue 1: "Phone not whitelisted"
**Solution**: 
1. Login to https://smsethiopia.com
2. Console → API Keys
3. Add driver's phone to whitelist
4. Try again

### Issue 2: "Invalid API key"
**Solution**:
1. Check `.env` - `SMSETHIOPIA_API_KEY` matches
2. Run `php artisan config:clear`
3. Verify key in SMS Ethiopia console

### Issue 3: No SMS received
**Check**:
1. ✅ Phone is whitelisted?
2. ✅ Phone number is correct in database?
3. ✅ SMS Ethiopia account has credits?
4. ✅ Laravel logs show "SMS sent" success?

### Issue 4: Driver phone format wrong
**Check database**:
```sql
SELECT id, name, phone FROM drivers;
```
Phone should be:
- `0912345678` ✅
- `+251912345678` ✅
- `251912345678` ✅

---

## 📊 Expected SMS Message

**Driver receives:**
```
ሰላም! አዲስ ጉዞ ተመድቦልዎታል።

ሰራተኛ ስም: አህመድ ተስፋዬ
ስልክ ቁጥር: 0911234567

የሾፌር መተግበሪያውን ይክፈቱ።
አመሰግናለሁ! - VMS
```

---

## ✅ Checklist

Before testing:
- [ ] API key added to `.env`
- [ ] Config cache cleared (`php artisan config:clear`)
- [ ] Driver phone whitelisted in SMS Ethiopia
- [ ] Driver phone correct in database
- [ ] SMS Ethiopia account has credits

Test steps:
- [ ] Test SMS via Tinker (simple message)
- [ ] Assign trip from website
- [ ] Check driver receives SMS
- [ ] Check Laravel logs for success
- [ ] Verify message format is correct

---

## 🚀 Quick Test Command

**Test SMS now**:
```bash
php artisan config:clear && php artisan tinker
```

Then:
```php
app(\App\Services\SmsService::class)->send('0912345678', 'Test from VMS');
```

Replace `0912345678` with whitelisted driver phone!

---

**Next**: Whitelist phone → Run test → Check SMS! 📱
