<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Verification | Humanity Foundation</title>
<style>
  *{margin:0;padding:0;box-sizing:border-box}
  body{font-family:system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;color:#0f172a;overflow-x:hidden;
       background:radial-gradient(circle at top right,#1e293b,#0f172a);min-height:100vh;padding:22px 14px 40px}
  .row>div{min-width:0}
  .val{overflow-wrap:anywhere}
  .brand{text-align:center;color:#fff;margin-bottom:18px}
  .brand img{height:52px;width:52px;border-radius:50%;background:#fff;padding:4px;object-fit:contain}
  .brand h1{font-size:17px;letter-spacing:3px;margin-top:8px}
  .brand p{color:#c5a059;font-size:10px;letter-spacing:3px;text-transform:uppercase;margin-top:4px}
  .card{background:#fff;border-radius:20px;max-width:480px;margin:0 auto;overflow:hidden;box-shadow:0 20px 40px rgba(0,0,0,.35)}
  .badge-wrap{background:#f8fafc;border-bottom:1px solid #eef2f7;text-align:center;padding:14px}
  .badge{display:inline-block;padding:8px 18px;border-radius:999px;font-size:12px;font-weight:800;letter-spacing:1px;color:#fff}
  .badge-ok{background:#059669}
  .badge-warn{background:#d97706}
  .badge-bad{background:#dc2626}
  .profile{text-align:center;padding:22px 20px 6px}
  .photo{width:104px;height:104px;border-radius:50%;object-fit:cover;border:3px solid #c5a059;margin:0 auto;display:block}
  .initials{width:104px;height:104px;border-radius:50%;background:#0f172a;color:#f0be58;margin:0 auto;
           display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;border:3px solid #c5a059}
  .name{font-size:24px;font-weight:800;margin-top:12px}
  .pill{display:inline-block;background:#0f172a;color:#f0be58;border-radius:10px;padding:6px 16px;
       font-family:ui-monospace,Consolas,monospace;font-size:14px;font-weight:700;margin-top:8px}
  .details{padding:10px 22px 22px}
  .row{display:flex;gap:14px;padding:12px 0;border-bottom:1px solid #f1f5f9}
  .row:last-child{border-bottom:none}
  .icon{width:38px;height:38px;flex:none;border-radius:11px;background:rgba(197,160,89,.14);color:#b47e14;
        display:flex;align-items:center;justify-content:center;font-size:16px;font-weight:800}
  .label{font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#64748b}
  .val{font-size:15px;font-weight:700;color:#0f172a;margin-top:2px;word-break:break-word}
  .val-red{color:#dc2626}
  .addr-box{background:#f8fafc;border:1px dashed #cbd5e1;border-radius:14px;padding:14px;margin-top:14px}
  .addr-box .val{font-weight:600;font-size:14px;line-height:1.55;color:#334155}
  .invalid-box{text-align:center;padding:36px 24px 40px}
  .invalid-box .big{font-size:52px;color:#fca5a5}
  .invalid-box h2{font-size:20px;margin:12px 0 8px}
  .invalid-box p{color:#64748b;font-size:14px;line-height:1.6;max-width:320px;margin:0 auto}
  .foot{text-align:center;color:rgba(255,255,255,.55);font-size:11px;margin-top:16px;line-height:1.7}
</style>
</head>
<body>

<div class="brand">
  <img src="{{ asset('img/hf_gold_logo.png') }}" alt="Humanity Foundation">
  <h1>HUMANITY FOUNDATION</h1>
  <p>Staff Verification Portal</p>
</div>

<div class="card">
@if($isValid && isset($user) && $user)
  @php $profile = $user->profile; @endphp
  <div class="badge-wrap">
    @if($user->status === 'active')
      <span class="badge badge-ok">&#10003; VERIFIED TEAM MEMBER</span>
    @else
      <span class="badge badge-warn">RECORD FOUND &mdash; NOT ACTIVE ({{ strtoupper($user->status ?? 'N/A') }})</span>
    @endif
  </div>

  <div class="profile">
    @if($profile && $profile->profile_picture && ($picUrl = $profile->getProfilePictureUrl()))
      <img class="photo" src="{{ $picUrl }}" alt="Photo">
    @elseif($profile && $profile->full_name)
      @php $parts = preg_split('/\s+/', trim($profile->full_name)); $initials = strtoupper(substr($parts[0],0,1).(isset($parts[1]) ? substr($parts[count($parts)-1],0,1) : '')); @endphp
      <div class="initials">{{ $initials }}</div>
    @endif
    <div class="name">{{ strtoupper($profile->full_name ?? 'N/A') }}</div>
    <div class="pill">ID: {{ $user->employee_id }}</div>
  </div>

  <div class="details">
    <div class="row">
      <div class="icon">ID</div>
      <div><div class="label">Designation</div><div class="val">{{ $user->getDesignationLabel() }}</div></div>
    </div>
    <div class="row">
      <div class="icon">&#9745;</div>
      <div><div class="label">Status</div><div class="val">{{ ucfirst($user->status ?? 'N/A') }}</div></div>
    </div>
    <div class="row">
      <div class="icon">&#9742;</div>
      <div><div class="label">Mobile</div><div class="val">{{ $profile && $profile->phone_number ? '+91 '.$profile->phone_number : 'N/A' }}</div></div>
    </div>
    <div class="row">
      <div class="icon">&#10009;</div>
      <div><div class="label">Blood Group</div><div class="val val-red">{{ ($profile && $profile->blood_group) ? $profile->blood_group : 'N/A' }}</div></div>
    </div>
    <div class="row">
      <div class="icon">DT</div>
      <div><div class="label">District</div><div class="val">{{ $profile->district ?? 'N/A' }}</div></div>
    </div>
    <div class="row">
      <div class="icon">BL</div>
      <div><div class="label">Block</div><div class="val">{{ $profile->block ?? 'N/A' }}</div></div>
    </div>
    <div class="row">
      <div class="icon">GP</div>
      <div><div class="label">Gram Panchayat</div><div class="val">{{ $profile->gram_panchayat ?? 'N/A' }}</div></div>
    </div>
    <div class="row">
      <div class="icon">YR</div>
      <div><div class="label">On Record Since</div><div class="val">{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}</div></div>
    </div>

    <div class="addr-box">
      <div class="label" style="margin-bottom:6px;">Registered Address</div>
      <div class="val">
        {{ $profile->address ?? 'N/A' }}<br>
        {{ $profile->gram_panchayat ?? '' }}, {{ $profile->block ?? '' }}<br>
        {{ $profile->district ?? '' }}, {{ $profile->state ?? '' }} - {{ $profile->pin_code ?? '' }}
      </div>
    </div>
  </div>

@else
  <div class="badge-wrap">
    <span class="badge badge-bad">VERIFICATION FAILED</span>
  </div>
  <div class="invalid-box">
    <div class="big">&#8857;</div>
    <h2>Invalid ID Card</h2>
    <p>This QR code is invalid or stands revoked. Please contact the Humanity Foundation office to verify the holder in person.</p>
  </div>
@endif
</div>

<div class="foot">
  &copy; {{ date('Y') }} Humanity Foundation, West Bengal<br>
  www.hforg.in
</div>

</body>
</html>
