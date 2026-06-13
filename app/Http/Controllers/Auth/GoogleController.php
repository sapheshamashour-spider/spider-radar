<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request; // فوق مع ال use
use App\Models\Referral;

class GoogleController extends Controller
{
   
public function redirectToGoogle(Request $request)
{
    if ($request->has('ref')) {
        session(['referral_code' => $request->ref]);
    }

    return Socialite::driver('google')->redirect();
}

    public function handleGoogleCallback()
    {
         $googleUser = Socialite::driver('google')->user();
        $referral = session('referral_code');
        
        $ref = Referral::where('code', $referral)
            ->where('status', 'active')
            ->first();
        
        // 👇 الأول نشوف اليوزر موجود ولا لأ
        $user = User::where('email', $googleUser->getEmail())->first();
        
        if (!$user) {
        
            // 👇 لو مش موجود نعمل create
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Google User',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => null,
                'account_type' => 'User',
                'email_verified_at' => now(),
                'status' => 'inactive',
                'referred_by' => $ref->created_by ?? null,
            ]);
        
            $user->assignRole('user');
        
        } else {
        
            // 👇 تحديث البيانات لو موجود
            if (!$user->google_id) {
                $user->update([
                    'google_id' => $googleUser->getId(),
                ]);
            }
        
            if (!$user->email_verified_at) {
                $user->update([
                    'email_verified_at' => now(),
                ]);
            }
        
            // 👇 ربط الريفرال لو مش موجود
            if (!$user->referred_by && $ref) {
                $user->update([
                    'referred_by' => $ref->created_by
                ]);
            }
        }
        
        // 👇 تسجيل الدخول
        Auth::login($user, true);
        
        // 👇 مسح السيشن
        session()->forget('referral_code');
        
        return redirect()->route('front.index');
    }
}
