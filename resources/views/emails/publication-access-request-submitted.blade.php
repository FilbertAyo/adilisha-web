<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Publication Access Request</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.08);">
                    <tr>
                        <td style="background-color:#126cbf; padding:28px 32px;">
                            <h1 style="margin:0; color:#ffffff; font-size:20px; font-weight:700;">New Access Request</h1>
                            <p style="margin:6px 0 0; color:#cfe3f7; font-size:13px;">A visitor has requested access to a publication.</p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 32px 8px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0f6fc; border-radius:8px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <span style="display:block; color:#6b7c8e; font-size:12px; text-transform:uppercase; letter-spacing:.5px;">Reference</span>
                                        <span style="display:block; color:#0f2a43; font-size:18px; font-weight:700; margin-top:4px;">{{ $accessRequest->request_number }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:12px 32px;">
                            <h2 style="margin:0 0 12px; font-size:15px; color:#0f2a43;">Publication</h2>
                            <p style="margin:0 0 20px; font-size:15px; color:#33475b; font-weight:600;">{{ $accessRequest->report?->title }}</p>

                            <h2 style="margin:0 0 12px; font-size:15px; color:#0f2a43;">Applicant Details</h2>
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px; color:#33475b;">
                                <tr>
                                    <td style="padding:8px 0; width:130px; color:#6b7c8e;">Name</td>
                                    <td style="padding:8px 0; font-weight:600;">{{ $accessRequest->full_name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#6b7c8e;">Email</td>
                                    <td style="padding:8px 0;"><a href="mailto:{{ $accessRequest->email }}" style="color:#126cbf; text-decoration:none;">{{ $accessRequest->email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#6b7c8e;">Phone</td>
                                    <td style="padding:8px 0;">{{ $accessRequest->phone ?: 'Not provided' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0; color:#6b7c8e;">Country</td>
                                    <td style="padding:8px 0;">{{ $accessRequest->country }}</td>
                                </tr>
                            </table>

                            <h2 style="margin:20px 0 8px; font-size:15px; color:#0f2a43;">Message</h2>
                            <div style="background-color:#f7f9fb; border-left:3px solid #126cbf; padding:14px 16px; border-radius:4px; font-size:14px; color:#33475b; white-space:pre-wrap;">{{ $accessRequest->message }}</div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:28px 32px 8px;">
                            <a href="{{ route('admin.publication-access-requests.show', $accessRequest) }}"
                               style="display:inline-block; background-color:#126cbf; color:#ffffff; text-decoration:none; font-size:15px; font-weight:600; padding:14px 34px; border-radius:6px;">
                                Review Request
                            </a>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:20px 32px 32px;">
                            <p style="margin:0; font-size:12px; color:#9aa7b4; text-align:center;">
                                You are receiving this email because a new access request was submitted on {{ config('app.name') }}.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
