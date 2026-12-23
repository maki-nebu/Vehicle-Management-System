<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your account is ready</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.5;">
    <div style="max-width: 560px; margin: 24px auto; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
        <div style="background: #1e293b; color: #facc15; padding: 16px 20px;">
            <strong>Vehicle Management System</strong>
        </div>
        <div style="padding: 20px;">
            <p>Dear {{ $name }},</p>
            <p>Your <strong>{{ $role }}</strong> account has been created.</p>
            @if(!empty($company))
                <p>Bureau: <strong>{{ $company }}</strong></p>
            @endif
            <p>Use these details to log in:</p>
            <p style="background: #f8fafc; border-left: 4px solid #facc15; padding: 12px;">
                Email: <strong>{{ $email }}</strong><br>
                Password: <strong>{{ $password }}</strong><br>
                Login: <a href="{{ $loginUrl }}">{{ $loginUrl }}</a>
            </p>
            <p>Please change your password after the first login.</p>
        </div>
    </div>
</body>
</html>
