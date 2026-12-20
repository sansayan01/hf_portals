@php
    $dm = \App\Support\DmOfferLetter::make($user);
    $fontDir = public_path('fonts/ro');

    $logoPath = file_exists(public_path('img/logo_small.png')) ? public_path('img/logo_small.png') : public_path('img/logo 1.png');
    $sigPath = file_exists(public_path('img/signature_small.png')) ? public_path('img/signature_small.png') : public_path('img/signature.png');
    $sealPath = public_path('img/secretary_stamp.png');
    $watermarkPath = public_path('img/ro_watermark_pdf.png');
    $barcodePath = public_path('img/ro_barcode.png');

    // Dedicated glyph fallbacks (brand subsets do not cover the Rupee sign / symbols)
    $rs = '<span style="font-family:\'DejaVu Sans\', sans-serif;">&#8377;</span>';
    $tick = '<span style="font-family:\'DejaVu Sans\', sans-serif;font-size:9px;">&#10003;</span>';
    $arrow = '<span style="font-family:\'DejaVu Sans\', sans-serif;">&rarr;</span>';
    $photoStyle = $dm['photo_style'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Offer Letter - {{ $dm['full_name'] }} (DM) - Humanity Foundation</title>
<style>
    @font-face { font-family:'Manrope'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/Manrope-Regular.ttf") format("truetype"); }
    @font-face { font-family:'Manrope'; font-style:normal; font-weight:bold; src:url("{{ $fontDir }}/Manrope-Bold.ttf") format("truetype"); }
    @font-face { font-family:'ManropeSB'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/Manrope-SemiBold.ttf") format("truetype"); }
    @font-face { font-family:'ManropeXB'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/Manrope-ExtraBold.ttf") format("truetype"); }
    @font-face { font-family:'Bricolage'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/BricolageGrotesque-ExtraBold.ttf") format("truetype"); }
    @font-face { font-family:'Mono'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/JetBrainsMono-Regular.ttf") format("truetype"); }
    @font-face { font-family:'Mono'; font-style:normal; font-weight:bold; src:url("{{ $fontDir }}/JetBrainsMono-Bold.ttf") format("truetype"); }
    @font-face { font-family:'MonoMed'; font-style:normal; font-weight:normal; src:url("{{ $fontDir }}/JetBrainsMono-Medium.ttf") format("truetype"); }
    @font-face { font-family:'Instrument'; font-style:italic; font-weight:normal; src:url("{{ $fontDir }}/InstrumentSerif-Italic.ttf") format("truetype"); }

    @page { size: A4; margin: 0; }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Manrope','DejaVu Sans',sans-serif; color:#1c2434; font-size:12px; line-height:1.45; }

    .pdf-page { position:relative; width:210mm; height:296mm; overflow:hidden; page-break-after:always; background-color:#ffffff; background-image:url("{{ $watermarkPath }}"); background-repeat:no-repeat; background-position:center center; background-size:142mm auto; }
    .pdf-page.last { page-break-after:auto; }

    .topband { width:100%; border-collapse:collapse; table-layout:fixed; }
    .topband td { height:8px; padding:0; font-size:0; line-height:0; }

    .inner { padding:7mm 12mm 0 12mm; }

    .mono { font-family:'Mono','DejaVu Sans',monospace; }
    .gold { color:#b47e14; }
    .navy { color:#0a0f24; }
    .muted { color:#66738c; }
    .strong { font-family:'Manrope','DejaVu Sans',sans-serif; font-weight:bold; color:#0a0f24; }

    /* Letterhead */
    .lh { width:100%; border-collapse:collapse; }
    .lh td { vertical-align:middle; }
    .lh-logo { width:78px; }
    .lh-logo img { width:68px; height:68px; }
    .lh-name { font-family:'Bricolage','Manrope',sans-serif; font-size:24px; color:#0a0f24; line-height:1.05; letter-spacing:-0.3px; }
    .lh-name .em { font-family:'Instrument','DejaVu Serif',serif; font-style:italic; color:#b47e14; font-size:25px; }
    .lh-sub { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:8px; letter-spacing:1.6px; text-transform:uppercase; color:#0e7a5f; margin-top:3px; }
    .lh-meta { font-size:9px; line-height:1.5; color:#3c4a63; margin-top:3px; }
    .lh-meta b { color:#0a0f24; }
    .lh-contact { width:150px; text-align:right; font-size:9px; line-height:1.6; color:#3c4a63; }
    .lh-contact b { color:#0a0f24; font-weight:bold; }

    .lh-rule { height:2.5px; background-color:#0a0f24; margin-top:5px; }
    .lh-rule2 { height:1px; background-color:#e0a52e; margin-top:2px; margin-bottom:6px; }

    /* Meta row */
    .meta { width:100%; border-collapse:collapse; }
    .meta td { vertical-align:top; }
    .refbox { display:inline-block; font-family:'Mono','DejaVu Sans',monospace; font-size:10px; color:#3c4a63; background-color:#fbf7ee; border:1px solid #d9e0ec; padding:4px 10px; }
    .refbox b { color:#b47e14; }
    .barcode { display:block; width:128px; height:15px; margin-top:3px; }
    .meta-right { text-align:right; font-family:'Mono','DejaVu Sans',monospace; font-size:10px; color:#3c4a63; }
    .meta-right b { color:#0a0f24; }
    .stamp-original { display:inline-block; margin-top:4px; font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:8px; letter-spacing:1.5px; text-transform:uppercase; color:#0a5c48; border:2px solid #0e7a5f; padding:3px 8px; background-color:#eef7f3; }

    /* Title */
    .doc-title { text-align:center; margin-top:5px; }
    .doc-title .over { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:8px; letter-spacing:2.5px; text-transform:uppercase; color:#b47e14; }
    .doc-title h1 { font-family:'Bricolage','Manrope',sans-serif; font-weight:normal; font-size:20px; letter-spacing:3px; color:#0a0f24; text-transform:uppercase; margin-top:1px; }
    .doc-title .rule { width:86px; height:3px; background-color:#e0a52e; margin:4px auto 0 auto; }

    /* Candidate */
    .candidate { width:100%; border-collapse:collapse; margin-top:7px; }
    .candidate td.cand-left { border:1px solid #d9e0ec; border-left:5px solid #e0a52e; background-color:#ffffff; vertical-align:top; padding:0; }
    .candidate td.cand-photo { width:94px; background-color:#f7f9fc; border:1px solid #d9e0ec; border-left:1px solid #e8edf5; text-align:center; vertical-align:middle; padding:5px 4px; }
    .cand-table { width:100%; border-collapse:collapse; }
    .cand-table td { padding:4px 10px; vertical-align:top; font-size:11px; line-height:1.38; }
    .cand-table tr + tr td { border-top:1px solid #e8edf5; }
    .cand-table td.k { width:122px; font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:7.5px; letter-spacing:1px; text-transform:uppercase; color:#66738c; white-space:nowrap; }
    .cand-table .name { font-family:'Bricolage','Manrope',sans-serif; font-size:16px; color:#0a0f24; }
    .cand-table .val b { color:#0a0f24; }
    .photo-frame { width:70px; height:84px; border:1px solid #d9e0ec; background-color:#ffffff; margin:0 auto; padding:2px; text-align:center; }
    .photo-frame img { display:block; margin:0 auto; }
    .photo-placeholder { width:56px; height:64px; border:1px dashed #aebbd2; background-color:#ffffff; margin:0 auto; padding-top:22px; color:#66738c; font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:6px; letter-spacing:1px; line-height:1.4; text-align:center; }
    .plabel { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:6px; letter-spacing:1.2px; text-transform:uppercase; color:#66738c; text-align:center; line-height:1.5; margin-top:5px; }

    .greeting { font-family:'Manrope','DejaVu Sans',sans-serif; font-weight:bold; font-size:12px; color:#0a0f24; margin-top:7px; }
    p.body { font-size:11px; line-height:1.47; color:#3c4a63; margin-top:4px; text-align:justify; }
    p.body b { color:#0a0f24; font-weight:bold; }
    p.body .hl { color:#b47e14; font-weight:bold; }

    /* Section title */
    .sec { width:100%; border-collapse:collapse; margin-top:6px; margin-bottom:4px; }
    .sec td { vertical-align:middle; }
    .sec .no { width:30px; }
    .sec .no span { display:inline-block; font-family:'Bricolage','Manrope',sans-serif; font-size:10.5px; color:#0a0f24; background-color:#e0a52e; padding:2px 6px; line-height:1.3; }
    .sec h2 { font-family:'Mono','DejaVu Sans',monospace; font-size:9.5px; font-weight:bold; letter-spacing:1.4px; text-transform:uppercase; color:#0a0f24; white-space:nowrap; padding-right:10px; }
    .sec .line { width:100%; }
    .sec .line div { height:1px; background-color:#c9d3e3; }

    /* Generic data tables */
    table.data { width:100%; border-collapse:collapse; table-layout:fixed; font-size:10.5px; }
    table.data th { background-color:#0a0f24; color:#ffffff; font-family:'Mono','DejaVu Sans',monospace; font-size:7.5px; font-weight:bold; letter-spacing:0.8px; text-transform:uppercase; text-align:left; padding:5px 8px; border-bottom:2px solid #e0a52e; }
    table.data td { padding:4px 8px; border:1px solid #d9e0ec; color:#3c4a63; vertical-align:top; line-height:1.38; }
    table.data td b { color:#0a0f24; font-weight:bold; }
    table.data td.r, table.data th.r { text-align:right; }
    table.data td.alt { background-color:#f9fbfe; }
    table.data td.amt { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; color:#0a0f24; white-space:nowrap; }
    table.data td.rate { color:#b47e14; font-weight:bold; white-space:nowrap; font-family:'Manrope','DejaVu Sans',sans-serif; }
    table.data tr.total td { background-color:#131b3d; color:#ffffff; font-weight:bold; border-top:2px solid #e0a52e; border-color:#131b3d; }
    table.data tr.total td b { color:#ffffff; }
    table.data tr.total td.amt { color:#f0be58; }

    /* Appointment summary */
    table.def { table-layout:fixed; border-collapse:collapse; }
    table.def td { font-size:10.5px; padding:4px 8px; border:1px solid #d9e0ec; vertical-align:top; line-height:1.38; }
    table.def td.k { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:7.5px; letter-spacing:0.7px; text-transform:uppercase; color:#66738c; background-color:#f7f9fc; white-space:nowrap; }
    table.def td.v { font-family:'ManropeSB','Manrope','DejaVu Sans',sans-serif; color:#2b3852; }
    table.def td.v b, table.def td.v strong { color:#0a0f24; font-family:'Manrope','DejaVu Sans',sans-serif; font-weight:bold; }

    /* KPI tiles */
    .kpis { width:100%; border-collapse:separate; border-spacing:6px 0; margin-left:-6px; margin-right:-6px; margin-bottom:6px; }
    .kpis td.kpicell { width:25%; vertical-align:top; padding:0; }
    .kpi { width:100%; border-collapse:collapse; background-color:#fdf3dc; border:1px solid #e3d7ba; border-top:3px solid #e0a52e; }
    .kpi td { text-align:center; padding:2px 5px 1px 5px; }
    .kpi .val { font-family:'Bricolage','Manrope',sans-serif; font-size:15px; color:#0a0f24; line-height:1.12; }
    .kpi .val small { font-family:'Bricolage','Manrope',sans-serif; font-size:9.5px; color:#b47e14; }
    .kpi .lbl { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:6.5px; letter-spacing:0.7px; text-transform:uppercase; color:#66738c; padding-top:2px; line-height:1.35; }

    .note { font-size:9px; line-height:1.45; color:#66738c; margin-top:4px; text-align:justify; }
    .note b { color:#3c4a63; font-weight:bold; }
    .cont-note { text-align:right; font-family:'Mono','DejaVu Sans',monospace; font-size:8px; letter-spacing:1px; text-transform:uppercase; color:#66738c; margin-top:5px; }
    .cont-note b { color:#b47e14; }

    /* Page 2 */
    .cont-head { width:100%; border-collapse:collapse; margin-top:0; }
    .cont-head td { font-family:'Mono','DejaVu Sans',monospace; font-size:8px; letter-spacing:0.8px; text-transform:uppercase; color:#66738c; border-bottom:1px solid #d9e0ec; padding-bottom:6px; vertical-align:bottom; }
    .cont-head td.right { text-align:right; }
    .cont-head b { color:#0a0f24; }

    /* Targets */
    table.targets { table-layout:fixed; }
    table.targets td { padding:2px 8px; }
    table.targets td.ic { width:26px; padding-right:0; vertical-align:top; }
    .ic-box { width:22px; height:22px; background-color:#fdf3dc; border:1px solid #ead9ae; text-align:center; padding-top:4px; color:#b47e14; }
    .tgt-txt { font-size:10px; line-height:1.36; color:#3c4a63; }
    .tgt-txt b { color:#0a0f24; }

    /* Terms */
    table.terms { width:100%; border-collapse:collapse; }
    table.terms td { vertical-align:top; padding:0 0 1px 0; }
    table.terms td.tn { width:28px; padding-top:1px; }
    table.terms td.tn span { display:inline-block; font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:7.5px; color:#b47e14; background-color:#fbf7ee; border:1px solid #ead9ae; padding:1px 4px; }
    table.terms td.tx { font-size:9.5px; line-height:1.32; color:#3c4a63; text-align:justify; }
    table.terms td.tx b { color:#0a0f24; font-weight:bold; }

    /* Docs strip */
    .docs-wrap { margin-top:4px; border:1px solid #d9e0ec; background-color:#f7f9fc; padding:3px 6px; }
    .docs { width:100%; border-collapse:collapse; }
    .docs td { vertical-align:middle; padding:0 2px; }
    .docs td.dt { width:68px; font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:6.5px; letter-spacing:0.7px; text-transform:uppercase; color:#0a0f24; line-height:1.4; padding-left:0; }
    .docs td.chip { text-align:center; }
    .docs td.chip span { display:inline-block; font-size:8px; font-weight:bold; color:#3c4a63; background-color:#ffffff; border:1px solid #d9e0ec; padding:2px 5px; white-space:nowrap; }
    .docs td.chip em { font-style:normal; color:#66738c; font-weight:normal; }

    /* Acceptance */
    .accept { margin-top:4px; border:1px dashed #d4b46a; background-color:#fbf7ee; padding:4px 10px; }
    .accept p { font-size:10px; line-height:1.35; color:#3c4a63; text-align:justify; }
    .accept b { color:#0a0f24; }

    /* Signatures */
    .sigs { width:100%; border-collapse:collapse; margin-top:5px; }
    .sigs td { width:50%; vertical-align:top; padding:0 20px; }
    .sigs td.left { padding-left:30px; }
    .sigs td.right { padding-right:30px; }
    .sig-box { position:relative; }
    .sig-line { border-bottom:1.5px solid #0a0f24; height:32px; text-align:center; padding-bottom:2px; vertical-align:bottom; }
    .sig-line img.sig { height:28px; }
    .seal-img { position:absolute; top:-24px; right:-4px; width:84px; }
    .who { text-align:center; margin-top:5px; }
    .who .role { font-family:'Mono','DejaVu Sans',monospace; font-weight:bold; font-size:8.5px; letter-spacing:1.2px; text-transform:uppercase; color:#0a5c48; }
    .who .org { font-size:9.5px; color:#66738c; margin-top:2px; }
    .blank { text-align:center; font-family:'Mono','DejaVu Sans',monospace; font-size:7.5px; letter-spacing:0.9px; text-transform:uppercase; color:#66738c; margin-top:5px; }

    /* Footer band */
    .pdf-footer { position:absolute; left:12mm; right:12mm; bottom:5mm; background-color:#0a0f24; border-top:3px solid #e0a52e; width:186mm; }
    .pdf-footer table { width:100%; border-collapse:collapse; }
    .pdf-footer td { font-family:'Mono','DejaVu Sans',monospace; font-size:7.5px; color:#b8c1d6; padding:6px 10px; vertical-align:middle; letter-spacing:0.4px; }
    .pdf-footer td.mid { text-align:center; color:#dde3ef; }
    .pdf-footer td.right { text-align:right; }
    .pdf-footer b { color:#f0be58; }
</style>
</head>
<body>

<!-- ============================ PAGE 1 ============================ -->
<div class="pdf-page">
    <table class="topband" cellspacing="0" cellpadding="0">
        <tr>
            <td width="38%" style="background-color:#070b1d;"></td>
            <td width="34%" style="background-color:#1e2a5e;"></td>
            <td width="12%" style="background-color:#e0a52e;"></td>
            <td width="16%" style="background-color:#0e7a5f;"></td>
        </tr>
    </table>

    <div class="inner">
        <!-- Letterhead -->
        <table class="lh" cellspacing="0" cellpadding="0">
            <tr>
                <td class="lh-logo"><img src="{{ $logoPath }}" alt="Humanity Foundation"></td>
                <td>
                    <div class="lh-name">Humanity <span class="em">Foundation</span></div>
                    <div class="lh-sub">A Registered Non-Government Organization (Trust)</div>
                    <div class="lh-meta">
                        <b>Govt. Reg. No.:</b> IV-190100489 &nbsp;|&nbsp; <b>NGO Darpan ID:</b> WB/2024/0469545<br>
                        A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata &mdash; 700028
                    </div>
                </td>
                <td class="lh-contact">
                    <b>+91 97355 63157</b><br>
                    info@hforg.in<br>
                    www.hforg.in
                </td>
            </tr>
        </table>
        <div class="lh-rule"></div>
        <div class="lh-rule2"></div>

        <!-- Meta -->
        <table class="meta" cellspacing="0" cellpadding="0">
            <tr>
                <td>
                    <span class="refbox">Ref: <b>{{ $dm['ref_no'] }}</b></span>
                    @if (file_exists($barcodePath))
                        <img class="barcode" src="{{ $barcodePath }}" alt="">
                    @endif
                </td>
                <td class="meta-right">
                    Date: <b>{{ $dm['issued_date'] }}</b> &nbsp;|&nbsp; Place: <b>{{ $dm['place'] }}</b><br>
                    <span class="stamp-original">Original &middot; For Candidate</span>
                </td>
            </tr>
        </table>

        <!-- Title -->
        <div class="doc-title">
            <div class="over">Humanity Foundation &middot; Engagement Letter</div>
            <h1>Offer of Engagement</h1>
            <div class="rule"></div>
        </div>

        <!-- Candidate -->
        <table class="candidate" cellspacing="0" cellpadding="0">
            <tr>
                <td class="cand-left">
                    <table class="cand-table" cellspacing="0" cellpadding="0">
                        <tr>
                            <td class="k">Candidate</td>
                            <td class="val"><span class="name">{{ $dm['full_name'] }}</span></td>
                        </tr>
                        <tr>
                            <td class="k">Volunteer ID</td>
                            <td class="val"><b>{{ $dm['employee_id'] }}</b> &nbsp;|&nbsp; Aadhaar: <b>{{ $dm['aadhaar_display'] }}</b></td>
                        </tr>
                        <tr>
                            <td class="k">Duty Station</td>
                            <td class="val">{{ $dm['station_full'] }}</td>
                        </tr>
                    </table>
                </td>
                <td class="cand-photo">
                    @if (!empty($dm['photo_file']))
                        <div class="photo-frame"><img src="{{ $dm['photo_file'] }}" style="{{ $photoStyle }}" alt=""></div>
                    @else
                        <div class="photo-placeholder">PHOTO</div>
                        <div class="plabel">Affix<br>Photograph</div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="greeting">Dear {{ $dm['full_name'] }},</div>
        <p class="body">
            We are pleased to offer you the position of <span class="hl">District Manager (DM)</span> with Humanity Foundation.
            In this role you will lead the Block Manager (BM) teams across the above district, expand HF health membership
            through your team, monitor surveys, doctor appointments and collections, and support health camps &mdash; working under
            the supervision of your Head of State (HS)@if ($dm['hs_name'] !== ''), <b>{{ $dm['hs_name'] }}</b>@endif.
            This honorarium-based engagement will be <b>effective from {{ $dm['effective_date'] }}</b>, subject to verification
            of the documents furnished by you.
        </p>

        <!-- 1. Appointment summary -->
        <table class="sec" cellspacing="0" cellpadding="0">
            <tr>
                <td class="no"><span>01</span></td>
                <td><h2>Appointment Summary</h2></td>
                <td class="line"><div></div></td>
            </tr>
        </table>
        <table class="data def" cellspacing="0" cellpadding="0">
            <tr>
                <td class="k" style="width:16%;">Designation</td><td class="v" style="width:34%;"><strong>District Manager (DM)</strong></td>
                <td class="k" style="width:16%;">Department</td><td class="v" style="width:34%;">Field Operations &mdash; Health Membership</td>
            </tr>
            <tr>
                <td class="k">Duty Station</td><td class="v">{{ $dm['station_short'] }}</td>
                <td class="k">Reporting To</td><td class="v">{{ $dm['reporting_to'] }}</td>
            </tr>
            <tr>
                <td class="k">Engagement Type</td><td class="v">Honorarium-based (not regular employment)</td>
                <td class="k">Effective Date</td><td class="v"><strong>{{ $dm['effective_date'] }}</strong></td>
            </tr>
            <tr>
                <td class="k">Working Days</td><td class="v">26 per month (duty roster)</td>
                <td class="k">Basis</td><td class="v"><strong>Performance-linked (POP)</strong></td>
            </tr>
        </table>

        <!-- 2. Compensation -->
        <table class="sec" cellspacing="0" cellpadding="0">
            <tr>
                <td class="no"><span>02</span></td>
                <td><h2>Compensation &amp; Performance Honorarium</h2></td>
                <td class="line"><div></div></td>
            </tr>
        </table>

        <table class="kpis" cellspacing="0" cellpadding="0">
            <tr>
                <td class="kpicell">
                    <table class="kpi" cellspacing="0" cellpadding="0"><tr><td>
                        <div class="val">{!! $rs !!}5 <small>/ card</small></div>
                        <div class="lbl">Team Card Rate</div>
                    </td></tr></table>
                </td>
                <td class="kpicell">
                    <table class="kpi" cellspacing="0" cellpadding="0"><tr><td>
                        <div class="val">10 <small>BMs</small></div>
                        <div class="lbl">Team Size (500 ROs)</div>
                    </td></tr></table>
                </td>
                <td class="kpicell">
                    <table class="kpi" cellspacing="0" cellpadding="0"><tr><td>
                        <div class="val">0.4%</div>
                        <div class="lbl">Team Billing Commission</div>
                    </td></tr></table>
                </td>
                <td class="kpicell">
                    <table class="kpi" cellspacing="0" cellpadding="0"><tr><td>
                        <div class="val">{!! $rs !!}8,25,000</div>
                        <div class="lbl">Indicative / Month</div>
                    </td></tr></table>
                </td>
            </tr>
        </table>

        <table class="data" cellspacing="0" cellpadding="0">
            <tr>
                <th style="width:28%">Component</th>
                <th style="width:25%">Basis</th>
                <th style="width:12%">Rate</th>
                <th style="width:18%">Monthly Target</th>
                <th class="r" style="width:17%">Indicative Amount</th>
            </tr>
            <tr>
                <td><b>Team Health Card Honorarium</b></td>
                <td>Per verified district team card enrolment</td>
                <td class="rate">{!! $rs !!}5 / card</td>
                <td>65,000 cards <span class="muted">(2,500/day &times; 26 days; 500 ROs &times; 130)</span></td>
                <td class="r amt">{!! $rs !!}3,25,000</td>
            </tr>
            <tr>
                <td class="alt"><b>Team Medical Billing Commission</b></td>
                <td class="alt">% of verified district team collections (Medicine + Pathology + Hospital)</td>
                <td class="alt rate">0.4%</td>
                <td class="alt">{!! $rs !!}12,50,00,000 team billing <span class="muted">(500 ROs &times; {!! $rs !!}2,50,000)</span></td>
                <td class="alt r amt">{!! $rs !!}5,00,000</td>
            </tr>
            <tr class="total">
                <td colspan="4"><b>Total indicative honorarium at 100% prescribed team targets</b></td>
                <td class="r amt">{!! $rs !!}8,25,000 / month</td>
            </tr>
        </table>

        <p class="note">
            <b>Note:</b> There is no fixed monthly honorarium or travel allowance under this engagement.
            The entire honorarium is performance-linked and indicative earnings are shown at 100% of prescribed monthly
            targets. It is payable solely on verified district team card enrolments and verified district team billing collections recorded in
            Foundation systems, and will be proportionately lower at lower achievement levels
            (e.g., at 50% of team card &amp; billing targets, approx. {!! $rs !!}4,12,500).
            Honorarium is disbursed by the <b>10th of the following month</b>.
        </p>

        <div class="cont-note">Continued on page 2 <b>{!! $arrow !!}</b></div>
    </div>
</div>

<!-- ============================ PAGE 2 ============================ -->
<div class="pdf-page last">
    <table class="topband" cellspacing="0" cellpadding="0">
        <tr>
            <td width="38%" style="background-color:#070b1d;"></td>
            <td width="34%" style="background-color:#1e2a5e;"></td>
            <td width="12%" style="background-color:#e0a52e;"></td>
            <td width="16%" style="background-color:#0e7a5f;"></td>
        </tr>
    </table>

    <div class="inner">
        <table class="cont-head" cellspacing="0" cellpadding="0">
            <tr>
                <td>Humanity Foundation &middot; Offer of Engagement &mdash; DM</td>
                <td class="right">Ref: <b>{{ $dm['ref_no'] }}</b> &middot; Page 2 of 2</td>
            </tr>
        </table>

        <!-- 3. Targets -->
        <table class="sec" cellspacing="0" cellpadding="0" style="margin-top:10px;">
            <tr>
                <td class="no"><span>03</span></td>
                <td><h2>Key Targets &amp; Responsibilities</h2></td>
                <td class="line"><div></div></td>
            </tr>
        </table>
        <table class="data targets" cellspacing="0" cellpadding="0">
            <tr>
                <th style="width:46%">Key Responsibility</th>
                <th style="width:27%">Daily Target</th>
                <th style="width:27%">Monthly Target</th>
            </tr>
            <tr>
                <td>
                    <table cellspacing="0" cellpadding="0" style="width:100%;"><tr>
                        <td class="ic"><div class="ic-box">{!! $tick !!}</div></td>
                        <td class="tgt-txt"><b>Team Health Membership Cards</b> &mdash; monitor BM/RO enrolments &amp; renewals</td>
                    </tr></table>
                </td>
                <td>2,500 cards (team)</td><td><b>65,000 cards</b></td>
            </tr>
            <tr>
                <td class="alt">
                    <table cellspacing="0" cellpadding="0" style="width:100%;"><tr>
                        <td class="ic"><div class="ic-box">{!! $tick !!}</div></td>
                        <td class="tgt-txt"><b>Doctor Appointments (Team)</b> &mdash; generation &amp; follow-up tracking</td>
                    </tr></table>
                </td>
                <td class="alt">~4,000 appointments</td><td class="alt"><b>1,00,000 appointments</b></td>
            </tr>
            <tr>
                <td>
                    <table cellspacing="0" cellpadding="0" style="width:100%;"><tr>
                        <td class="ic"><div class="ic-box">{!! $tick !!}</div></td>
                        <td class="tgt-txt"><b>BM Supervision &amp; Monitoring</b> &mdash; BM attendance, reporting &amp; field activity review</td>
                    </tr></table>
                </td>
                <td>Daily review</td><td><b>10 BMs</b> active &amp; reporting
            </tr>
            <tr>
                <td class="alt">
                    <table cellspacing="0" cellpadding="0" style="width:100%;"><tr>
                        <td class="ic"><div class="ic-box">{!! $tick !!}</div></td>
                        <td class="tgt-txt"><b>Collections Verification</b> &mdash; district team fees &amp; bills deposited daily, reconciliation</td>
                    </tr></table>
                </td>
                <td class="alt" colspan="2">Daily verification before day-end</td>
            </tr>
            <tr>
                <td>
                    <table cellspacing="0" cellpadding="0" style="width:100%;"><tr>
                        <td class="ic"><div class="ic-box">{!! $tick !!}</div></td>
                        <td class="tgt-txt"><b>Camp &amp; Field Coordination</b> &mdash; health camps, beneficiary mobilization with Head Office</td>
                    </tr></table>
                </td>
                <td colspan="2">As scheduled by Head Office</td>
            </tr>
        </table>

        <!-- 4. Terms -->
        <table class="sec" cellspacing="0" cellpadding="0">
            <tr>
                <td class="no"><span>04</span></td>
                <td><h2>Terms &amp; Conditions of Engagement</h2></td>
                <td class="line"><div></div></td>
            </tr>
        </table>
        <table class="terms" cellspacing="0" cellpadding="0">
            <tr>
                <td class="tn"><span>01</span></td>
                <td class="tx"><b>Nature of engagement:</b> This is an honorarium-based engagement with a registered Trust. It does not create regular employment, and no claim to permanent absorption shall arise from this engagement.</td>
            </tr>
            <tr>
                <td class="tn"><span>02</span></td>
                <td class="tx"><b>Verification:</b> This offer is contingent upon verification of documents furnished by you. Any false information may lead to immediate termination.</td>
            </tr>
            <tr>
                <td class="tn"><span>03</span></td>
                <td class="tx"><b>Payment:</b> The performance honorarium is disbursed by the <b>10th of the following month</b> against verified district team performance recorded in Foundation systems.</td>
            </tr>
            <tr>
                <td class="tn"><span>04</span></td>
                <td class="tx"><b>Performance-linked structure:</b> The Foundation reserves the right to revise performance honorarium rates or switch to a Payment-on-Performance (POP) structure prospectively by written notice.</td>
            </tr>
            <tr>
                <td class="tn"><span>05</span></td>
                <td class="tx"><b>Daily reporting:</b> Daily district team reporting to the HS is mandatory. A delay of 3 days attracts a deduction of {!! $rs !!}300; 5 days will invite a Show Cause notice; 10 days may lead to termination.</td>
            </tr>
            <tr>
                <td class="tn"><span>06</span></td>
                <td class="tx"><b>Collections:</b> DM shall ensure all district team fees and bills collected in the field are deposited and verified daily. Any discrepancy must be escalated to the HS the same day; retention of collected amounts is strictly prohibited and may invite disciplinary action and recovery.</td>
            </tr>
            <tr>
                <td class="tn"><span>07</span></td>
                <td class="tx"><b>Minimum service for dues:</b> A minimum of 40 days of service is required to claim any honorarium or dues upon separation.</td>
            </tr>
            <tr>
                <td class="tn"><span>08</span></td>
                <td class="tx"><b>Notice &amp; termination:</b> Either side may end this engagement with one month&rsquo;s notice. The Foundation may terminate immediately for misconduct, non-performance, or integrity issues.</td>
            </tr>
            <tr>
                <td class="tn"><span>09</span></td>
                <td class="tx"><b>Conduct:</b> Official ID card must be carried during duty hours. DM is responsible for district team discipline and conduct. Offering of unauthorised external products or services is strictly prohibited.</td>
            </tr>
            <tr>
                <td class="tn"><span>10</span></td>
                <td class="tx"><b>Confidentiality:</b> Beneficiary and member information obtained during duty must be kept strictly confidential and used only for Foundation work.</td>
            </tr>
            <tr>
                <td class="tn"><span>11</span></td>
                <td class="tx"><b>Attendance:</b> Regular attendance on rostered working days is mandatory for you and your district team. No honorarium is payable for unapproved absence.</td>
            </tr>
            <tr>
                <td class="tn"><span>12</span></td>
                <td class="tx"><b>Flexibility &amp; team accountability:</b> Duty station, district and team composition may be reallocated as per organizational requirement. DM is accountable for BM reporting, attendance and collections verification in the assigned district.</td>
            </tr>
        </table>

        <div class="docs-wrap">
            <table class="docs" cellspacing="0" cellpadding="0">
                <tr>
                    <td class="dt">Documents<br>to Submit</td>
                    <td class="chip"><span>Aadhaar Card</span></td>
                    <td class="chip"><span>PAN <em>(optional)</em></span></td>
                    <td class="chip"><span>Passport Photo</span></td>
                    <td class="chip"><span>Bank Details</span></td>
                    <td class="chip"><span>Education Certificate</span></td>
                </tr>
            </table>
        </div>

        <!-- Acceptance -->
        <div class="accept">
            <p>
                <b>Acceptance:</b> I have read and understood the terms above. I accept this offer of engagement
                as District Manager with Humanity Foundation and agree to abide by the Foundation&rsquo;s rules,
                reporting structure and code of conduct.
            </p>
        </div>

        <table class="sigs" cellspacing="0" cellpadding="0">
            <tr>
                <td class="left">
                    <div class="sig-line"></div>
                    <div class="blank">Signature of Candidate</div>
                    <div class="who">
                        <div class="role">{{ $dm['full_name'] }}</div>
                        <div class="org">Date: ______________ &nbsp;|&nbsp; Place: ______________</div>
                    </div>
                </td>
                <td class="right">
                    <div class="sig-box">
                        <div class="sig-line"><img class="sig" src="{{ $sigPath }}" alt="Signature"></div>
                        @if (file_exists($sealPath))
                            <img class="seal-img" src="{{ $sealPath }}" alt="">
                        @endif
                    </div>
                    <div class="who" style="margin-top:0;">
                        <div class="role">Sk Alamgir</div>
                        <div class="org">Secretary, Humanity Foundation &nbsp;(with seal)</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="pdf-footer">
        <table cellspacing="0" cellpadding="0">
            <tr>
                <td><b>HF</b> &middot; Offer of Engagement &middot; DM</td>
                <td class="mid">info@hforg.in &nbsp;|&nbsp; www.hforg.in &nbsp;|&nbsp; +91 97355 63157</td>
                <td class="right">Page 2 of 2</td>
            </tr>
        </table>
    </div>
</div>

</body>
</html>
