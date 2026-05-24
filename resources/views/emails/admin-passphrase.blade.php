<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $subject ?? 'Admin Dashboard Access Passphrase' }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f8fafc; margin: 0; padding: 0;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,.1); padding: 30px; margin-top: 20px;">

            <h1 style="color: #1e293b; margin-top: 0; text-align: center;">Admin Dashboard Access</h1>

            <p>Hello Administrator,</p>

            <p>A one-time passphrase has been generated for your account. Use it to gain access to the admin dashboard:</p>

            <div style="background-color: #dbeafe; border: 1px solid #3b82f6; border-radius: 6px; padding: 20px; margin: 20px 0; text-align: center;">
                <code style="font-family: monospace; font-size: 18px; color: #1e40af; word-break: break-all;">{{ $passphrase }}</code>
            </div>

            <p>How to use your passphrase:</p>
            <ol>
                <li>Visit the admin dashboard URL in your browser.</li>
                <li>Enter the passphrase above when prompted.</li>
                <li>Complete password authentication to gain full access.</li>
            </ol>

            <div style="background-color: #fffbeb; border: 1px solid #fbbf24; border-radius: 6px; padding: 15px; margin: 20px 0;">
                <p style="margin: 0;"><strong>Important:</strong> This passphrase is single-use and will expire automatically. Do <em>not</em> share it with anyone.</p>
            </div>

            <p>If you did not request this passphrase, you can safely ignore this email — your account has not been accessed.</p>

            <p>Best regards,<br>The System</p>
        </div>

        <div style="text-align: center; margin-top: 20px; color: #64748b; font-size: 14px;">
            <p>This is an automated message. Please do not reply.</p>
        </div>
    </div>
</body>
</html>
