<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Created</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .content h2 {
            color: #2c3e50;
            margin-top: 0;
        }
        .credentials-box {
            background-color: #f9f9f9;
            border-left: 4px solid #3498db;
            padding: 15px;
            margin: 20px 0;
        }
        .credentials-box p {
            margin: 5px 0;
            font-weight: bold;
            color: #555;
        }
        .footer {
            background-color: #ecf0f1;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
        }
        .btn {
            display: inline-block;
            background-color: #3498db;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Vehicle Management System</h1>
        </div>
        <div class="content">
            <h2>Welcome to VMS!</h2>
            <p>Dear <strong>{{ $request->company_name }}</strong>,</p>
            <p>We are pleased to inform you that your bureau account request has been approved and your account has been successfully created.</p>
            
            <p>You can now log in to the system using the following temporary credentials:</p>
            
            @php
                $loginUrl = !empty($request->company_name)
                    ? route('company.login', ['company_name' => $request->company_name])
                    : url('/login');
            @endphp

            <div class="credentials-box">
                <p><strong>Bureau / Organization:</strong> {{ $request->company_name }}</p>
                <p><strong>Email:</strong> {{ $request->company_email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
                <p><strong>Login Portal:</strong> <a href="{{ $loginUrl }}">{{ $loginUrl }}</a></p>
            </div>

            @if(isset($welcomeMessage) && $welcomeMessage)
                <div style="background-color: #e8f4fd; border-left: 4px solid #2196F3; padding: 15px; margin: 20px 0;">
                    <p style="margin-top: 0; font-weight: bold; color: #1565C0;">Admin Message:</p>
                    <p style="margin-bottom: 0;">{{ $welcomeMessage }}</p>
                </div>
            @endif
            
            <p>Please log in via your bureau portal and change your password immediately for security purposes.</p>
            
            <a href="{{ $loginUrl }}" class="btn">Login to Bureau Dashboard</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Vehicle Management System. All rights reserved.</p>
            <p>This is an automated message, please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>
