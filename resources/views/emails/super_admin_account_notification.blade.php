<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bureau Account Created - Super Admin Notification</title>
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
            background-color: #0f172a;
            color: #facc15;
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
            color: #0f172a;
            margin-top: 0;
        }
        .credentials-box {
            background-color: #f8fafc;
            border-left: 4px solid #facc15;
            padding: 15px;
            margin: 20px 0;
        }
        .credentials-box p {
            margin: 5px 0;
            font-weight: bold;
            color: #555;
        }
        .bureau-info {
            background-color: #e0f2fe;
            border-left: 4px solid #0ea5e9;
            padding: 15px;
            margin: 20px 0;
        }
        .bureau-info h3 {
            margin-top: 0;
            color: #0369a1;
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
            background-color: #facc15;
            color: #0f172a;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏢 VMS Super Admin</h1>
        </div>
        <div class="content">
            <h2>Bureau Account Created Successfully!</h2>
            <p>Dear Super Admin,</p>
            <p>You have successfully created a new bureau account in the Vehicle Management System.</p>
            
            <div class="bureau-info">
                <h3>Bureau Information:</h3>
                <p><strong>Company Name:</strong> {{ $request->company_name }}</p>
                <p><strong>Admin Name:</strong> {{ $request->admin_name }}</p>
                <p><strong>Contact Email:</strong> {{ $request->company_email }}</p>
            </div>
            
            <div class="credentials-box">
                <h3>Generated Login Credentials:</h3>
                <p><strong>Login Email:</strong> {{ $request->company_email }}</p>
                <p><strong>Password:</strong> {{ $password }}</p>
            </div>

            @if(isset($welcomeMessage) && $welcomeMessage)
                <div style="background-color: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0;">
                    <p style="margin-top: 0; font-weight: bold; color: #92400e;">Welcome Message for Bureau:</p>
                    <p style="margin-bottom: 0; font-style: italic;">"{{ $welcomeMessage }}"</p>
                </div>
            @endif
            
            <p><strong>Next Steps:</strong></p>
            <ul>
                <li>Share the login credentials with the bureau admin</li>
                <li>Request them to change the password after first login</li>
                <li>The bureau can now access the VMS system to manage their fleet</li>
            </ul>
            
            <a href="{{ url('/super-admin/requests') }}" class="btn">View All Requests</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Vehicle Management System. All rights reserved.</p>
            <p>This notification was sent to you as the Super Admin who created this account.</p>
        </div>
    </div>
</body>
</html>