@php
    $dm = \App\Support\DmOfferLetter::make($user);
    $hideControls = $hide_controls ?? false;
    $dmPdfName = 'Offer_Letter_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $dm['full_name']) . '_' . preg_replace('/[^A-Za-z0-9_-]+/', '_', $dm['employee_id']) . '.pdf';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Offer Letter — District Manager (DM) | {{ $dm['full_name'] }} | Humanity Foundation</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .dm-offer{
    --navy-950:#070b1d; --navy-900:#0a0f24; --navy-800:#131b3d; --navy-700:#1e2a5e;
    --gold-600:#b47e14; --gold-500:#e0a52e; --gold-400:#f0be58; --gold-soft:#fdf3dc;
    --emerald:#0e7a5f; --emerald-dark:#0a5c48;
    --ink:#1c2434; --ink-soft:#3c4a63; --muted:#66738c;
    --line:#d9e0ec; --line-soft:#e8edf5; --cream:#fbf7ee;
    --paper:#ffffff;
    font-family:'Manrope',system-ui,sans-serif;color:var(--ink);
  }
  .dm-offer *{margin:0;padding:0;box-sizing:border-box;-webkit-print-color-adjust:exact;print-color-adjust:exact}
  body.bm-body{margin:0;font-family:'Manrope',system-ui,sans-serif;color:#1c2434;background:radial-gradient(900px 500px at 15% -10%,#f3ead3 0%,transparent 60%),radial-gradient(800px 500px at 100% 0%,#e3e8f5 0%,transparent 55%),#e9e4d8;padding:26px 16px 56px}

  /* ---- Screen-only action toolbar ---- */
  .dm-offer .dm-toolbar{max-width:210mm;margin:0 auto 18px;background:linear-gradient(120deg,var(--navy-950),var(--navy-800));color:#fff;border:1px solid rgba(240,190,88,.35);border-radius:14px;padding:13px 18px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;box-shadow:0 18px 40px -22px rgba(7,11,29,.55)}
  .dm-offer .dm-toolbar .tag{font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:.16em;color:var(--navy-900);background:linear-gradient(180deg,var(--gold-400),var(--gold-500));padding:5px 10px;border-radius:999px;white-space:nowrap}
  .dm-offer .dm-toolbar p{font-size:12.5px;color:rgba(255,255,255,.78);line-height:1.5;flex:1;min-width:220px}
  .dm-offer .dm-toolbar p strong{color:#fff}
  .dm-offer .dm-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
  .dm-offer .ro-btn{font-family:'Manrope',sans-serif;font-weight:800;font-size:12.5px;color:var(--navy-900);background:var(--gold-500);border:none;border-radius:999px;padding:10px 18px;cursor:pointer;text-decoration:none;display:inline-flex;align-items:center;gap:6px;line-height:1.2}
  .dm-offer .ro-btn:hover{background:var(--gold-400)}
  .dm-offer .ro-btn:disabled{opacity:.65;cursor:wait}
  .dm-offer .ro-btn.ro-btn-light{background:#fff;color:var(--navy-900)}
  .dm-offer .ro-btn.ro-btn-light:hover{background:#eef2f9}
  .dm-offer .ro-btn.ro-btn-ghost{background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.25)}
  .dm-offer .ro-btn.ro-btn-ghost:hover{background:rgba(255,255,255,.18)}

  /* ---- A4 pages ---- */
  .dm-offer .page{width:210mm;margin:0 auto}
  .dm-offer .sheet{position:relative;display:flex;flex-direction:column;width:210mm;min-height:296mm;margin:0 auto 26px;background:linear-gradient(180deg,#ffffff 0%,#fffdf7 55%,#ffffff 100%);padding:9mm 12mm 7mm;box-shadow:0 30px 70px -30px rgba(28,36,52,.5);overflow:hidden}
  .dm-offer .sheet::before{content:'';position:absolute;top:0;left:0;right:0;height:8px;background:linear-gradient(90deg,var(--navy-950) 0%,var(--navy-700) 38%,var(--gold-500) 72%,var(--emerald) 100%)}
  .dm-offer .cont-head{display:flex;justify-content:space-between;gap:14px;font-family:'JetBrains Mono',monospace;font-size:9.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);border-bottom:1px solid var(--line);padding-bottom:11px;margin-bottom:2px}
  .dm-offer .cont-head strong{color:var(--navy-900)}
  .dm-offer .cont-note{margin-top:auto;padding-top:8px;text-align:right;font-family:'JetBrains Mono',monospace;font-size:9.5px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted)}
  .dm-offer .cont-note strong{color:var(--gold-600)}
  .dm-offer .docs{margin-top:8px;display:flex;flex-wrap:wrap;align-items:center;gap:7px;border:1px solid var(--line);background:#f7f9fc;border-radius:12px;padding:6px 12px}
  .dm-offer .docs-t{font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--navy-900);margin-right:4px}
  .dm-offer .docs .chip{font-size:10.5px;font-weight:700;color:var(--ink-soft);background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 10px}
  .dm-offer .docs .chip em{font-style:normal;color:var(--muted);font-weight:600}
  .dm-offer .watermark{position:absolute;top:47%;left:50%;width:430px;transform:translate(-50%,-50%) rotate(-18deg);opacity:.04;pointer-events:none}

  /* Letterhead */
  .dm-offer .letterhead{display:flex;align-items:center;gap:14px;border-bottom:2.5px solid var(--navy-900);padding:0 0 7px;position:relative}
  .dm-offer .letterhead::after{content:'';position:absolute;left:0;right:0;bottom:-6px;height:1px;background:var(--gold-500)}
  .dm-offer .logo-ring{width:74px;height:74px;border-radius:50%;border:2px solid var(--navy-900);box-shadow:0 0 0 3px #fff,0 0 0 4.5px var(--gold-500);display:grid;place-items:center;background:#fff;flex-shrink:0;overflow:hidden}
  .dm-offer .logo-ring img{width:62px;height:62px;object-fit:contain}
  .dm-offer .lh-main{flex:1;min-width:0}
  .dm-offer .lh-name{font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:25px;letter-spacing:-.015em;color:var(--navy-900);line-height:1.02}
  .dm-offer .lh-name em{font-family:'Instrument Serif',serif;font-style:italic;font-weight:400;color:var(--gold-600);font-size:1.06em}
  .dm-offer .lh-sub{font-family:'JetBrains Mono',monospace;font-size:9px;font-weight:700;letter-spacing:.22em;text-transform:uppercase;color:var(--emerald);margin-top:4px}
  .dm-offer .lh-meta{margin-top:5px;font-size:10.5px;line-height:1.55;color:var(--ink-soft)}
  .dm-offer .lh-meta strong{color:var(--navy-900)}
  .dm-offer .lh-contact{text-align:right;font-size:10.5px;line-height:1.65;color:var(--ink-soft);flex-shrink:0}
  .dm-offer .lh-contact .row{display:flex;align-items:center;gap:7px;justify-content:flex-end}
  .dm-offer .lh-contact .row svg{color:var(--gold-600);flex-shrink:0}
  .dm-offer .lh-contact strong{color:var(--navy-900);font-weight:800}

  .dm-offer .meta-row{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;margin-top:8px}
  .dm-offer .ref-box{font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--ink-soft)}
  .dm-offer .ref-box .ref{border:1px solid var(--line);background:var(--cream);border-radius:8px;padding:6px 12px;display:inline-block}
  .dm-offer .ref-box .ref b{color:var(--gold-600)}
  .dm-offer .barcode{width:128px;height:15px;margin-top:4px;background:repeating-linear-gradient(90deg,var(--navy-900) 0 2px,transparent 2px 5px,var(--navy-900) 5px 6px,transparent 6px 9px,var(--navy-900) 9px 12px,transparent 12px 14px,var(--navy-900) 14px 15px,transparent 15px 19px,var(--navy-900) 19px 21px,transparent 21px 24px);opacity:.85}
  .dm-offer .meta-right{text-align:right}
  .dm-offer .meta-date{font-family:'JetBrains Mono',monospace;font-size:11px;color:var(--ink-soft)}
  .dm-offer .meta-date strong{color:var(--navy-900)}
  .dm-offer .stamp-original{display:inline-block;margin-top:5px;font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;letter-spacing:.2em;color:var(--emerald-dark);border:2px solid var(--emerald);border-radius:6px;padding:4px 10px;transform:rotate(-2.5deg);background:rgba(14,122,95,.05)}

  .dm-offer .doc-title{text-align:center;margin:8px 0 2px}
  .dm-offer .doc-title .over{font-family:'JetBrains Mono',monospace;font-size:9px;font-weight:700;letter-spacing:.34em;text-transform:uppercase;color:var(--gold-600)}
  .dm-offer .doc-title h1{font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:21px;letter-spacing:.2em;color:var(--navy-900);text-transform:uppercase;white-space:nowrap}
  .dm-offer .title-row{display:flex;align-items:center;gap:16px;margin-top:5px}
  .dm-offer .title-row .tline{flex:1;height:1px;background:linear-gradient(90deg,transparent,var(--gold-500),transparent)}
  .dm-offer .title-row .tdot{width:7px;height:7px;background:var(--gold-500);transform:rotate(45deg);flex-shrink:0}
  .dm-offer .doc-title .rule{width:86px;height:3px;background:linear-gradient(90deg,var(--gold-600),var(--gold-400));border-radius:99px;margin:7px auto 0}

  /* Candidate block with photo */
  .dm-offer .candidate{margin-top:10px;border:1px solid var(--line);border-left:5px solid var(--gold-500);border-radius:14px;background:#fff;display:flex;overflow:hidden;box-shadow:0 12px 28px -20px rgba(10,15,36,.35)}
  .dm-offer .candidate .info{flex:1;padding:4px 0;min-width:0}
  .dm-offer .candidate table{width:100%;border-collapse:collapse}
  .dm-offer .candidate td{padding:6px 12px;font-size:12px;vertical-align:top;line-height:1.45}
  .dm-offer .candidate td.k{width:132px;font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;letter-spacing:.13em;text-transform:uppercase;color:var(--muted);white-space:nowrap}
  .dm-offer .candidate tr+tr td{border-top:1px solid var(--line-soft)}
  .dm-offer .candidate .name{font-family:'Bricolage Grotesque',sans-serif;font-size:17px;font-weight:800;color:var(--navy-900)}
  .dm-offer .candidate .val strong{color:var(--navy-900)}
  .dm-offer .photo-box{width:96px;flex-shrink:0;border-left:1px solid var(--line-soft);background:#f7f9fc;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:5px;padding:8px}
  .dm-offer .photo-box .frame{width:54px;height:62px;border:1.5px dashed #aebbd2;border-radius:8px;background:#fff;display:grid;place-items:center}
  .dm-offer .photo-box .frame.has-photo{width:70px;height:84px;padding:2px;border:1px solid var(--line);overflow:hidden}
  .dm-offer .photo-box .frame.has-photo img{display:block;width:100%;height:100%;object-fit:cover;object-position:center top;border-radius:5px}
  .dm-offer .photo-box .photo-ic{color:#9fb0c9;display:flex}
  .dm-offer .photo-box .plabel{font-family:'JetBrains Mono',monospace;font-size:8px;font-weight:700;letter-spacing:.18em;color:var(--muted);text-transform:uppercase;text-align:center;line-height:1.6}

  .dm-offer .greeting{margin-top:10px;font-size:13px;font-weight:800;color:var(--navy-900)}
  .dm-offer p.body{font-size:11.8px;line-height:1.57;color:var(--ink-soft);margin-top:6px;text-align:justify}
  .dm-offer p.body strong{color:var(--navy-900)}
  .dm-offer p.body .hl{color:var(--gold-600);font-weight:800}

  /* Section titles */
  .dm-offer .sec-title{display:flex;align-items:center;gap:11px;margin:12px 0 7px}
  .dm-offer .sec-title .no{font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:12.5px;color:var(--navy-900);background:linear-gradient(180deg,var(--gold-400),var(--gold-500));border-radius:8px;padding:4px 9px;line-height:1.3;box-shadow:0 6px 14px -8px rgba(180,126,20,.8)}
  .dm-offer .sec-title h2{font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:var(--navy-900)}
  .dm-offer .sec-title::after{content:'';flex:1;height:1px;background:linear-gradient(90deg,var(--gold-500),var(--line-soft))}

  /* KPI strip */
  .dm-offer .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:8px}
  .dm-offer .kpi{background:linear-gradient(180deg,#ffffff,var(--gold-soft));border:1px solid var(--line);border-top:3px solid var(--gold-500);border-radius:12px;padding:5px 8px 4px;text-align:center}
  .dm-offer .kpi b{display:block;font-family:'Bricolage Grotesque',sans-serif;font-weight:800;font-size:16px;color:var(--navy-900);letter-spacing:-.01em;line-height:1.15}
  .dm-offer .kpi b small{font-size:11px;color:var(--gold-600);font-weight:800}
  .dm-offer .kpi span{display:block;font-family:'JetBrains Mono',monospace;font-size:8.5px;font-weight:700;letter-spacing:.13em;text-transform:uppercase;color:var(--muted);margin-top:4px;line-height:1.5}

  /* Tables */
  .dm-offer table.data{width:100%;border-collapse:collapse;font-size:11.5px;border:1px solid var(--line);border-radius:12px;overflow:hidden}
  .dm-offer table.data th{background:linear-gradient(180deg,var(--navy-800),var(--navy-900));color:#fff;font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;text-align:left;padding:7px 11px;border-bottom:2px solid var(--gold-500)}
  .dm-offer table.data th.r,.dm-offer table.data td.r{text-align:right}
  .dm-offer table.data td{padding:6px 11px;border-top:1px solid var(--line-soft);color:var(--ink-soft);vertical-align:top;line-height:1.5}
  .dm-offer table.data td strong{color:var(--navy-900)}
  .dm-offer table.data tr:nth-child(even) td{background:#f9fbfe}
  .dm-offer table.data tr.total td{background:linear-gradient(90deg,var(--navy-950),var(--navy-800) 60%,var(--navy-700));color:#fff;font-weight:800;border-top:2px solid var(--gold-500)}
  .dm-offer table.data tr.total td strong{color:#fff}
  .dm-offer table.data td.amt{font-family:'JetBrains Mono',monospace;font-weight:700;color:var(--navy-900);white-space:nowrap}
  .dm-offer table.data tr.total td.amt{color:var(--gold-400)}
  .dm-offer table.data td.rate{color:var(--gold-600);font-weight:800;white-space:nowrap}
  .dm-offer .note{font-size:10.5px;line-height:1.55;color:var(--muted);margin-top:6px}
  .dm-offer .note strong{color:var(--ink-soft)}

  /* Summary paired table */
  .dm-offer table.def td.k{width:118px;font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;letter-spacing:.11em;text-transform:uppercase;color:var(--muted);background:#f7f9fc;border-right:1px solid var(--line-soft);white-space:nowrap}
  .dm-offer table.def td.v{font-weight:600}
  .dm-offer table.def td.v2{border-left:1px solid var(--line-soft)}

  /* Targets with icons */
  .dm-offer .tgt{display:flex;align-items:center;gap:11px}
  .dm-offer .tgt .ic{width:28px;height:28px;border-radius:8px;background:var(--gold-soft);border:1px solid #ead9ae;display:grid;place-items:center;color:var(--gold-600);flex-shrink:0}
  .dm-offer .tgt .ic svg{width:15px;height:15px}

  /* Terms */
  .dm-offer ol.terms{list-style:none;counter-reset:term}
  .dm-offer ol.terms li{counter-increment:term;position:relative;font-size:11px;line-height:1.52;color:var(--ink-soft);padding-left:34px;margin-bottom:4px;text-align:justify}
  .dm-offer ol.terms li::before{content:counter(term,decimal-leading-zero);position:absolute;left:0;top:1px;font-family:'JetBrains Mono',monospace;font-size:9.5px;font-weight:700;color:var(--gold-600);background:var(--cream);border:1px solid #ead9ae;border-radius:6px;padding:2px 6px}
  .dm-offer ol.terms li strong{color:var(--navy-900)}

  /* Acceptance + signatures */
  .dm-offer .accept{margin-top:8px;border:1px dashed rgba(180,126,20,.55);background:linear-gradient(180deg,var(--cream),#fff);border-radius:14px;padding:10px 14px}
  .dm-offer .accept p{font-size:11.5px;line-height:1.55;color:var(--ink-soft);text-align:justify}
  .dm-offer .accept strong{color:var(--navy-900)}
  .dm-offer .sigs{display:grid;grid-template-columns:1fr 1fr;gap:44px;margin-top:14px}
  .dm-offer .sig{position:relative}
  .dm-offer .sig .line{border-bottom:1.5px solid var(--navy-900);height:46px;display:flex;align-items:flex-end;justify-content:center;padding-bottom:4px}
  .dm-offer .sig .line img{height:42px;width:auto}
  .dm-offer .sig .who{margin-top:8px;text-align:center}
  .dm-offer .sig .who .role{font-family:'JetBrains Mono',monospace;font-size:10px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--emerald-dark)}
  .dm-offer .sig .who .org{font-size:11px;color:var(--muted);margin-top:2px}
  .dm-offer .sig .blank{font-size:10px;color:var(--muted);text-align:center;margin-top:8px;font-family:'JetBrains Mono',monospace;letter-spacing:.13em;text-transform:uppercase}

  /* Real Secretary seal stamp (image) overlapping the signature */
  .dm-offer .seal{position:absolute;top:-34px;right:-8px;width:120px;height:120px;object-fit:contain;transform:rotate(-10deg);opacity:.92;mix-blend-mode:multiply;pointer-events:none}

  /* Navy footer band */
  .dm-offer .footer{margin-top:auto;background:linear-gradient(90deg,var(--navy-950),var(--navy-800));border-top:3px solid var(--gold-500);border-radius:12px;padding:9px 14px;display:flex;justify-content:space-between;align-items:center;gap:14px;font-family:'JetBrains Mono',monospace;font-size:9.5px;color:rgba(255,255,255,.72);letter-spacing:.05em}
  .dm-offer .footer strong{color:var(--gold-400)}
  .dm-offer .footer .mid{color:rgba(255,255,255,.85)}

  @page{size:A4;margin:0}
  @media print{
    html,body{background:#fff}
    body.bm-body{padding:0}
    .dm-offer .dm-toolbar{display:none !important}
    .dm-offer .page{box-shadow:none;margin:0;width:auto;min-height:0;height:auto;background:none;overflow:visible}
    /* 296mm not 297mm: exact-page height + Chrome rounding otherwise spills each sheet onto a 2nd page */
    .dm-offer .sheet{box-shadow:none;margin:0;width:210mm;height:296mm;min-height:0;overflow:hidden;page-break-after:always;break-after:page}
    .dm-offer .sheet:last-child{page-break-after:auto;break-after:auto}
    .dm-offer .candidate,.dm-offer .docs,.dm-offer .accept,.dm-offer .sigs,.dm-offer table.data,.dm-offer tr{break-inside:avoid;page-break-inside:avoid}
    .dm-offer .watermark{opacity:.05}
  }
  @media screen and (max-width:760px){
    /* Phones: keep the exact desktop A4 sheet at fixed 210mm width (no reflow) —
       pinch-zoom out / horizontal scroll to see the whole page, just like desktop. */
    body.bm-body{padding:14px 8px 40px;overflow-x:auto}
    .dm-offer .page{width:210mm;margin:0 auto}
    .dm-offer .sheet{width:210mm;min-height:296mm;padding:9mm 12mm 7mm;margin:0 auto 18px}
  }
</style>
</head>
<body class="bm-body">

<div class="dm-offer">

@if (!$hideControls)
<!-- Screen-only action toolbar (hidden in print) -->
<div class="dm-toolbar">
  <span class="tag">OFFICIAL · DM OFFER</span>
  <p><strong>{{ $dm['full_name'] }}</strong> &middot; {{ $dm['employee_id'] }} — A4 print-ready (2 pages). Print / Save PDF se exact 2-page PDF milega.</p>
  <div class="dm-actions">
    <a class="ro-btn ro-btn-ghost" href="{{ route('users.show', $user->id) }}">&larr; Back</a>
    <button type="button" class="ro-btn ro-btn-light" onclick="window.print()">Print / Save PDF</button>
    <button type="button" class="ro-btn" id="dm-download-btn" onclick="downloadDMOfferPDF()">Download PDF</button>
  </div>
</div>
@endif

<div class="page">
<section class="sheet">
  <img class="watermark" src="{{ asset('img/foundation_stamp.png') }}" alt="" aria-hidden="true">

  <!-- Letterhead -->
  <div class="letterhead">
    <div class="logo-ring"><img src="{{ asset('img/logo_small.png') }}" alt="Humanity Foundation Logo"></div>
    <div class="lh-main">
      <div class="lh-name">Humanity <em>Foundation</em></div>
      <div class="lh-sub">A Registered Non-Government Organization (Trust)</div>
      <div class="lh-meta">
        <strong>Govt. Reg. No.:</strong> IV-190100489 &nbsp;|&nbsp; <strong>NGO Darpan ID:</strong> WB/2024/0469545<br>
        A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata — 700028
      </div>
    </div>
    <div class="lh-contact">
      <div class="row"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg><strong>+91 97355 63157</strong></div>
      <div class="row"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>info@hforg.in</div>
      <div class="row"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>www.hforg.in</div>
    </div>
  </div>

  <div class="meta-row">
    <div class="ref-box">
      <span class="ref">Ref: <b>{{ $dm['ref_no'] }}</b></span>
      <div class="barcode" aria-hidden="true"></div>
    </div>
    <div class="meta-right">
      <div class="meta-date">Date: <strong>{{ $dm['issued_date'] }}</strong> &nbsp;|&nbsp; Place: <strong>{{ $dm['place'] }}</strong></div>
      <span class="stamp-original">Original · For Candidate</span>
    </div>
  </div>

  <div class="doc-title">
    <div class="over">Humanity Foundation · Engagement Letter</div>
    <div class="title-row">
      <span class="tline"></span><span class="tdot"></span>
      <h1>Offer of Engagement</h1>
      <span class="tdot"></span><span class="tline"></span>
    </div>
    <div class="rule"></div>
  </div>

  <!-- Candidate block with photo -->
  <div class="candidate">
    <div class="info">
      <table>
        <tr>
          <td class="k">Candidate</td>
          <td class="val"><span class="name">{{ $dm['full_name'] }}</span></td>
        </tr>
        <tr>
          <td class="k">Volunteer ID</td>
          <td class="val"><strong>{{ $dm['employee_id'] }}</strong> &nbsp;|&nbsp; Aadhaar: <strong>{{ $dm['aadhaar_display'] }}</strong></td>
        </tr>
        <tr>
          <td class="k">Duty Station</td>
          <td class="val">{{ $dm['station_full'] }}</td>
        </tr>
      </table>
    </div>
    <div class="photo-box">
      @if (!empty($dm['photo_url']))
        <div class="frame has-photo"><img src="{{ $dm['photo_url'] }}" alt="Photograph of {{ $dm['full_name'] }}"></div>
      @else
        <div class="frame"><span class="photo-ic"><svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg></span></div>
        <div class="plabel">Affix<br>Photograph</div>
      @endif
    </div>
  </div>

  <p class="greeting">Dear {{ $dm['full_name'] }},</p>
  <p class="body">
    We are pleased to offer you the position of <span class="hl">District Manager (DM)</span> with Humanity Foundation.
    In this role you will lead the Block Manager (BM) teams across the above district, expand HF health membership
    through your team, monitor surveys, doctor appointments and collections, and support health camps — working under
    the supervision of your Head of State (HS)@if ($dm['hs_name'] !== ''), <strong>{{ $dm['hs_name'] }}</strong>@endif.
    This honorarium-based engagement will be <strong>effective from {{ $dm['effective_date'] }}</strong>, subject to verification
    of the documents furnished by you.
  </p>

  <!-- 1. Appointment summary -->
  <div class="sec-title"><span class="no">01</span><h2>Appointment Summary</h2></div>
  <table class="data def">
    <tr>
      <td class="k">Designation</td><td class="v"><strong>District Manager (DM)</strong></td>
      <td class="k v2">Department</td><td class="v">Field Operations — Health Membership</td>
    </tr>
    <tr>
      <td class="k">Duty Station</td><td class="v">{{ $dm['station_short'] }}</td>
      <td class="k v2">Reporting To</td><td class="v">{{ $dm['reporting_to'] }}</td>
    </tr>
    <tr>
      <td class="k">Engagement Type</td><td class="v">Honorarium-based (not regular employment)</td>
      <td class="k v2">Effective Date</td><td class="v"><strong>{{ $dm['effective_date'] }}</strong></td>
    </tr>
    <tr>
      <td class="k">Working Days</td><td class="v">26 per month (duty roster)</td>
      <td class="k v2">Basis</td><td class="v"><strong>Performance-linked (POP)</strong></td>
    </tr>
  </table>

  <!-- 2. Compensation -->
  <div class="sec-title"><span class="no">02</span><h2>Compensation &amp; Performance Honorarium</h2></div>
  <div class="kpis">
    <div class="kpi"><b>₹5 <small>/ card</small></b><span>Team Card Rate</span></div>
    <div class="kpi"><b>10 <small>BMs</small></b><span>Team Size (500 ROs)</span></div>
    <div class="kpi"><b>0.4%</b><span>Team Billing Commission</span></div>
    <div class="kpi"><b>₹8,25,000</b><span>Indicative / Month</span></div>
  </div>
  <table class="data">
    <tr>
      <th style="width:30%">Component</th>
      <th style="width:26%">Basis</th>
      <th>Rate</th>
      <th>Monthly Target</th>
      <th class="r">Indicative Amount</th>
    </tr>
    <tr>
      <td><strong>Team Health Card Honorarium</strong></td>
      <td>Per verified district team card enrolment</td>
      <td class="rate">₹5 / card</td>
      <td>65,000 cards <span style="color:var(--muted)">(2,500/day × 26 days; 500 ROs × 130)</span></td>
      <td class="r amt">₹3,25,000</td>
    </tr>
    <tr>
      <td><strong>Team Medical Billing Commission</strong></td>
      <td>% of verified district team collections (Medicine + Pathology + Hospital)</td>
      <td class="rate">0.4%</td>
      <td>₹12,50,00,000 team billing <span style="color:var(--muted)">(500 ROs × ₹2,50,000)</span></td>
      <td class="r amt">₹5,00,000</td>
    </tr>
    <tr class="total">
      <td colspan="4"><strong>Total indicative honorarium at 100% prescribed team targets</strong></td>
      <td class="r amt">₹8,25,000 / month</td>
    </tr>
  </table>
  <p class="note">
    <strong>Note:</strong> There is no fixed monthly honorarium or travel allowance under this engagement.
    The entire honorarium is performance-linked and indicative earnings are shown at 100% of prescribed monthly
    targets. It is payable solely on verified district team card enrolments and verified district team billing collections recorded in
    Foundation systems, and will be proportionately lower at lower achievement levels
    (e.g., at 50% of team card &amp; billing targets, approx. ₹4,12,500).
    Honorarium is disbursed by the <strong>10th of the following month</strong>.
  </p>

  <div class="cont-note">Continued on page 2 <strong>→</strong></div>
</section>

<section class="sheet">
  <img class="watermark" src="{{ asset('img/foundation_stamp.png') }}" alt="" aria-hidden="true">
  <div class="cont-head">
    <span>Humanity Foundation · Offer of Engagement — DM</span>
    <span>Ref: <strong>{{ $dm['ref_no'] }}</strong> · Page 2 of 2</span>
  </div>

  <!-- 3. Targets -->
  <div class="sec-title"><span class="no">03</span><h2>Key Targets &amp; Responsibilities</h2></div>
  <table class="data">
    <tr>
      <th style="width:46%">Key Responsibility</th>
      <th>Daily Target</th>
      <th>Monthly Target</th>
    </tr>
    <tr>
      <td><div class="tgt"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/></svg></span><span><strong>Team Health Membership Cards</strong> — monitor BM/RO enrolments &amp; renewals</span></div></td>
      <td>2,500 cards (team)</td><td><strong>65,000 cards</strong></td>
    </tr>
    <tr>
      <td><div class="tgt"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-4"/></svg></span><span><strong>Doctor Appointments (Team)</strong> — generation &amp; follow-up tracking</span></div></td>
      <td>~4,000 appointments</td><td><strong>1,00,000 appointments</strong></td>
    </tr>
    <tr>
      <td><div class="tgt"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><circle cx="11.5" cy="14.5" r="2.5"/><path d="m13.5 16.5 2 2"/></svg></span><span><strong>BM Supervision &amp; Monitoring</strong> — BM attendance, reporting &amp; field activity review</span></div></td>
      <td>Daily review</td><td><strong>10 BMs</strong> active &amp; reporting</td>
    </tr>
    <tr>
      <td><div class="tgt"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="12" x="2" y="6" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></span><span><strong>Collections Verification</strong> — district team fees &amp; bills deposited daily, reconciliation</span></div></td>
      <td colspan="2">Daily verification before day-end</td>
    </tr>
    <tr>
      <td><div class="tgt"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><path d="M4 22v-7"/></svg></span><span><strong>Camp &amp; Field Coordination</strong> — health camps, beneficiary mobilization with Head Office</span></div></td>
      <td colspan="2">As scheduled by Head Office</td>
    </tr>
  </table>

  <!-- 4. Terms -->
  <div class="sec-title"><span class="no">04</span><h2>Terms &amp; Conditions of Engagement</h2></div>
  <ol class="terms">
    <li><strong>Nature of engagement:</strong> This is an honorarium-based engagement with a registered Trust. It does not create regular employment, and no claim to permanent absorption shall arise from this engagement.</li>
    <li><strong>Verification:</strong> This offer is contingent upon verification of documents furnished by you. Any false information may lead to immediate termination.</li>
    <li><strong>Payment:</strong> The performance honorarium is disbursed by the <strong>10th of the following month</strong> against verified district team performance recorded in Foundation systems.</li>
    <li><strong>Performance-linked structure:</strong> The Foundation reserves the right to revise performance honorarium rates or switch to a Payment-on-Performance (POP) structure prospectively by written notice.</li>
    <li><strong>Daily reporting:</strong> Daily district team reporting to the HS is mandatory. A delay of 3 days attracts a deduction of ₹300; 5 days will invite a Show Cause notice; 10 days may lead to termination.</li>
    <li><strong>Collections:</strong> DM shall ensure all district team fees and bills collected in the field are deposited and verified daily. Any discrepancy must be escalated to the HS the same day; retention of collected amounts is strictly prohibited and may invite disciplinary action and recovery.</li>
    <li><strong>Minimum service for dues:</strong> A minimum of 40 days of service is required to claim any honorarium or dues upon separation.</li>
    <li><strong>Notice &amp; termination:</strong> Either side may end this engagement with one month&rsquo;s notice. The Foundation may terminate immediately for misconduct, non-performance, or integrity issues.</li>
    <li><strong>Conduct:</strong> Official ID card must be carried during duty hours. DM is responsible for district team discipline and conduct. Offering of unauthorised external products or services is strictly prohibited.</li>
    <li><strong>Confidentiality:</strong> Beneficiary and member information obtained during duty must be kept strictly confidential and used only for Foundation work.</li>
    <li><strong>Attendance:</strong> Regular attendance on rostered working days is mandatory for you and your district team. No honorarium is payable for unapproved absence.</li>
    <li><strong>Flexibility &amp; team accountability:</strong> Duty station, district and team composition may be reallocated as per organizational requirement. DM is accountable for BM reporting, attendance and collections verification in the assigned district.</li>
  </ol>

  <div class="docs">
    <span class="docs-t">Documents to Submit</span>
    <span class="chip">Aadhaar Card</span>
    <span class="chip">PAN <em>(optional)</em></span>
    <span class="chip">Passport Photo</span>
    <span class="chip">Bank Details</span>
    <span class="chip">Education Certificate</span>
  </div>

  <!-- Acceptance -->
  <div class="accept">
    <p>
      <strong>Acceptance:</strong> I have read and understood the terms above. I accept this offer of engagement
      as District Manager with Humanity Foundation and agree to abide by the Foundation&rsquo;s rules,
      reporting structure and code of conduct.
    </p>
  </div>

  <div class="sigs">
    <div class="sig">
      <div class="line"></div>
      <div class="blank">Signature of Candidate</div>
      <div class="who">
        <div class="role">{{ $dm['full_name'] }}</div>
        <div class="org">Date: ______________ &nbsp;|&nbsp; Place: ______________</div>
      </div>
    </div>
    <div class="sig">
      <img class="seal" src="{{ asset('img/secretary_stamp.png') }}" alt="Secretary Seal — Humanity Foundation" aria-hidden="true">
      <div class="line"><img src="{{ asset('img/signature_small.png') }}" alt="Signature of Sk Alamgir, Secretary"></div>
      <div class="who">
        <div class="role">Sk Alamgir</div>
        <div class="org">Secretary, Humanity Foundation &nbsp;(with seal)</div>
      </div>
    </div>
  </div>

  <div class="footer">
    <span><strong>HF</strong> · Offer of Engagement · DM</span>
    <span class="mid">info@hforg.in &nbsp;|&nbsp; www.hforg.in &nbsp;|&nbsp; +91 97355 63157</span>
    <span>Page 2 of 2</span>
  </div>
</section>
</div>

</div>{{-- /.dm-offer --}}

@if (!$hideControls)
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
    async function downloadDMOfferPDF() {
        const btn = document.getElementById('dm-download-btn');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.textContent = 'Generating PDF…'; }
        try {
            if (document.fonts && document.fonts.ready) { await document.fonts.ready; }
            const images = Array.from(document.images).filter(img => !img.complete);
            await Promise.all(images.map(img => new Promise(resolve => { img.onload = img.onerror = resolve; })));

            const sheets = Array.from(document.querySelectorAll('.dm-offer .sheet'));
            const jsPdfCtor = window.jspdf && window.jspdf.jsPDF;
            if (!sheets.length || !jsPdfCtor || !window.html2canvas) {
                throw new Error('PDF engine not loaded');
            }

            const pdf = new jsPdfCtor({ orientation: 'portrait', unit: 'mm', format: 'a4', compress: true });
            for (let i = 0; i < sheets.length; i++) {
                const canvas = await html2canvas(sheets[i], {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    logging: false,
                    windowWidth: 900,
                    windowHeight: 1200,
                    scrollX: 0,
                    scrollY: 0
                });
                const imgData = canvas.toDataURL('image/jpeg', 0.95);
                if (i > 0) { pdf.addPage('a4', 'portrait'); }
                pdf.addImage(imgData, 'JPEG', 0, 0, 210, 296, undefined, 'FAST');
            }
            pdf.save(@json($dmPdfName));
        } catch (e) {
            console.error(e);
            alert('PDF generate nahi ho paya. "Print / Save PDF" button use karke PDF save karein.');
        } finally {
            if (btn) { btn.disabled = false; btn.innerHTML = original; }
        }
    }
</script>
@endif

</body>
</html>
