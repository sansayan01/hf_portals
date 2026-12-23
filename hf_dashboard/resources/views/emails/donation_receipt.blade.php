@php
    $donorName = $user->profile?->full_name ?? $user->name ?? $user->email;
    $amount = (float) ($user->joining_donation ?? 0);
    $receiptNo = 'HF-DON/' . now()->format('Y') . '/' . ($user->employee_id ?? $user->id);
    $receiptDate = now()->format('d-m-Y');
    $paymentRef = $user->payment_reference ?: 'Verified';
    $designationLabels = ['dm' => 'District Manager', 'bm' => 'Block Manager', 'ro' => 'Relationship Officer', 'super_admin' => 'Super Admin', 'office_in_charge' => 'Office In-Charge', 'camp_organizer' => 'Camp Organizer', 'hs' => 'Head of State', 'staff' => 'Pharmacist'];
    $designationLabel = $designationLabels[$user->designation ?? ''] ?? ucfirst(str_replace('_', ' ', $user->designation ?? '-'));

    if (!function_exists('amountInWords')) {
        function amountInWords($number) {
            $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
            $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
            $two = function ($n) use ($ones, $tens) {
                if ($n < 20) return $ones[$n];
                return $tens[intdiv($n, 10)] . ($n % 10 ? ' ' . $ones[$n % 10] : '');
            };
            $three = function ($n) use ($two) {
                $h = intdiv($n, 100); $r = $n % 100;
                return ($h ? $two($h) . ' Hundred' . ($r ? ' ' : '') : '') . ($r ? $two($r) : '');
            };
            $words = '';
            $thousand = intdiv($number, 1000); $rest = $number % 1000;
            if ($thousand) $words .= $three($thousand) . ' Thousand ';
            if ($rest) $words .= $three($rest);
            return trim($words) ?: 'Zero';
        }
    }
    $amountWords = amountInWords((int) round($amount));
    // Rupee glyph fallback: core PDF fonts (Helvetica) have no ₹ and render it as "?"
    $rs = '<span style="font-family:\'DejaVu Sans\',\'Segoe UI Symbol\',sans-serif;">&#8377;</span>';

    // Secretary signature + seal stamp: local files for PDF, CID-embedded for email (Gmail blocks data URIs)
    $sigFile = file_exists(public_path('img/signature_small.png'))
        ? public_path('img/signature_small.png')
        : public_path('img/signature.png');
    $sealFile = public_path('img/secretary_stamp.png');

    if ($is_pdf ?? false) {
        $sigPath = $sigFile;
        $sealPath = file_exists($sealFile) ? $sealFile : null;
    } elseif (isset($message)) {
        $sigPath = $message->embedData(file_get_contents($sigFile), 'signature.png');
        $sealPath = file_exists($sealFile)
            ? $message->embedData(file_get_contents($sealFile), 'secretary_stamp.png')
            : null;
    } else {
        $sigPath = asset(file_exists($sigFile) ? 'img/signature_small.png' : 'img/signature.png');
        $sealPath = file_exists($sealFile) ? asset('img/secretary_stamp.png') : null;
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Receipt - Humanity Foundation</title>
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
                        <div style="color:#c7d2fe; font-size:12px; margin-top:4px;">A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata - 700028</div>
                        <div style="color:#c7d2fe; font-size:12px; margin-top:2px;">Govt. Registration No: IV-190100489 &nbsp;|&nbsp; Email: donation@hforg.in</div>
                    </td>
                </tr>
                {{-- Title --}}
                <tr>
                    <td style="padding:22px 28px 6px 28px; text-align:center;">
                        <span style="display:inline-block; border:2px solid #2E3093; color:#2E3093; font-size:16px; font-weight:bold; letter-spacing:2px; padding:8px 26px; border-radius:4px;">DONATION RECEIPT</span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:14px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:13px; color:#334155;">
                            <tr>
                                <td style="padding:5px 0;"><strong>Receipt No:</strong> {{ $receiptNo }}</td>
                                <td style="padding:5px 0; text-align:right;"><strong>Date:</strong> {{ $receiptDate }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                {{-- Body --}}
                <tr>
                    <td style="padding:16px 28px 0 28px; font-size:14px; color:#1e293b; line-height:1.8;">
                        Received with thanks from <strong>{{ $donorName }}</strong>
                        @if(!empty($user->employee_id))
                            (Volunteer ID: <strong>{{ $user->employee_id }}</strong>)
                        @endif
                        a sum of <strong>Rupees {{ $amountWords }} Only ({!! $rs !!}{{ number_format($amount, 2) }})</strong>
                        towards <strong>Joining Donation</strong> for <strong>Humanity Foundation</strong>.
                    </td>
                </tr>
                @if(($user->payment_status ?? 'completed') !== 'completed')
                <tr>
                    <td style="padding:14px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#fffbeb; border:1px solid #fde68a; border-radius:6px;">
                            <tr><td style="padding:10px 14px; font-size:12.5px; color:#92400e; line-height:1.6;">
                                <strong>Payment received - under verification.</strong> Your account is currently <strong>under review</strong> and will be activated after approval by the administration. You will receive your Offer Letter by email once approved.
                            </td></tr>
                        </table>
                    </td>
                </tr>
                @endif
                {{-- Details table --}}
                <tr>
                    <td style="padding:18px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #cbd5e1; font-size:13px; color:#334155;">
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc; width:42%;"><strong>Donor Name</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $donorName }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Volunteer ID</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $user->employee_id ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Designation</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $designationLabel }}</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Purpose</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">Joining Donation</td>
                            </tr>
                            <tr>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0; background:#f8fafc;"><strong>Payment Reference</strong></td>
                                <td style="padding:9px 12px; border-bottom:1px solid #e2e8f0;">{{ $paymentRef }}</td>
                            </tr>
                            <tr>
                                <td style="padding:10px 12px; background:#eef2ff; color:#2E3093;"><strong>Amount Received</strong></td>
                                <td style="padding:10px 12px; background:#eef2ff; color:#2E3093;"><strong>{!! $rs !!}{{ number_format($amount, 2) }}</strong> &nbsp;(Rupees {{ $amountWords }} Only)</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                {{-- Footer / signature --}}
                <tr>
                    <td style="padding:26px 28px 0 28px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td style="font-size:12px; color:#64748b; line-height:1.7; width:60%;">
                                    Thank you for your generous support towards building a healthy, safe, strong &amp; valued society.<br>
                                    <em>This is a computer-generated receipt issued from Humanity Foundation donor records.</em>
                                </td>
                                <td style="text-align:right; font-size:13px; color:#334155; vertical-align:top;">
                                    For <strong>Humanity Foundation</strong><br>
                                    <span style="position:relative; display:inline-block; width:170px; height:66px; margin:6px 0 2px 0; text-align:center;">
                                        @if($sealPath)
                                            <img src="{{ $sealPath }}" alt="Secretary Seal — Humanity Foundation"
                                                 style="position:absolute; top:-4px; right:-8px; width:76px; height:76px; transform:rotate(-10deg); opacity:.92; mix-blend-mode:multiply; pointer-events:none;">
                                        @endif
                                        <img src="{{ $sigPath }}" alt="Signature of Sk Alamgir, Secretary" style="height:42px; margin-top:22px;">
                                    </span><br>
                                    <span style="border-top:1px solid #94a3b8; padding-top:6px; display:inline-block;"><strong>Sk Alamgir</strong><br><span style="font-size:11px; color:#64748b;">Secretary, Humanity Foundation &nbsp;(with seal)</span></span>
                                </td>
                            </tr>
                        </table>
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
