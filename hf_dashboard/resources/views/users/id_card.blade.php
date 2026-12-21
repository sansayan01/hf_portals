<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $user->profile?->full_name ?? $user->employee_id }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://html2canvas.hertzen.com/dist/html2canvas.min.js"></script>
    <style>
        /* ============ Page (offer-letter style preview) ============ */
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background-color: #e2e8f0;
            color: #1e293b;
            font-family: 'Inter', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 36px 0 48px;
            min-height: 100vh;
        }

        h1, h2, p { margin: 0; padding: 0; }

        /* Toolbar (in-flow above the card, so nothing overlaps it) */
        .toolbar {
            width: 540px;
            max-width: 94vw;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 0;
        }

        .toolbar .format-label {
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            margin-right: auto;
        }

        .format-select {
            padding: 10px 12px;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            background: white;
            color: #1e293b;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            outline: none;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .btn:disabled { opacity: 0.65; cursor: wait; transform: none; }

        .btn-primary { background: #008037; color: white; }
        .btn-secondary { background: white; color: #1e293b; }

        .card-wrap { margin-top: 22px; }

        /* ============ ID Card (fixed 540x860px design, no transforms/flex) ============ */
        #id-card {
            width: 540px;
            height: 860px;
            background-color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
            font-family: 'Inter', sans-serif;
        }

        .header-curve {
            background-color: black;
            height: 400px;
            width: 150%;
            margin-left: -25%;
            border-bottom-left-radius: 50%;
            border-bottom-right-radius: 50%;
            position: absolute;
            top: -60px;
            left: 0;
            z-index: 1;
            text-align: center;
            padding-top: 38px;
        }

        .logo-img {
            height: 198px;
            margin: 8px auto 0;
            z-index: 2;
            display: block;
            max-width: 100%;
            object-fit: contain;
        }

        .org-name {
            color: #facc15;
            font-weight: 900;
            font-size: 34px;
            letter-spacing: 0.025em;
            text-transform: uppercase;
            text-align: center;
            width: 66%;
            margin: -5px auto 0;
            line-height: 1.25;
        }

        .org-reg {
            color: #ffffff;
            font-size: 21px;
            font-weight: 700;
            text-align: center;
            margin-top: 3px;
            line-height: 1.5;
        }

        .qr-code {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 110px;
            height: 110px;
            background: #fff;
            padding: 6px;
            border-radius: 10px;
            z-index: 30;
            object-fit: contain;
        }

        .profile-container {
            width: 225px;
            height: 225px;
            border-radius: 50%;
            background: #e0f2fe;
            position: relative;
            z-index: 10;
            margin: 265px auto 0;
            overflow: hidden;
            border: 8px solid white;
            box-shadow: 0 15px 20px rgba(0, 0, 0, 0.1);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .landscape {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        .landscape .hill-1 {
            position: absolute;
            bottom: -20px;
            left: -40px;
            width: 220px;
            height: 110px;
            background: #a3e635;
            border-radius: 50%;
            opacity: 0.8;
        }

        .landscape .hill-2 {
            position: absolute;
            bottom: -40px;
            right: -40px;
            width: 260px;
            height: 130px;
            background: #65a30d;
            border-radius: 50%;
        }

        .landscape .cloud {
            position: absolute;
            background: white;
            border-radius: 40px;
        }

        .cloud-1 { top: 40px; left: 60px; width: 80px; height: 30px; }
        .cloud-2 { top: 70px; left: 80px; width: 60px; height: 20px; }

        .details {
            text-align: center;
            width: 100%;
            position: absolute;
            top: 498px;
            left: 0;
            z-index: 5;
        }

        .person-name {
            color: #dc2626;
            text-transform: uppercase;
            font-weight: 900;
            white-space: nowrap;
            line-height: 1.1;
            margin: 0;
            text-align: center;
        }

        .id-line {
            font-weight: 700;
            color: #1f2937;
            text-align: center;
            margin-top: 5px;
            line-height: 1.2;
        }

        .id-num { color: #ef4444; font-weight: 900; }

        .designation-text {
            color: black;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 33px;
            line-height: 1;
            margin: 6px 0 3px;
            padding: 0 20px;
            text-align: center;
        }

        .geo-details {
            text-align: center;
            font-size: 21px;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.15;
        }

        .geo-details span { display: block; }

        .phone-section {
            position: absolute;
            bottom: 124px;
            width: 100%;
            text-align: center;
            z-index: 10;
        }

        .phone-number {
            font-size: 30px;
            font-weight: 900;
            color: black;
            line-height: 1.2;
        }

        .footer {
            background-color: #000;
            color: white;
            width: 100%;
            height: 115px;
            padding-top: 16px;
            position: absolute;
            bottom: 0;
            left: 0;
            text-align: center;
            font-size: 17px;
            line-height: 1.15;
        }

        .footer-site { font-size: 20px; font-weight: 900; text-align: center; }
        .footer-addr { font-weight: 700; text-align: center; }
        .footer-mob { font-weight: 900; text-align: center; }

        .signature-section {
            position: absolute;
            bottom: 127px;
            right: 5px;
            width: 120px;
            text-align: center;
            z-index: 11;
        }

        .signature-img {
            width: 120px;
            height: 50px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
        }

        .signature-line {
            border-top: 1.5px solid black;
            margin-top: -3px;
        }

        .signature-text {
            font-size: 12px;
            font-weight: 900;
            color: black;
            text-transform: uppercase;
            width: 60%;
            text-align: center;
            margin: 3px auto 0;
        }

        /* Small screens: shrink the preview only (download always captures full size) */
        @media (max-width: 640px) {
            body { padding: 20px 0 32px; }
            .card-wrap { zoom: 0.62; }
            .toolbar { justify-content: center; }
            .toolbar .format-label { margin-right: 0; width: 100%; text-align: center; }
        }
    </style>
</head>

<body>

    <div class="toolbar">
        <span class="format-label">Export Format:</span>
        <select id="format-select" class="format-select">
            <option value="png" {{ ($format ?? 'png') == 'png' ? 'selected' : '' }}>PNG Image</option>
            <option value="pdf" {{ ($format ?? 'png') == 'pdf' ? 'selected' : '' }}>PDF Document</option>
            <option value="jpg" {{ ($format ?? 'png') == 'jpg' ? 'selected' : '' }}>JPG (Canva Compatible)</option>
        </select>
        <button id="download-btn" onclick="downloadID()" class="btn btn-primary">Download ID Card</button>
        <button onclick="window.close()" class="btn btn-secondary">Close</button>
    </div>

    <div class="card-wrap">
        <!-- ID Card Container -->
        <div id="id-card">
            <!-- Curved Header -->
            <div class="header-curve">
                <img src="{{ asset('img/hf_gold_logo.png') }}" alt="Logo" class="logo-img">
                <h1 class="org-name">Humanity Foundation</h1>
                <p class="org-reg">Govt. Reg. : IV-190100489</p>
            </div>

            @if(!empty($qrBase64))
                <img src="{{ $qrBase64 }}" class="qr-code" alt="Verify ID">
            @endif

            <div class="profile-container">
                @if($user->profile && $user->profile->profile_picture)
                    <img src="{{ $user->profile->getProfilePictureUrl() }}" alt="Profile" class="profile-img">
                @else
                    <!-- CSS Landscape Fallback -->
                    <div class="landscape">
                        <div class="cloud cloud-1"></div>
                        <div class="cloud cloud-2"></div>
                        <div class="hill-1"></div>
                        <div class="hill-2"></div>
                    </div>
                @endif
            </div>

            <div class="details">
                @php
                    $name = $user->profile ? $user->profile->full_name : 'N/A';
                    $nameFontSize = '37px';
                    if (strlen($name) > 18)
                        $nameFontSize = '30px';
                    if (strlen($name) > 24)
                        $nameFontSize = '27px';

                    $id_fontSize = '23px';
                    if (strlen($user->employee_id) > 20)
                        $id_fontSize = '20px';
                @endphp
                <h2 class="person-name" style="font-size: {{ $nameFontSize }};">
                    {{ $name }}
                </h2>
                @if(!$user->isSuperAdmin())
                    <p class="id-line" style="font-size: {{ $id_fontSize }};">
                        {{ in_array($user->designation, ['office_in_charge', 'staff', 'camp_organizer']) ? 'Emp. ID' : 'Vol. ID' }}
                        : <span class="id-num">{{ $user->employee_id }}</span>
                    </p>
                @endif

                <div class="designation-text">
                    {{ $user->getDesignationLabel() }}
                </div>

                <div class="geo-details">
                    <span>G.P : {{ $user->profile->gram_panchayat ?? 'N/A' }}</span>
                    <span>Block : {{ $user->profile->block ?? 'N/A' }}</span>
                    <span>District : {{ $user->profile->district ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="phone-section">
                <span class="phone-number">{{ $user->profile->phone_number ?? 'N/A' }}</span>
            </div>

            <div class="signature-section">
                <img src="{{ asset('img/signature.png') }}" class="signature-img">
                <div class="signature-line"></div>
                <div class="signature-text">Sig. of Authority</div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p class="footer-site">www.hforg.in</p>
                <p class="footer-addr">A2, 1st Floor, Shima Apartment,</p>
                <p class="footer-addr">1 K.N. Sen Road, Nagerbazar, Dumdum</p>
                <p class="footer-mob">Mob : +91 97355 63157</p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        // Capture the card exactly as it is previewed: fixed px design,
        // no preview transforms to undo in the clone.
        async function captureCard() {
            const card = document.getElementById('id-card');

            // Wait for webfont + all images so the clone renders identically
            await document.fonts.ready;
            await Promise.all(Array.from(card.querySelectorAll('img')).map(img =>
                img.complete ? null : new Promise(resolve => {
                    img.addEventListener('load', resolve, { once: true });
                    img.addEventListener('error', resolve, { once: true });
                })
            ));

            return html2canvas(card, {
                scale: 3,
                useCORS: true,
                logging: false,
                allowTaint: false,
                letterRendering: true,
                backgroundColor: '#ffffff',
                width: 540,
                height: 860,
                windowWidth: 540,
                windowHeight: 860,
                onclone: function (clonedDoc) {
                    const clonedCard = clonedDoc.getElementById('id-card');
                    clonedCard.style.boxShadow = 'none';
                    clonedCard.style.margin = '0';
                    // Undo any small-screen preview zoom inside the clone
                    const wrap = clonedDoc.querySelector('.card-wrap');
                    if (wrap) {
                        wrap.style.zoom = '1';
                        wrap.style.transform = 'none';
                    }
                }
            });
        }

        async function downloadID() {
            const btn = document.getElementById('download-btn');
            const format = document.getElementById('format-select').value;
            const employeeId = "{{ $user->employee_id }}";
            const oldText = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Generating...';

            try {
                const canvas = await captureCard();

                if (format === 'pdf') {
                    const { jsPDF } = window.jspdf;
                    const imgData = canvas.toDataURL('image/png', 1.0);
                    // ID card physical size in mm (54mm x 86mm vertical)
                    const pdf = new jsPDF({
                        orientation: 'portrait',
                        unit: 'mm',
                        format: [54, 86]
                    });
                    pdf.addImage(imgData, 'PNG', 0, 0, 54, 86);
                    pdf.save(`ID_Card_${employeeId}.pdf`);
                } else if (format === 'jpg') {
                    const link = document.createElement('a');
                    link.download = `ID_Card_${employeeId}.jpg`;
                    link.href = canvas.toDataURL('image/jpeg', 0.95);
                    link.click();
                } else {
                    const link = document.createElement('a');
                    link.download = `ID_Card_${employeeId}.png`;
                    link.href = canvas.toDataURL('image/png', 1.0);
                    link.click();
                }
            } catch (e) {
                console.error('ID card download failed:', e);
                alert('Download failed. Please try again.');
            } finally {
                btn.disabled = false;
                btn.textContent = oldText;
            }
        }
    </script>
</body>

</html>
