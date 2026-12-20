@if ($user->isRO())
    @include('users.ro_joining_letter_pdf', ['user' => $user, 'is_pdf' => true])
@elseif ($user->isBM())
    @include('users.bm_joining_letter_pdf', ['user' => $user, 'is_pdf' => true])
@elseif ($user->isDM())
    @include('users.dm_joining_letter_pdf', ['user' => $user, 'is_pdf' => true])
@else
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Offer Letter - {{ $user->profile?->full_name ?? 'N/A' }}</title>
    <style>
        @page { size: A4; margin: 0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1e293b; }
        .page { padding: 10mm 12mm 8mm 12mm; }
        .highlight { background-color: #e6f4ea; color: #004d21; font-weight: bold; padding: 1px 4px; }
        p { font-size: 12px; line-height: 1.55; margin-bottom: 10px; }
    </style>
</head>
<body>
@php
    $logoPath = file_exists(public_path('img/logo_small.png')) ? public_path('img/logo_small.png') : public_path('img/logo 1.png');
    $sigPath = file_exists(public_path('img/signature_small.png'))
        ? public_path('img/signature_small.png')
        : public_path('img/signature.png');
@endphp
<div class="page">

    <!-- Header -->
    <table width="100%" cellpadding="0" cellspacing="0" style="border-bottom:2px solid #008037; padding-bottom:10px; margin-bottom:16px;">
        <tr>
            <td style="width:96px; vertical-align:top;">
                <img src="{{ $logoPath }}" style="width:88px; height:auto;">
            </td>
            <td style="vertical-align:top; text-align:right;">
                <div style="font-size:23px; font-weight:bold; color:#008037; letter-spacing:-0.5px;">Humanity Foundation</div>
                <div style="font-size:11.5px; font-weight:bold; color:#1e293b; margin-top:4px;">Registered Non-Government Organization (NGO)</div>
                <div style="font-size:10px; color:#64748b; margin-top:3px;">Reg No: IV-190100489 (Sec-60 &amp; Rule 69)</div>
                <div style="font-size:10px; color:#64748b;">A2, 1st Floor, Shima Apartment, 1 K.N. Sen Road, Nagerbazar, Dumdum, Kolkata - 700028</div>
            </td>
        </tr>
    </table>

    <!-- Recipient bar -->
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; margin-bottom:18px;">
        <tr>
            <td style="padding:12px 16px; vertical-align:middle;">
                <div style="font-size:16px; font-weight:bold; color:#1e293b;">{{ $user->profile?->full_name ?? 'N/A' }}</div>
                <div style="font-size:11px; color:#475569; margin-top:4px;">
                    {{ in_array($user->designation, ['office_in_charge', 'staff', 'camp_organizer']) ? 'Emp ID' : 'Vol ID' }}:
                    <strong>{{ $user->employee_id }}</strong>
                    <span style="color:#cbd5e1;">|</span>
                    Aadhar: <strong>{{ $user->profile?->aadhaar_number ?? 'N/A' }}</strong>
                </div>
            </td>
            <td style="padding:12px 16px; vertical-align:middle; text-align:right; width:170px;">
                <span style="border:2px solid #008037; color:#008037; font-size:12px; font-weight:bold; letter-spacing:1.5px; padding:7px 16px; border-radius:4px;">OFFER LETTER</span>
            </td>
        </tr>
    </table>

    <!-- Body -->
    @if ($user->isDM())
        <p>We are pleased to offer you the position of <span class="highlight">District Manager (DM)</span> under
            <strong>{{ $user->profile?->district ?? 'N/A' }}</strong> District. This appointment is effective
            immediately upon the commencement of your team's performance.
            We are confident that your leadership will drive our mission forward, and we assure you of our full
            support for your professional growth.</p>
        <p><strong>Compensation &amp; Responsibilities:</strong><br>
            You will receive a Monthly Honorarium of <span class="highlight">₹90,000</span> + <span class="highlight">₹5,000</span> (Travel Allowance), plus potential spot incentives.
            Your primary duty is to lead Relationship Officers (RO) to expand HF membership, conduct surveys, and
            deliver essential services (Health, Banking, Govt Projects).
            <strong>Task:</strong> Maintain a minimum of 625 active ROs in your team.</p>
    @elseif($user->isBM())
        <p>We are pleased to offer you the position of <span class="highlight">Block Manager (BM)</span> for
            <strong>{{ $user->profile?->block ?? 'N/A' }}</strong> Block,
            <strong>{{ $user->profile?->district ?? 'N/A' }}</strong> District.
            This appointment is effective immediately upon the commencement of your team's performance. We look
            forward to your contributions.</p>
        <p><strong>Compensation &amp; Responsibilities:</strong><br>
            You will receive a Monthly Honorarium of <span class="highlight">₹37,500</span>, plus potential spot incentives.
            Your primary duty is to lead Relationship Officers (RO) in expanding membership and delivering services.
            <strong>Task:</strong> Maintain a minimum of 125 active ROs in your team.</p>
    @elseif($user->isRO())
        <p>We are pleased to offer you the position of <span class="highlight">Relationship Officer (RO)</span> at
            <strong>{{ $user->profile?->gram_panchayat ?? 'N/A' }}</strong> Gram Panchayat,
            <strong>{{ $user->profile?->block ?? 'N/A' }}</strong> Block.
            This appointment is effective from your start date.</p>
        <p><strong>Compensation &amp; Responsibilities:</strong><br>
            Humanity Foundation is a Govt. Registered Trust. You will receive a Monthly Honorarium of <span class="highlight">₹6,000</span> + <span class="highlight">₹1,500</span> (Travel Allowance).
            Conduct 25 surveys and generate 8 doctor appointments a day. <strong>Monthly Tasks:</strong> 200 appointments + 130 membership cards. Daily reporting to your senior is mandatory.</p>
    @elseif($user->isSuperAdmin())
        <p>We are pleased to offer you the position of <span class="highlight">{{ $user->post ?? 'Super Admin' }}</span>.
            This appointment is effective immediately. We are confident that your leadership and vision will
            significantly contribute to the Humanity Foundation's mission and growth.</p>
        <p><strong>Role &amp; Responsibilities:</strong><br>
            As {{ $user->post ?? 'a Super Admin' }}, your role involves strategic leadership, organizational oversight, and providing critical guidance to the broader management team. You are responsible for ensuring the foundation's core objectives are met with the highest standards of integrity and operational excellence.</p>
    @elseif($user->designation === 'staff')
        <p>We are pleased to offer you the position of <span class="highlight">Pharmacist</span>.
            This appointment is effective immediately. Your professional expertise is vital to our healthcare mission.</p>
        <p><strong>Role &amp; Responsibilities:</strong><br>
            Your role involves the precise management of the medicine registry, overseeing pharmaceutical stock levels, ensuring accurate dispensing to beneficiaries, and maintaining meticulous inventory records to support our health welfare programs.</p>
    @elseif($user->designation === 'camp_organizer')
        <p>We are pleased to offer you the position of <span class="highlight">Camp Organizer</span>.
            This appointment is effective after you successfully able to organize your first camp, technically
            which is your operational testing camp. You will lead the administrative operations of your assigned
            unit. Your salary is fixed to <span class="highlight">₹8,000</span> if you fulfill the roles and
            responsibilities mentioned on your offer letter. And if you can't able to maintain, it will harm your salary.</p>
        <p><strong>Roles and Responsibilities:</strong><br>
            a. You have to take care about the camps, maintained or organized by you should be at least 80-100 patients per camp should be attend on the camp date.<br>
            b. The camp organizer has to maintain a daily (camp wise/purpose) medicine sell of atleast 7000-9000 rs.<br>
            c. You have to take care of medicine stock (through pharmacists or by yourself) of every camps which are your undertaken.<br>
            d. You are responsible for end-to-end camp logistics, including coordinating doctor transportation, setting up pathology services, managing all floor arrangements, etc. to ensure smooth camp operations.</p>
    @elseif($user->isOfficeInCharge())
        <p>We are pleased to offer you the position of <span class="highlight">Office In-Charge</span>.
            This appointment is effective immediately. You will lead the administrative operations of your assigned unit.</p>
        <p><strong>Role &amp; Responsibilities:</strong><br>
            You are responsible for branch administration, supervising office staff, managing day-to-day facility operations, and serving as the primary liaison between field personnel and central management.</p>
    @else
        <p>We are pleased to offer you the position of <span class="highlight">{{ $user->getDesignationLabel() }}</span>.
            This appointment is effective immediately. We look forward to your contributions to the Humanity Foundation.</p>
        <p><strong>Role &amp; Responsibilities:</strong><br>
            Your position involves performing duties assigned by the management team to ensure the smooth operation of our social welfare projects and maintaining the foundation's commitment to community service.</p>
    @endif

    <p style="font-size:10.5px; color:#64748b; margin-top:4px;">* This offer is contingent upon the verification of documents furnished by you.</p>

    <!-- Terms -->
    @php
        $terms = [];
        if ($user->designation === 'camp_organizer') {
            $terms = [
                'Organization isn’t liable to pay you the above Honorarium, if you found guilty of non-compliance or breach of trust.',
                'The notice period is one month. The Trust may terminate immediately for serious misconduct or integrity issues.',
                'The notice period is one month from the effective date of acceptance of resignation.',
                'No honorarium for periods of unapproved absence or non-performance of duties.',
                'Strict adherence to high confidentiality and professional ethics is mandatory.',
                'Flexible shift/process reallocation is mandatory as per Trust requirement.',
                'Minimum 40 days service required to claim any salary or dues upon separation.',
                'To claim any salary or dues an employee has to be there in the Trust floor minimum 40 days.',
                'Formal dress and ID card are mandatory during duty hours.',
                'Unauthorized offering of external products/services is strictly prohibited.',
                'Daily reporting and attendance marking are mandatory.',
                'Maintain professional behavior with all members and stakeholders.',
                'Honorarium is disbursed by the 10th of the following month.'
            ];
        } elseif ($user->isDM() || $user->isBM()) {
            $terms = [
                'Organization isn’t liable to pay you the above Honorarium, if you found guilty or non compliance.',
                'You should have minimum ' . ($user->isDM() ? '625' : '125') . ' active ROs in your team.',
                'The notice period is one month. The Trust may terminate immediately for non-performance or integrity issues.',
                'No payout for days with stopped work or non-performance.',
                'Management reserves the right to switch to POP (Payment On Performance) mode anytime.',
                'Flexible shift/process reallocation is mandatory as per Trust requirement.',
                'Minimum 40 days service required to claim any salary or dues.',
                'ID card must be carried during duty hours.',
                'Unauthorized offering of products/services is strictly prohibited.',
                'Do not instruct ROs for personal work.',
                'Daily reporting mandatory. 2-day delay = ₹500 deduction. 5-day = Show Cause. 10-day = Termination.',
                'Authority to warn/act against non-performing ROs is granted.',
                'Ensure daily deposit of all collected bills/fees.',
                'Retention of collected fees is strictly prohibited.',
                'Maintain professional behavior with all stakeholders.',
                'Honorarium is disbursed by the 10th of the following month.'
            ];
        } elseif ($user->isSuperAdmin() || $user->isOfficeInCharge() || $user->designation === 'staff') {
            $terms = [
                'Organization isn’t liable to pay you the above Honorarium, if you found guilty of non-compliance or breach of trust.',
                'The notice period is one month. The Trust may terminate immediately for serious misconduct or integrity issues.',
                'No honorarium for periods of unapproved absence or non-performance of duties.',
                'Strict adherence to high confidentiality and professional ethics is mandatory.',
                'Flexible shift/process reallocation is mandatory as per Trust requirement.',
                'Minimum 40 days service required to claim any salary or dues upon separation.',
                'Formal dress and ID card are mandatory during duty hours.',
                'Unauthorized offering of external products/services is strictly prohibited.',
                'Daily reporting and attendance marking are mandatory.',
                'Maintain professional behavior with all members and stakeholders.',
                'Honorarium is disbursed by the 10th of the following month.'
            ];
        } else {
            $terms = [
                'Organization isn’t liable to pay you the above Honorarium, if you found guilty or non compliance.',
                'The notice period is one month. The Trust may terminate immediately for non-performance.',
                'Management reserves the right to switch to POP (Payment On Performance) mode anytime.',
                'Flexible shift/process reallocation is mandatory as per Trust requirement.',
                'Incomplete tasks will proportionally affect Honorarium volume.',
                'Minimum 40 days service required to claim any salary or dues.',
                'Formal dress and ID card are mandatory during duty.',
                'Unauthorized offering of products/services is strictly prohibited.',
                'Daily reporting mandatory. 3-day delay = ₹300 deduction. 5-day = Show Cause. 10-day = Termination.',
                'Daily submission of collected fees/bills is mandatory.',
                'Retention of collected fees is strictly prohibited.',
                'Maintain professional behavior with HF Members.',
                'Honorarium is disbursed by the 10th of the following month.'
            ];
        }
    @endphp

    <div style="border:1px solid #cbd5e1; border-radius:6px; padding:14px 16px; margin-top:16px;">
        <div style="font-size:12.5px; font-weight:bold; color:#1e293b; margin-bottom:10px;">TERMS &amp; CONDITIONS OF ENGAGEMENT</div>
        <table width="100%" cellpadding="0" cellspacing="0">
            @foreach ($terms as $index => $term)
                <tr>
                    <td style="width:28px; vertical-align:top; font-size:11px; font-weight:bold; padding:2.5px 0;">{{ $index + 1 }}.</td>
                    <td style="vertical-align:top; font-size:11px; line-height:1.5; padding:2.5px 0;">{{ $term }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    <!-- Footer -->
    <table width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #e2e8f0; margin-top:14px; padding-top:10px;">
        <tr>
            <td style="vertical-align:top; font-size:10.5px; color:#475569; line-height:1.7;">
                <strong style="color:#1e293b;">Contact Us:</strong><br>
                Phone: +91 97355 63157<br>
                Email: info@hforg.in<br>
                Web: www.hforg.in
            </td>
            <td style="vertical-align:top; text-align:center; width:180px;">
                <img src="{{ $sigPath }}" style="height:36px;"><br>
                <div style="width:140px; height:1px; background-color:#1e293b; margin:4px auto;"></div>
                <div style="font-size:11px; font-weight:bold; color:#008037; text-transform:uppercase;">Secretary</div>
                <div style="font-size:9px; color:#64748b;">Humanity Foundation</div>
            </td>
        </tr>
    </table>

</div>
</body>
</html>
@endif
