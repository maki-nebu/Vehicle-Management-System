<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Rejected</title>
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
            background-color: #e74c3c;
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
            color: #e74c3c;
            margin-top: 0;
        }
        .reason-box {
            background-color: #fdf2f2;
            border-left: 4px solid #e74c3c;
            padding: 15px;
            margin: 20px 0;
        }
        .reason-box p {
            margin: 5px 0;
            font-weight: bold;
            color: #c0392b;
        }
        .footer {
            background-color: #ecf0f1;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Vehicle Management System</h1>
        </div>
        <div class="content">
            <h2>Request Status Update</h2>
            <p>Dear <strong>{{ $request->company_name }}</strong>,</p>
            <p>We regret to inform you that your request for a bureau account has been declined.</p>
            
            <p><strong>Reason for Rejection:</strong></p>
            <div class="reason-box">
                <p>{{ $reason }}</p>
            </div>
            
            <p>If you have any questions or would like to appeal this decision, please contact our support team.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} Vehicle Management System. All rights reserved.</p>
            <p>This is an automated message, please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>
