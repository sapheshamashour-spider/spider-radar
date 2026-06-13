<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialLink;
use App\Models\Site_setting;
use App\Models\AboutSection;


class ProfileController extends Controller
{

    public function completeProfile()
    {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
                $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('auth.complete-profile', compact('settings','socialLinks','about','whatsapp'));
    }

    public function storeCompleteProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $request->validate([
            'country' => ['required', 'string', 'max:255'],
            'tradingview_username' => ['required', 'string', 'max:255', 'unique:users,tradingview_username,' . $user->id],
        ]);
        $user->update([
            'country' => $request->country,
            'tradingview_username' => $request->tradingview_username,
        ]);
        return redirect()->route('front.index')->with('success', 'Profile completed successfully.');
    }
}
