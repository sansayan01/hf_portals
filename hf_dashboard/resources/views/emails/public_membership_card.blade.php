@php
    $memberName = $patient->full_name;
    $membershipId = $patient->patient_id;
    $paidAt = $application->paid_at ?? ($transaction->paid_at ?? now());
    $validFrom = $paidAt->format('d-m-Y');
    $validTill = $paidAt->copy()->addYear()->format('d-m-Y');
    $amount = (float) ($application->amount ?: $transaction->amount);
    $paymentRef = $transaction->payment_id ?: 'Verified';
    $paymentMethod = $transaction->payment_method ? ucfirst($transaction->payment_method) . ' (Razorpay)' : 'Online (Razorpay)';
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HF Health Membership Card - Humanity Foundation</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f5f9; font-family: Arial, Helvetica, sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f1f5f9; padding:24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="640" cellpadding="0" cellspacing="0" style="max-width:640px; width:100%; background:#ffffff; border:2px solid #2E3093; border-radius:8px; overflow:hidden;">
                {{-- Header --}}
                <tr>
                    <td style="background-color:#2E3093; padding:22px 28px; text-align:center;">
                        <div style="color:#ffffff; font-size:24px; font-weight:bold; letter-spacing:1px;">HUMANITY FOUNDATION</div>
                        <div style="color:#c7d2fe; font-size:12px; margin-top:4px;">A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata - 700028, West Bengal</div>
                        <div style="color:#c7d2fe; font-size:12px; margin-top:2px;">Govt. Registration No: IV-190100489 &nbsp;|&nbsp; Email: donation@hforg.in</div>
                    </td>
                </tr>
                {{-- Title --}}
                <tr>
                    <td style="padding:22px 28px 6px 28px; text-align:center;">
                        <span style="display:inline-block; border:2px solid #2E3093; color:#2E3093; font-size:16px; font-weight:bold; letter-spacing:2px; padding:8px 26px; border-radius:4px;">MEMBERSHIP CONFIRMED</span>
                    </td>
                </tr>
                {{-- Body --}}
                <tr>
                    <td style="padding:16px 28px 0 28px; font-size:14px; color:#1e293b; line-height:1.8;">
                        Welcome to the Humanity Foundation family, <strong>{{ $memberName }}</strong>!
                        Your <strong>Premium Health Membership</strong> is now active. Your membership card is
                        attached to this email as a PDF — please print it and carry it when you visit any
                        affiliated hospital, pathology lab or pharmacy.
                    </td>
                </tr>
                {{-- Membership ID highlight --}}
                <tr>
                    <td style="padding:18px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#0b1026; border-radius:8px;">
                            <tr>
                                <td style="padding:16px 20px; text-align:center;">
                                    <div style="color:#93c5fd; font-size:11px; letter-spacing:2px;">YOUR MEMBERSHIP ID</div>
                                    <div style="color:#fbbf24; font-size:28px; font-weight:bold; letter-spacing:3px; margin-top:6px;">{{ $membershipId }}</div>
                                    <div style="color:#cbd5e1; font-size:12px; margin-top:6px;">Valid from {{ $validFrom }} &nbsp;to&nbsp; {{ $validTill }}</div>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                {{-- Details table --}}
                <tr>
                    <td style="padding:18px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #cbd5e1; font-size:13px; color:#334155;">
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc; width:42%;"><strong>Member Name</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $memberName }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Phone</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $patient->phone_number }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Email</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $application->email ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Validity</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $validFrom }} to {{ $validTill }} (1 year, renewable)</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Payment Reference</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $paymentRef }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Payment Method</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $paymentMethod }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px; background:#eef2ff; color:#2E3093;"><strong>Amount Paid</strong></td>
                                <td style="padding:10px 12px; background:#eef2ff; color:#2E3093;"><strong>&#8377;{{ number_format($amount, 2) }}</strong></td>
                            </tr>
                        </table>
                    </td>
                </tr>
                {{-- Benefits --}}
                <tr>
                    <td style="padding:18px 28px 0 28px; font-size:13.5px; color:#334155; line-height:1.75;">
                        <strong style="color:#1e293b;">Your membership benefits include:</strong><br>
                        Up to 25% OFF on medicines &nbsp;&bull;&nbsp; Up to 30% OFF on pathology tests &nbsp;&bull;&nbsp;
                        Big savings on hospital services &nbsp;&bull;&nbsp; Free registration at affiliated hospitals &nbsp;&bull;&nbsp;
                        Free patient pickup &amp; drop &nbsp;&bull;&nbsp; Free doctor service &nbsp;&bull;&nbsp; 24&times;7 Patient Care Unit.
                        <br><span style="font-size:12px; color:#64748b;">Membership is non-transferable. Present your card at affiliated centres to avail benefits.</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f0fdf4; border:1px solid #bbf7d0; border-radius:6px;">
                            <tr><td style="padding:10px 14px; font-size:12.5px; color:#166534; line-height:1.6;">
                                This email is your payment receipt for the membership fee paid to <strong>Humanity Foundation</strong> (registered NGO, Reg. IV-190100489). Please retain it for your records. For help, reply to this email or write to donation@hforg.in.
                            </td></tr>
                        </table>
                    </td>
                </tr>
                {{-- Footer --}}
                <tr>
                    <td style="padding:22px 28px 0 28px; font-size:12px; color:#64748b; line-height:1.7;">
                        Thank you for becoming a Premium Health Member. Together we build a healthy, safe, strong &amp; valued society.<br>
                        <em>This is a computer generated email and does not require a physical signature.</em>
                    </td>
                </tr>
                <tr>
                    <td style="padding:22px 28px; text-align:center; font-size:11px; color:#94a3b8;">
                        Humanity Foundation &bull; Dumdum, Kolkata - 700028 &bull; donation@hforg.in
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
