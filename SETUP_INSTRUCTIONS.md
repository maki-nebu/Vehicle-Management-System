# Vehicle Management System - Setup Instructions

## ⚠️ Important: Image Files Transfer

**Before transferring this project to another person, make sure to include the uploaded images!**

### What to Transfer:
1. ✅ All project code files
2. ✅ Database export (.sql file)
3. ✅ **`public/uploads/` folder** (contains all uploaded images)
4. ✅ `.env` file (with correct configurations)

### On the New Server/Computer:

#### Step 1: Install Dependencies
```bash
composer install
npm install
```

#### Step 2: Environment Setup
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### Step 3: Database Setup
```bash
# Create database first, then:
php artisan migrate

# If you have a database backup:
mysql -u username -p database_name < backup.sql
```

#### Step 4: Storage Link (Important!)
```bash
php artisan storage:link
```

#### Step 5: Set Permissions
```bash
# Linux/Mac:
chmod -R 775 storage
chmod -R 775 bootstrap/cache
chmod -R 775 public/uploads

# Windows: Right-click folders → Properties → Security → Give full control
```

#### Step 6: Copy Uploaded Images
Copy the entire `public/uploads/` folder from the old installation to the new one.

**Folder structure:**
```
public/
  uploads/
    Setting/          <- Logo, carousel images
    ProfilePhotos/    <- User avatars
    Vehicles/         <- Vehicle images
    Documents/        <- Uploaded documents
```

#### Step 7: Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
php artisan view:clear
```

#### Step 8: Start Development Server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 🔧 Troubleshooting

### Images Not Showing?
1. Check if `public/uploads/` folder exists and has images
2. Check file permissions: `chmod -R 775 public/uploads`
3. Run: `php artisan storage:link`
4. Clear cache: `php artisan cache:clear`

### Database Connection Error?
1. Check `.env` file has correct database credentials
2. Make sure database exists
3. Run: `php artisan config:cache`

### 500 Error?
1. Check storage folder permissions
2. Check `.env` file exists
3. Run: `php artisan key:generate`

---

## 📧 Default Super Admin Login

**Email:** `superadmin@vms.com`  
**Password:** (Check database seeder or create manually)

To create super admin:
```bash
php artisan tinker
```

Then:
```php
$admin = new App\Models\SuperAdmin();
$admin->name = 'Super Admin';
$admin->email = 'admin@vms.com';
$admin->password = bcrypt('password123');
$admin->save();
```

---

## 🚀 Production Deployment

For production servers:
1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false` in `.env`
3. Use a real database (not SQLite)
4. Configure email settings in `.env`
5. Use HTTPS
6. Consider using cloud storage (AWS S3) for images

---

**Need Help?** Contact the development team.
