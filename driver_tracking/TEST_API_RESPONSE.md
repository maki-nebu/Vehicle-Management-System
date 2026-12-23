# Test What API Actually Returns

## Step 1: Use cURL to Test Login Endpoint

Open Command Prompt and run this:

```cmd
curl -X POST "http://192.168.8.170:8000/api/mobile/login" ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"makda@gmail.com\",\"password\":\"your_password_here\"}"
```

Replace `your_password_here` with the actual password.

## Step 2: Check Response

Look at the JSON response. It should show:

```json
{
  "id": 8,
  "name": "Makda Nebyu",
  "email": "makda@gmail.com",
  "profile_photo": "...",  // <-- CHECK THIS FIELD
  "company_name": "ITDB",
  "token": "..."
}
```

### What to Look For:

- ✅ `"profile_photo"` field EXISTS (not missing)
- ✅ `"profile_photo"` is NOT null
- ✅ `"profile_photo"` contains a URL starting with `http://`

### Example Good Response:
```json
"profile_photo": "http://192.168.8.170:8000/storage/drivers/makda_profile.jpg"
```

### Example Bad Response:
```json
"profile_photo": null   // ← BAD - field is null
```

---

## Step 3: If Profile Photo is NULL

That means the DATABASE has NULL or empty value for profile_photo.

**Fix in phpMyAdmin:**

1. Go to: `http://192.168.8.170/phpmyadmin`
2. Click database `final1`
3. Click table `drivers`
4. Click "SQL" tab
5. Run this:

```sql
UPDATE drivers 
SET profile_photo = 'drivers/makda_profile.jpg'
WHERE email = 'makda@gmail.com';
```

6. Click "Go"

---

## Step 4: Test API Again

Run the curl command again. Now `profile_photo` should have a URL.

---

## Step 5: Test URL in Browser

Copy the URL from the API response and paste it in browser:

```
http://192.168.8.170:8000/storage/drivers/makda_profile.jpg
```

Should show the image ✅

---

## Step 6: Test in Flutter App

1. Close app
2. Reopen and login
3. Profile photo should display ✅

---

## Troubleshooting

### If URL Returns 404:

The file doesn't exist. Check:

```
storage/app/public/drivers/makda_profile.jpg
```

Must exist. If not, copy the image there.

### If API Still Returns NULL:

Database hasn't been updated. Check:

```sql
SELECT profile_photo FROM drivers WHERE email = 'makda@gmail.com';
```

Should show: `drivers/makda_profile.jpg`

---

## Quick Test Command

Replace password and run:

```cmd
curl -X POST "http://192.168.8.170:8000/api/mobile/login" -H "Content-Type: application/json" -d "{\"email\":\"makda@gmail.com\",\"password\":\"your_password\"}"
```

Save the output and check if it has `profile_photo` field.
