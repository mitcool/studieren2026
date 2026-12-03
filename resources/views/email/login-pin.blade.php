<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Your login verification code</title>
</head>
<body style="margin:0;padding:0;background-color:#efefef;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#efefef;padding:40px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-top:4px solid #e3c98a;border-radius:8px;">
                    <tr>
                        <td style="padding:32px;text-align:center;">
                            <h1 style="margin:0 0 12px;font-size:22px;color:#0e3d63;">Login verification code</h1>
                            <p style="margin:0 0 24px;font-size:15px;color:#1f2937;">Use the code below to finish logging in to the admin panel.</p>
                            <div style="display:inline-block;padding:14px 24px;background:#f5f7fa;border:1px solid #dcdfe3;border-radius:6px;font-size:32px;font-weight:bold;letter-spacing:8px;color:#0e3d63;">{{ $pin }}</div>
                            <p style="margin:24px 0 0;font-size:14px;color:#6b7280;">This code expires in {{ $minutes }} minutes.</p>
                            <p style="margin:8px 0 0;font-size:14px;color:#6b7280;">If you did not try to log in, change your password.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
