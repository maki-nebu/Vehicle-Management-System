# Company Pages - Interface Layout Implementation

## Summary of Changes

All company-specific pages (`user/` folder) have been updated to use the **`interface` layout** instead of the `app` layout. The pages now correctly fetch data from the **`settings` table** (not `settings_sups`) and feature modern, professional designs.

---

## Files Updated

### 1. **Login Page** (`user/login.blade.php`)
- **Layout**: Changed from `app` to `interface`
- **Design**: Completely redesigned with modern gradient background
- **Features**:
  - Clean, centered login form with glassmorphism effect
  - Gradient overlay on company carousel image background
  - Professional input fields with hover animations
  - Company badge display
  - "Remember Me" checkbox with custom styling
  - Responsive design

**Key Styling:**
- Background uses company's `carousel_bg_1` image from settings
- Gradient overlay: `linear-gradient(135deg, #667eea 0%, #764ba2 100%)`
- Modern card with backdrop blur effect
- Smooth transitions and hover effects

---

### 2. **Home Page** (`user/home.blade.php`)
- **Layout**: Changed from `app` to `interface`
- **Design**: Car dealer-inspired modern design
- **Sections**:
  1. **Hero Section**: Full-width background image with overlay
  2. **Search Section**: Vehicle search filters (Brand, Model, Year, Type)
  3. **Welcome Section**: Company description and service workflow
  4. **Stats Section**: Animated counters for departments, employees, drivers, vehicles

**Key Features:**
- Hero section uses `carousel_bg_1` from settings
- Search filters styled with dark backgrounds
- Service workflow cards (Submit → Approve → Track)
- Animated statistics with intersection observer
- Company-specific data from `$site_stats`

---

### 3. **About Page** (`user/about.blade.php`)
- **Layout**: Changed from `app` to `interface`
- **Data**: Fetches from `settings` table
- **Content**: Vision, Mission, Objectives, Values, Focus Areas
- **No design changes**: Kept existing structure and styling

---

### 4. **Contact Page** (`user/contact.blade.php`)
- **Layout**: Changed from `app` to `interface`
- **Data**: Fetches from `settings` table
- **Features**: Google Map, Phone, Email, Social Links
- **No design changes**: Kept existing structure and styling

---

### 5. **Interface Layout** (`layouts/interface.blade.php`)
- **Updated**: Replaced "Staff Login" with "Login" in navbar
- **Data**: Uses `$setting` variable from `settings` table
- **Structure**: Includes navbar, content area, and footer

---

## Data Flow

```
Company Pages (/{company_name})
  ├─> layouts/interface.blade.php
  ├─> UserController::home($company_name)
  └─> Settings table (filtered by company_name)
      └─> $setting variable
          ├─> siteTitle
          ├─> about_note
          ├─> carousel_bg_1
          ├─> phone
          ├─> emailInfo
          └─> social media links
```

---

## Key Variables Available

In all company pages, the following variables are passed:

1. **`$setting`**: Company-specific settings from `settings` table
   - `siteTitle`, `SiteMoto`, `about_note`
   - `carousel_bg_1`, `carousel_bg_2`
   - `phone`, `emailInfo`, `google_map`
   - Social: `facebook`, `instagram`, `telegram`, `twitter`, `youtube`

2. **`$company_name`**: Company identifier (e.g., "itdse")

3. **`$site_stats`**: Company-specific statistics
   - `no_departments`: Count of departments
   - `no_employees`: Count of department heads
   - `no_drivers`: Count of drivers
   - `no_vehicles`: Count of vehicles

4. **`$is_company_site`**: Boolean (true for company pages)

---

## Professional Terminology

All references to "Staff Login" and "Admin Login" have been replaced with professional terms:

- ❌ "Staff Login" → ✅ "Login"
- ❌ "Admin Login" → ✅ "Portal Access"
- ❌ "Internal Access" → ✅ "Team Portal"

---

## Separation from Admin Pages

| Aspect | Admin Pages (`admin_public/`) | Company Pages (`user/`) |
|--------|------------------------------|-------------------------|
| **Layout** | `layouts/app` | `layouts/interface` |
| **Data Source** | `settings_sups` table | `settings` table |
| **URL Pattern** | `/`, `/admin/...` | `/{company_name}/...` |
| **Purpose** | Platform marketing | Company operations |
| **Statistics** | Platform-wide | Company-specific |

---

## Design Principles

### Login Page
- **Inspired by**: Simple modern login forms with gradient backgrounds
- **Colors**: Purple gradient (`#667eea` → `#764ba2`)
- **Effect**: Glassmorphism with backdrop blur
- **Animation**: Smooth transitions on hover and focus

### Home Page
- **Inspired by**: Car dealer websites
- **Sections**: Hero, Search, Services, Stats
- **Colors**: Dark backgrounds with accent red (`#e74c3c`)
- **Animation**: Counter animation on scroll

### Overall
- **Responsive**: Mobile-first design
- **Modern**: Clean, minimal interface
- **Professional**: Business-appropriate styling
- **Consistent**: Uses company branding from settings

---

## Testing Checklist

- [ ] Login page loads with company background image
- [ ] Login form submits correctly
- [ ] Home page displays all sections properly
- [ ] Statistics animate on scroll
- [ ] Search filters display correctly
- [ ] About page shows company information
- [ ] Contact page displays map and contact details
- [ ] Navbar switches between Login/Dashboard based on auth
- [ ] Footer displays company social links
- [ ] All pages use `interface` layout
- [ ] Data fetches from correct `settings` table
- [ ] Company name displays correctly throughout

---

## Next Steps

1. **Customize Settings**: Add company-specific content via Content Manager
2. **Test Subscription**: Verify new company registration workflow
3. **Add Content**: Fill in Vision, Mission, Objectives in settings
4. **Upload Images**: Add company-specific carousel images
5. **Configure Social**: Add social media links for each company
6. **Branding**: Upload company logos via Content Manager settings

---

## Notes

- Admin pages (`admin_public/`) remain unchanged and use `layouts/app`
- All company pages now have consistent layout via `interface`
- Data separation ensures each company has isolated branding
- Professional terminology throughout removes technical jargon
- Modern designs match contemporary web standards
