<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publication Access Approved</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background-color:#1e8e5a; padding:28px 32px;">
                            <h1 style="margin:0; color:#ffffff; font-size:20px; font-weight:700;">Access Approved</h1>
                            <p style="margin:6px 0 0; color:#d2f0e0; font-size:13px;">Your publication request has been approved.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px 8px;">
                            <p style="margin:0 0 16px; font-size:15px; color:#33475b;">Dear {{ $accessRequest->full_name }},</p>
                            <p style="margin:0 0 20px; font-size:15px; color:#33475b; line-height:1.6;">
                                Good news — your request to access
                                <strong>{{ $accessRequest->report?->title }}</strong> has been approved.
                                Use the secure button below to download the document.
                            </p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f6fc; border-radius:8px; margin-bottom:8px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <span style="display:block; color:#6b7c8e; font-size:12px; text-transform:uppercase; letter-spacing:.5px;">Request Reference</span>
                                        <span style="display:block; color:#0f2a43; font-size:16px; font-weight:700; margin-top:4px;">{{ $accessRequest->request_number }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:18px 32px 6px;">
                            <a href="{{ $accessLink }}"
                               style="display:inline-block; background-color:#1e8e5a; color:#ffffff; text-decoration:none; font-size:16px; font-weight:600; padding:15px 40px; border-radius:6px;">
                                Download Publication
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:4px 32px 18px;">
                            <p style="margin:0; font-size:13px; color:#c0392b; font-weight:600;">
                                This link expires on {{ $token->expires_at->format('F j, Y \a\t g:i A') }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:0 32px 12px;">
                            <p style="margin:0; font-size:12px; color:#9aa7b4; line-height:1.6; word-break:break-all;">
                                If the button does not work, copy and paste this URL into your browser:<br>
                                <a href="{{ $accessLink }}" style="color:#126cbf;">{{ $accessLink }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 32px 32px; border-top:1px solid #eef1f4;">
                            <p style="margin:0 0 4px; font-size:13px; color:#6b7c8e; line-height:1.6;">
                                This link is unique to your request. Please do not share it. If you did not request this document, you can safely ignore this email.
                            </p>
                            <p style="margin:12px 0 0; font-size:13px; color:#33475b;">Regards,<br><strong>{{ config('app.name') }}</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
