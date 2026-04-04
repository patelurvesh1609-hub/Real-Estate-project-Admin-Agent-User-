<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Alert</title>
</head>
<body style="margin:0; padding:0; background:#f4f7fb; font-family:Arial, sans-serif;">
    <div style="max-width:620px; margin:30px auto; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,0.08);">
        
        <div style="background:linear-gradient(135deg,#4f46e5,#06b6d4); padding:28px; text-align:center; color:#ffffff;">
            <h1 style="margin:0; font-size:28px;">SmartEstate Portal</h1>
            <p style="margin:8px 0 0; font-size:14px;">Login Notification</p>
        </div>

        <div style="padding:32px;">
            <h2 style="margin-top:0; color:#111827;">Hello, {{ $user->name }} 👋</h2>

            <p style="color:#374151; line-height:1.7; font-size:15px;">
                Your account was logged in successfully on <strong>SmartEstate Portal</strong>.
            </p>

            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:18px; margin:22px 0;">
                <p style="margin:4px 0; color:#4b5563;">Name: {{ $user->name }}</p>
                <p style="margin:4px 0; color:#4b5563;">Email: {{ $user->email }}</p>
                <p style="margin:4px 0; color:#4b5563;">Login Time: {{ now()->format('d M Y h:i A') }}</p>
            </div>

            <p style="color:#6b7280; line-height:1.7; font-size:14px;">
                If this was not you, please change your password immediately.
            </p>

            <p style="color:#6b7280; line-height:1.7; font-size:14px; margin-bottom:0;">
                Regards,<br>
                <strong>SmartEstate Portal Team</strong>
            </p>
        </div>

        <div style="padding:18px 24px; background:#f9fafb; border-top:1px solid #e5e7eb; text-align:center; color:#6b7280; font-size:12px;">
            © {{ date('Y') }} SmartEstate Portal. All rights reserved.
        </div>
    </div>
</body>
</html>