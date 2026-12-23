# Field Mapping: Database ↔️ Flutter App

## Complete Field Mapping Reference

| # | Database Column | Database Type | Flutter Field | Flutter Type | Notes |
|---|----------------|---------------|---------------|--------------|-------|
| 1 | `id` | bigint(20) unsigned | `id` | int | Primary key ✅ |
| 2 | `name` | varchar(255) | `name` | String | Required ✅ |
| 3 | `email` | varchar(191) | `email` | String | Unique, Required ✅ |
| 4 | `password` | varchar(255) | - | - | Not stored in app (security) 🔒 |
| 5 | `security_question_1` | varchar(255) | - | - | Not used in app |
| 6 | `security_answer_1` | varchar(255) | - | - | Not used in app |
| 7 | `security_question_2` | varchar(255) | - | - | Not used in app |
| 8 | `security_answer_2` | varchar(255) | - | - | Not used in app |
| 9 | `security_question_3` | varchar(255) | - | - | Not used in app |
| 10 | `security_answer_3` | varchar(255) | - | - | Not used in app |
| 11 | `gender` | enum('Male','Female') | `gender` | String? | Optional ✅ |
| 12 | `phone_numbers` | longtext | `phoneNumbers` | String? | Multiple numbers ✅ |
| 13 | `phone` | varchar(50) | `phone` | String? | Primary phone ✅ |
| 14 | `license_number` | varchar(50) | `licenseNumber` | String? | Driver license ✅ |
| 15 | `license_category` | varchar(255) | `licenseCategory` | String? | License type ✅ |
| 16 | `license_stage` | int(11) | `licenseStage` | int? | Stage level ✅ |
| 17 | `profile_photo` | varchar(255) | `profilePhoto` | String? | Photo path ✅ |
| 18 | `company_name` | varchar(255) | `companyName` | String? | Company name ✅ |
| 19 | `available` | tinyint(1) | `available` | bool | 0/1 → false/true ✅ |
| 20 | `created_at` | timestamp | - | - | Not stored in app |
| 21 | `updated_at` | timestamp | - | - | Not stored in app |
| 22 | `image` | longblob | - | - | Binary image (future) |
| 23 | `security_question` | varchar(255) | - | - | Legacy field |
| 24 | `security_answer` | varchar(255) | - | - | Legacy field |
| 25 | `assigned_car_id` | bigint(20) unsigned | `assignedCarId` | int? | FK to cars table ✅ |
| - | (API generated) | - | `token` | String? | Auth token ✅ |

---

## Data Type Conversions

### Boolean Conversion
```dart
// Database: tinyint(1) [0 or 1]
// Flutter: bool [true or false]

available: userData['available'] == 1 || 
           userData['available'] == true || 
           userData['available'] == '1'
```

### Integer Conversion
```dart
// Database: bigint(20) unsigned, int(11)
// Flutter: int?, int

id: int.tryParse(userData['id']?.toString() ?? '0') ?? 0
assignedCarId: int.tryParse(userData['assigned_car_id']?.toString() ?? '')
```

### Enum Conversion
```dart
// Database: enum('Male','Female')
// Flutter: String?

gender: userData['gender']?.toString()  // 'Male' or 'Female'
```

---

## API Response Examples

### Example 1: Flat Structure (Recommended)

```json
{
  "id": 8,
  "name": "mamo",
  "email": "driver@gmail.com",
  "phone": "+251-911-234567",
  "phone_numbers": "0911234567, 0922345678",
  "license_number": "AA-12345",
  "license_category": "public",
  "license_stage": 1,
  "gender": "Male",
  "company_name": "ABC Transport",
  "profile_photo": "photos/driver_8.jpg",
  "available": 1,
  "assigned_car_id": 5,
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz"
}
```

### Example 2: Nested Structure (Also Supported)

```json
{
  "driver": {
    "id": 8,
    "name": "mamo",
    "email": "driver@gmail.com",
    "phone": "+251-911-234567",
    "license_number": "AA-12345",
    "license_category": "public",
    "company_name": "ABC Transport",
    "available": 1,
    "assigned_car_id": 5
  },
  "token": "1|AbCdEfGhIjKlMnOpQrStUvWxYz",
  "message": "Login successful"
}
```

### Example 3: Alternative Field Names (Still Supported)

The app accepts these variations too:
```json
{
  "id": 8,
  "name": "mamo",
  "email": "driver@gmail.com",
  "phone_number": "+251-911-234567",     // ← 'phone_number' instead of 'phone'
  "driver_license": "AA-12345",          // ← 'driver_license' instead of 'license_number'
  "access_token": "1|AbCdEfGh..."        // ← 'access_token' instead of 'token'
}
```

---

## Helper Methods in UserModel

### Display Phone Number
```dart
String get displayPhone => phone ?? phoneNumbers ?? 'N/A';
```
Prioritizes single phone, falls back to multiple numbers.

### Check Assigned Car
```dart
bool get hasAssignedCar => assignedCarId != null && assignedCarId! > 0;
```
Returns true if driver has a car assigned.

### Vehicle Display
```dart
String get vehicleDisplay => hasAssignedCar ? 'Car #$assignedCarId' : 'No Vehicle';
```
Shows "Car #5" or "No Vehicle".

---

## Sample Laravel Query

```php
// Get driver with all required fields
$driver = Driver::select([
    'id',
    'name',
    'email',
    'phone',
    'phone_numbers',
    'license_number',
    'license_category',
    'license_stage',
    'gender',
    'company_name',
    'profile_photo',
    'available',
    'assigned_car_id'
])->where('email', $email)->first();
```

---

## Testing Checklist

- [ ] Login returns all mapped fields
- [ ] Boolean `available` converts correctly (1 → true, 0 → false)
- [ ] Integer IDs parse correctly
- [ ] Null values handled gracefully
- [ ] Phone numbers display properly
- [ ] Company name shows on dashboard
- [ ] Assigned car ID displays
- [ ] Token saves to local storage
- [ ] Gender field handled correctly
- [ ] License category displays

---

## Security Notes

### ⚠️ Never Send These Fields in API Response:
- `password` - Always hidden
- `security_question_*` - Security risk
- `security_answer_*` - Security risk
- `image` (longblob) - Too large for JSON (use URL instead)

### ✅ Safe to Send:
- All profile information
- Phone numbers
- License information
- Company details
- Availability status
- Assigned car ID
- Auth token (generated fresh on login)

---

## Future Enhancements

### Profile Photo Handling
```dart
// In UserModel, add:
String? get profilePhotoUrl {
  if (profilePhoto == null) return null;
  return 'https://your-backend.com/storage/$profilePhoto';
}
```

### Full Name Parsing
```dart
// Add helper:
String get firstName => name.split(' ').first;
String get lastName => name.split(' ').length > 1 
    ? name.split(' ').last 
    : '';
```

### Phone Number List
```dart
// Parse multiple numbers:
List<String> get phoneNumberList {
  if (phoneNumbers == null) return [];
  return phoneNumbers!.split(',').map((e) => e.trim()).toList();
}
```

---

**✅ All 25 database columns mapped and handled properly!**
