<?php

namespace App\Http\Controllers;

use App\Models\User;

class StaffVerificationController extends Controller
{
    /**
     * Short HMAC token for a staff verification URL.
     * Derived from the stable user id + APP_KEY so the URL cannot be
     * guessed/enumerated by changing the id (unlike plain employee ids).
     */
    public static function verificationToken(int $userId): string
    {
        return substr(hash_hmac('sha256', 'staff-verify:' . $userId, (string) config('app.key')), 0, 16);
    }

    public static function verificationUrl(User $user): string
    {
        return url('/verify/staff/' . $user->id . '/' . self::verificationToken($user->id));
    }

    /**
     * Public verification page shown after scanning the QR on a staff ID card.
     * No login required. Invalid token and unknown user look identical.
     */
    public function show($id, $token)
    {
        $user = User::where('id', $id)->with('profile')->first();

        $isValid = $user
            && $user->email !== User::WEBSITE_MEMBERSHIP_EMAIL
            && hash_equals(self::verificationToken($user->id), (string) $token);

        if (!$isValid) {
            return view('users.public_verify', [
                'isValid' => false,
                'user' => null,
            ]);
        }

        return view('users.public_verify', [
            'isValid' => true,
            'user' => $user,
        ]);
    }
}
