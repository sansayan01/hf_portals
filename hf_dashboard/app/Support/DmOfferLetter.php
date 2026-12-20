<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Builds the dynamic data set for the District Manager (DM) offer letter.
 *
 * Single source of truth shared by the web view (dm_joining_letter.blade.php)
 * and the Dompdf view (dm_joining_letter_pdf.blade.php), so both always print
 * the same candidate details, duty station, supervisor, dates and reference.
 */
class DmOfferLetter
{
    public static function make(User $user): array
    {
        $profile = $user->profile;

        $fullName = self::displayName($profile?->full_name);
        if ($fullName === '') {
            $fullName = 'Candidate';
        }

        $employeeId = trim((string) ($user->employee_id ?? ''));
        if ($employeeId === '') {
            $employeeId = 'HFDM' . str_pad((string) $user->id, 6, '0', STR_PAD_LEFT);
        }

        // Aadhaar: format 12-digit numbers as XXXX XXXX XXXX for readability.
        $aadhaarRaw = preg_replace('/\s+/', '', (string) ($profile?->aadhaar_number ?? ''));
        if ($aadhaarRaw !== '') {
            $aadhaarDisplay = strlen($aadhaarRaw) === 12
                ? trim(chunk_split($aadhaarRaw, 4, ' '))
                : $aadhaarRaw;
        } else {
            $aadhaarDisplay = 'N/A';
        }

        // Duty station from the member profile.
        $gp = trim((string) ($profile?->gram_panchayat ?? ''));
        $block = trim((string) ($profile?->block ?? ''));
        $district = trim((string) ($profile?->district ?? ''));
        $state = trim((string) ($profile?->state ?? ''));
        $pin = trim((string) ($profile?->pin_code ?? ''));

        // DM duty station is district-level.
        $stationParts = [];
        if ($district !== '') {
            $stationParts[] = $district . ' District';
        }
        $station = $stationParts ? implode(', ', $stationParts) : 'Duty Station — As assigned';

        $stationFull = $station;
        if ($state !== '') {
            $stationFull .= ', ' . $state;
        }
        if ($pin !== '') {
            $stationFull .= ' — ' . $pin;
        }

        $shortParts = [];
        if ($district !== '') {
            $shortParts[] = $district;
        }
        $stationShort = $shortParts ? implode(', ', $shortParts) : $station;

        // Reporting / upline: DM reports to the Head of State (HS).
        $hsUser = null;
        $candidates = [];
        if ($user->parent) {
            $candidates[] = $user->parent;
        }
        if ($user->upline) {
            $candidates[] = $user->upline;
        }
        foreach ($candidates as $candidate) {
            if ($candidate->designation === 'hs') {
                $hsUser = $candidate;
                break;
            }
        }
        if (!$hsUser && $candidates) {
            $hsUser = $candidates[0];
        }

        $hsName = self::displayName($hsUser?->profile?->full_name);
        $reportingTo = $hsName !== '' ? $hsName . ' (HS)' : 'Head of State (HS)';

        // Dates and reference number.
        $issuedAt = Carbon::now();
        $effectiveAt = $user->created_at ? Carbon::parse($user->created_at) : $issuedAt->copy();

        $fyStart = $issuedAt->month >= 4 ? $issuedAt->year : $issuedAt->year - 1;
        $financialYear = $fyStart . '-' . substr((string) ($fyStart + 1), -2);

        $empDigits = preg_replace('/\D+/', '', $employeeId);
        $refSeq = str_pad($empDigits !== '' ? $empDigits : (string) $user->id, 4, '0', STR_PAD_LEFT);
        // Use only the last 6 digits so the reference stays compact (HFDM000123 -> 000123).
        if (strlen($refSeq) > 6) {
            $refSeq = substr($refSeq, -6);
        }
        $refNo = 'HF/OL/' . $financialYear . '/DM/' . $refSeq;

        // Profile photograph (if present on disk).
        $photoFile = null;
        $photoUrl = null;
        $photoStyle = 'width:70px;height:auto;';
        if ($profile?->profile_picture) {
            $relative = ltrim(str_replace('\\', '/', (string) $profile->profile_picture), '/');
            foreach ([storage_path('app/public/' . $relative), base_path('storage/app/public/' . $relative)] as $candidateFile) {
                if (is_file($candidateFile)) {
                    $photoFile = $candidateFile;
                    break;
                }
            }
            if ($photoFile) {
                $photoUrl = route('storage.bridge', ['path' => $profile->profile_picture]);
                $size = @getimagesize($photoFile);
                if ($size && !empty($size[0]) && !empty($size[1])) {
                    $photoStyle = $size[1] > $size[0]
                        ? 'height:82px;width:auto;'
                        : 'width:72px;height:auto;';
                }
            }
        }

        return [
            'user' => $user,
            'full_name' => $fullName,
            'employee_id' => $employeeId,
            'aadhaar_display' => $aadhaarDisplay,
            'gp' => $gp,
            'block' => $block,
            'district' => $district,
            'state' => $state,
            'pin' => $pin,
            'station_full' => $stationFull,
            'station_short' => $stationShort,
            'hs_name' => $hsName,
            'dm_name' => '',
            'reporting_to' => $reportingTo,
            'issued_at' => $issuedAt,
            'issued_date' => $issuedAt->format('d F Y'),
            'effective_at' => $effectiveAt,
            'effective_date' => $effectiveAt->format('d F Y'),
            'ref_no' => $refNo,
            'place' => 'Kolkata',
            'photo_file' => $photoFile,
            'photo_url' => $photoUrl,
            'photo_style' => $photoStyle,
        ];
    }

    /**
     * Trim whitespace and fix ALL-CAPS names from the DB to Title Case for the letter.
     */
    private static function displayName(?string $name): string
    {
        $name = trim(preg_replace('/\s+/u', ' ', (string) $name));
        if ($name === '') {
            return '';
        }

        if (function_exists('mb_strtoupper') && mb_strtoupper($name, 'UTF-8') === $name && mb_strtolower($name, 'UTF-8') !== $name) {
            $name = mb_convert_case(mb_strtolower($name, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
        }

        return $name;
    }
}
