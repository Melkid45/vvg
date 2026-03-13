<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Website enquiry</title>
</head>
<body style="margin:0;padding:24px;background:#f5f3ef;color:#171717;font-family:Arial,sans-serif;">
    <div style="max-width:680px;margin:0 auto;background:#ffffff;border:1px solid #e7e1d8;border-radius:16px;overflow:hidden;">
        <div style="padding:24px 28px;background:#171717;color:#ffffff;">
            <div style="font-size:12px;letter-spacing:0.08em;text-transform:uppercase;opacity:0.7;">Website enquiry</div>
            <h1 style="margin:12px 0 0;font-size:24px;line-height:1.3;">New message from the contact form</h1>
        </div>

        <div style="padding:28px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                <tr>
                    <td style="padding:0 0 12px;font-size:13px;color:#6b6b6b;width:140px;">Name</td>
                    <td style="padding:0 0 12px;font-size:15px;">{{ $data['name'] }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 12px;font-size:13px;color:#6b6b6b;">Email</td>
                    <td style="padding:0 0 12px;font-size:15px;">{{ $data['email'] }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 12px;font-size:13px;color:#6b6b6b;">Phone</td>
                    <td style="padding:0 0 12px;font-size:15px;">{{ $data['phone'] ?: 'Not provided' }}</td>
                </tr>
                <tr>
                    <td style="padding:0 0 12px;font-size:13px;color:#6b6b6b;">Subject</td>
                    <td style="padding:0 0 12px;font-size:15px;">{{ $data['subject'] ?: 'General enquiry' }}</td>
                </tr>
                <tr>
                    <td style="padding:12px 0 8px;font-size:13px;color:#6b6b6b;vertical-align:top;">Message</td>
                    <td style="padding:12px 0 8px;font-size:15px;white-space:pre-line;">{{ $data['message'] }}</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
