<?php

namespace App\Http\Controllers\Website;
use App\Models\User;
use App\Models\SocialLink;
use App\Models\Site_setting;
use App\Models\AboutSection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;
use App\Models\PlanCategory;
use App\Models\Referral;
class UserAuthController extends Controller
{
    public function showLogin()
    {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('auth.login',compact('socialLinks','settings','about','plans','whatsapp'));
    }

    public function Storelogin(Request $request)
    {
        // 1) Validation
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    
    
             /** @var \App\Models\User $user */
       // 2) نجيب المستخدم
        $user = User::where('email', $request->email)
            ->where('account_type', 'User') // لو لسه بتستخدمها
            ->first();
    
        // 3) تحقق من البيانات
        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ])->withInput($request->only('email'));
        }
    
      // يمنع الدخول قبل تفعيل الإيميل
        if (is_null($user->email_verified_at)) {
            return back()->withErrors([
                'email' => 'Please verify your email before logging in.',
            ])->withInput($request->only('email'));
        }
        // 5) تسجيل الدخول
        Auth::login($user);
        $request->session()->regenerate();
    
        // 6) redirect
        return redirect()->route('front.index'); // أو dashboard
    
    }



        public function showSignup()
    {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
                        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('auth.signup',compact('socialLinks','settings','about','plans','whatsapp'));
    }

    public function StoreSignup(Request $request)
    {


        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'tradingview_username' => ['required', 'string', 'max:255', 'unique:users,tradingview_username'],
            'date_of_birth' => ['required'],
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email' ],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            
                'g-recaptcha-response' => ['required', 'captcha'],
            ], [
                'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
                'g-recaptcha-response.captcha' => 'Captcha verification failed, please try again.',

        ]);
        
        $referral = $request->referral_code;


        $ref = Referral::where('code', $referral)->where('status', 'active')->first();
    

        $user = User::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'country' => $request->country,
            'date_of_birth' => $request->date_of_birth,
            'account_type' => 'User',
            'tradingview_username' => $request->tradingview_username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'referred_by' => $ref->created_by ?? null,

        ]);

        if (\Spatie\Permission\Models\Role::where('name', 'user')->exists()) {
            $user->assignRole('user');
        }

        event(new Registered($user));
        Auth::login($user);

        toastr()->success('Please verify your email address.');

        return redirect()->route('verification.notice');


    }
        public function profileSite()
    {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
                $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('auth.profile',compact('socialLinks','settings','about','plans','whatsapp'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'country' => 'nullable|string',
            'gender' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'tradingview_username' => 'nullable|string',
        ]);




            $data = [
                'name' => $request->name,
                'country' => $request->country,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'tradingview_username' => $request->tradingview_username,

            ];


            $user->update($data);


        return back()->with('success', 'Profile updated successfully');
    }

}
