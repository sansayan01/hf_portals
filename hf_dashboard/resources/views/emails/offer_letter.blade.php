@php
    $memberName = $user->profile?->full_name ?? $user->name ?? 'Member';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Offer Letter - Humanity Foundation</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family: Arial, Helvetica, sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:8px; overflow:hidden; border:1px solid #e2e8f0;">
                <tr>
                    <td style="background-color:#2E3093; padding:20px 28px; text-align:center;">
                        <div style="color:#ffffff; font-size:20px; font-weight:bold; letter-spacing:1px;">HUMANITY FOUNDATION</div>
                        <div style="color:#c7d2fe; font-size:11px; margin-top:3px;">Bringing Smile to Mankind</div>
                    </td>
                </tr>
                <tr>
                    <td style="padding:28px; font-size:14px; color:#1e293b; line-height:1.8;">
                        <p style="margin-top:0;">Dear <strong>{{ $memberName }}</strong>,</p>
                        <p>Congratulations! Your application has been approved, and we are delighted to welcome you to the <strong>Humanity Foundation</strong> family.</p>
                        <p>Please find your <strong>Offer Letter</strong> attached with this email (PDF). Kindly review it carefully, sign it, and submit the signed copy to your reporting upline at the earliest.</p>
                        <p style="margin-bottom:0;">You can now log in to your dashboard using your registered email ID and password.</p>
                        <p style="text-align:center; margin:26px 0 6px 0;">
                            <a href="{{ url('/login') }}" style="display:inline-block; background-color:#2E3093; color:#ffffff; text-decoration:none; font-weight:bold; font-size:14px; padding:12px 34px; border-radius:6px;">Login to Dashboard</a>
                        </p>
                        <p style="font-size:12px; color:#64748b;">Volunteer ID: <strong>{{ $user->employee_id ?? '-' }}</strong> &nbsp;|&nbsp; Email: <strong>{{ $user->email }}</strong></p>
                    </td>
                </tr>
                <tr>
                    <td style="padding:16px 28px; background-color:#f8fafc; text-align:center; font-size:11px; color:#94a3b8;">
                        Humanity Foundation &bull; Dumdum, Kolkata - 700028 &bull; hforg.in
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
