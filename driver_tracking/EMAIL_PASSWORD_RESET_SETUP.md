# 📧 Email & Password Reset Configuration Guide

This guide details how the **Forgot Password** feature connects the mobile app to email using Gmail SMTP and your Laravel backend.

---

## 1. Laravel `.env` Mail Configuration

Open your Laravel backend `.env` file (located in your Vehicle Management System project) and verify/add these exact mail settings:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=vehiclesystem1@gmail.com
MAIL_PASSWORD=bahuvayjhbpcobzp
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=vehiclesystem1@gmail.com
MAIL_FROM_NAME="Vehicle System"
```

> **Note:** After updating `.env` in Laravel, clear the configuration cache to apply changes:
> ```bash
> php artisan config:clear
> php artisan cache:clear
> ```

---

## 2. API Endpoints for Password Reset

The mobile app communicates with these two endpoints:

### A. Request Reset Code
- **Method**: `POST`
- **Route**: `/api/mobile/forgot-password` (or `/api/forgot-password`)
- **Payload**:
  ```json
  {
    "email": "driver@example.com"
  }
  ```
- **Action**:
  1. Searches the `drivers` table for the matching email.
  2. Generates a secure 6-digit verification code.
  3. Saves the hashed code in `password_resets` with a 60-minute expiry.
  4. Dispatches an email via `vehiclesystem1@gmail.com` to the driver's inbox.

### B. Verify Code & Set New Password
- **Method**: `POST`
- **Route**: `/api/mobile/reset-password` (or `/api/reset-password`)
- **Payload**:
  ```json
  {
    "email": "driver@example.com",
    "code": "123456",
    "password": "newSecurePassword123"
  }
  ```
- **Action**:
  1. Validates the code against the hashed record in `password_resets`.
  2. Updates the driver's hashed password in the `drivers` table.
  3. Deletes the used reset token.

---

## 3. Mobile App Changes Made

1. **Removed Registration Option**:
   - The "Don't have an account? Register" link and the "OR" divider have been completely removed from the Login Screen ([`lib/screens/login_screen.dart`](lib/screens/login_screen.dart)).
   - Driver accounts are created and managed by administrators in the system portal.

2. **Connected "Forgot Password?" Flow**:
   - Tapping **"Forgot password?"** now opens an interactive 2-step dialog:
     - **Step 1**: Driver inputs their registered email and taps **Send Code**. The app dispatches the request to the backend, which sends the email via the Gmail SMTP configuration.
     - **Step 2**: Driver inputs the 6-digit code received in their email and enters their new password.
   - Works seamlessly with the live Laravel backend and also includes interactive mock fallback when in Demo Mode.
