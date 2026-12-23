<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Receipt {{ $donation->receipt_number ?? $donation->id }} - Humanity Foundation</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f1f5f9; margin: 0; padding: 24px; color: #0f172a; }
        .sheet { max-width: 800px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 36px 40px; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #e11d48; padding-bottom: 18px; margin-bottom: 22px; }
        .org h1 { margin: 0; font-size: 22px; letter-spacing: -0.02em; color: #0f172a; }
        .org p { margin: 4px 0 0; font-size: 12px; color: #64748b; line-height: 1.5; }
        .tag { text-align: right; }
        .tag h2 { margin: 0; font-size: 16px; color: #e11d48; text-transform: uppercase; letter-spacing: 0.06em; }
        .tag p { margin: 4px 0 0; font-size: 12px; color: #64748b; font-weight: 600; }
        .rows { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .rows td { padding: 9px 0; font-size: 13px; border-bottom: 1px solid #f1f5f9; vertical-align: top; }
        .rows td:first-child { width: 34%; color: #64748b; font-weight: 600; }
        .rows td:last-child { font-weight: 700; color: #0f172a; }
        .amount-box { background: #fef2f2; border: 1px solid #fecaca; border-radius: 10px; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; }
        .amount-box span { font-size: 13px; font-weight: 700; color: #991b1b; text-transform: uppercase; letter-spacing: 0.05em; }
        .amount-box strong { font-size: 26px; color: #b91c1c; font-variant-numeric: tabular-nums; }
        .note { font-size: 12px; color: #64748b; line-height: 1.6; border-top: 1px solid #e2e8f0; padding-top: 16px; }
        .sign { margin-top: 36px; display: flex; justify-content: space-between; align-items: flex-end; }
        .sign div { font-size: 12px; color: #64748b; font-weight: 600; }
        .sign .sig-wrap { position: relative; width: 220px; text-align: center; }
        .sign .sig-wrap .seal { position: absolute; top: -6px; right: -6px; width: 80px; height: 80px; object-fit: contain; transform: rotate(-10deg); opacity: .92; mix-blend-mode: multiply; pointer-events: none; }
        .sign .sig-wrap .sig { display: inline-block; height: 42px; margin-top: 30px; }
        .sign .sig-wrap .caption { border-top: 1px solid #94a3b8; padding-top: 6px; margin-top: 4px; line-height: 1.5; }
        .actions { max-width: 800px; margin: 0 auto 16px; display: flex; justify-content: space-between; align-items: center; }
        .btn { padding: 9px 18px; font-size: 13px; font-weight: 700; border-radius: 8px; border: none; cursor: pointer; text-decoration: none; }
        .btn-print { background: #e11d48; color: #fff; }
        .btn-back { background: #fff; color: #475569; border: 1px solid #cbd5e1; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; max-width: 100%; padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <a href="{{ route('donations.index') }}" class="btn btn-back">Back to Donations</a>
        <button onclick="window.print()" class="btn btn-print">Print / Save PDF</button>
    </div>

    <div class="sheet">
        <div class="top">
            <div class="org">
                <h1>HUMANITY FOUNDATION</h1>
                <p>
                    A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata - 700028<br>
                    Reg. IV-190100489 · NGO Darpan WB/2024/0469545 · 80G &amp; 12A Registered<br>
                    Email: donation@hforg.in · Website: hforg.in
                </p>
            </div>
            <div class="tag">
                <h2>Donation Receipt</h2>
                <p>No. {{ $donation->receipt_number ?? 'PENDING' }}</p>
                <p>Date: {{ ($donation->paid_at ?? $donation->created_at)?->format('d M Y') }}</p>
            </div>
        </div>

        <table class="rows">
            <tr>
                <td>Received from</td>
                <td>{{ $donation->donorName() }}</td>
            </tr>
            @if($donation->email)
                <tr><td>Email</td><td>{{ $donation->email }}</td></tr>
            @endif
            @if($donation->phone)
                <tr><td>Phone</td><td>{{ $donation->phone }}</td></tr>
            @endif
            @if($donation->pan_number)
                <tr><td>PAN</td><td>{{ $donation->pan_number }}</td></tr>
            @endif
            @if($donation->address)
                <tr><td>Address</td><td>{{ $donation->address }}</td></tr>
            @endif
            <tr>
                <td>Payment Method</td>
                <td>{{ $donation->paymentMethodLabel() }} ({{ $donation->sourceLabel() }})</td>
            </tr>
            @if($donation->razorpay_payment_id)
                <tr><td>Payment Reference</td><td>{{ $donation->razorpay_payment_id }}</td></tr>
            @endif
            <tr>
                <td>Purpose</td>
                <td>General Donation{{ $donation->message ? ' — ' . $donation->message : '' }}</td>
            </tr>
        </table>

        <div class="amount-box">
            <span>Amount Received</span>
            <strong>₹{{ number_format((float) $donation->amount, 2) }}</strong>
        </div>

        <div class="note">
            Thank you for supporting Humanity Foundation. Your contribution helps us bring health care
            awareness, medicines and dignity to families across West Bengal. Donations to Humanity
            Foundation are eligible for tax exemption under Section 80G of the Income Tax Act, 1961.
            This is a computer-generated receipt issued from the Humanity Foundation donor records.
        </div>

        @php
            $sigFile = file_exists(public_path('img/signature_small.png'))
                ? 'img/signature_small.png'
                : 'img/signature.png';
            $sealFile = file_exists(public_path('img/secretary_stamp.png'))
                ? 'img/secretary_stamp.png'
                : null;
        @endphp
        <div class="sign">
            <div>Receipt No: {{ $donation->receipt_number ?? '—' }}</div>
            <div class="sig-wrap">
                @if($sealFile)
                    <img class="seal" src="{{ asset($sealFile) }}" alt="Secretary Seal — Humanity Foundation" aria-hidden="true">
                @endif
                <img class="sig" src="{{ asset($sigFile) }}" alt="Signature of Sk Alamgir, Secretary">
                <div class="caption"><strong style="color:#0f172a;">Sk Alamgir</strong><br>Secretary, Humanity Foundation (with seal)</div>
            </div>
        </div>
    </div>
</body>
</html>
