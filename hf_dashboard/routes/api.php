<?php

use App\Http\Controllers\PublicCareNetworkController;
use App\Http\Controllers\PublicDistrictController;
use App\Http\Controllers\PublicDonationController;
use App\Http\Controllers\PublicMembershipController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Public Donations (hforg.in/donate)
|--------------------------------------------------------------------------
| Used by the static hforg.in website. No auth; throttled + signature-verified.
*/

Route::post('/donations/order', [PublicDonationController::class, 'order'])->middleware('throttle:5,1');
Route::post('/donations/verify', [PublicDonationController::class, 'verify'])->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| API Routes — Public Membership (hforg.in/membership/apply)
|--------------------------------------------------------------------------
| Fixed ₹200 fee decided server-side; payment is signature-verified and
| the member + card email are created by the finalizer (also webhook-safe).
*/

Route::post('/membership/order', [PublicMembershipController::class, 'order'])->middleware('throttle:5,1');
Route::post('/membership/verify', [PublicMembershipController::class, 'verify'])->middleware('throttle:10,1');

/*
|--------------------------------------------------------------------------
| API Routes — Public Districts (hforg.in "Where We Work")
|--------------------------------------------------------------------------
| Read-only aggregate of district teams (DM/BM/RM) from dashboard users.
| Names + blocks only; no contact details are exposed.
*/

Route::get('/public/districts', [PublicDistrictController::class, 'index'])->middleware('throttle:30,1');

/*
|--------------------------------------------------------------------------
| API Routes — Public Care Network (hforg.in "HF Care Network")
|--------------------------------------------------------------------------
| Read-only directory of empanelled hospitals/nursing homes, managed
| from the dashboard admin panel. Only active units are exposed and
| phone numbers only when the unit opted in.
*/

Route::get('/public/care-network', [PublicCareNetworkController::class, 'index'])->middleware('throttle:30,1');
Route::post('/public/care-network/lead', [PublicCareNetworkController::class, 'storeLead'])->middleware('throttle:5,1');
