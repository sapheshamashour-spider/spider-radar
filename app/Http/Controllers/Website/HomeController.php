<?php

namespace App\Http\Controllers\Website    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\HeroSection;
use App\Models\SocialLink;
use App\Models\Site_setting;
use App\Models\Partner;
use App\Models\AboutSection;
use App\Models\BenefitItem;
use App\Models\Service;
use App\Models\Faq;
use App\Models\Learning;
use App\Models\PlanCategory;
use App\Models\Message;
use App\Models\TermSection;
use App\Models\PrivacySection;
use App\Models\PromoBanner;
use App\Models\Risk;
use App\Models\Video;
use App\Models\Header_product;
use Illuminate\Support\Facades\Mail;

use App\Mail\ContactMessageMail;
use App\Mail\ContactReplyMail;


class HomeController extends Controller
{

   public function index()
   {
        $hero = HeroSection::first();
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $partners = Partner::where('status', 1)->orderBy('sort')->get();
        $about = AboutSection::first();
        $benefits = BenefitItem::orderBy('sort')->get();
        $services = Service::where('status', 1)->orderBy('sort_order')->get();
        $faqs = Faq::where('status', 1)->orderBy('sort_order')->paginate(5);
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $banner = PromoBanner::where('page', 'home')->where('is_active', 1)->first();
        $video = Video::first();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort',1)->first();
        $terms = TermSection::orderBy('order')->get();

        $privacys = PrivacySection::orderBy('order')->get();
        return view('website.index',compact('hero','socialLinks','banner','video','whatsapp','terms', 'privacys',
        'settings','partners','about','benefits','services','faqs','plans'));
   }
    public function about()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $partners = Partner::where('status', 1)->orderBy('sort')->get();
        $about = AboutSection::first();
        $benefits = BenefitItem::orderBy('sort')->get();
        $services = Service::where('status', 1)->orderBy('sort_order')->get();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.about',compact('socialLinks','plans','whatsapp',
        'settings','partners','about','benefits','services'));
   }
    public function products()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $about = AboutSection::first();
                $banner = PromoBanner::where('page', 'products')->where('is_active', 1)->first();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();
                $headers = Header_product::first();
        $terms = TermSection::orderBy('order')->get();
        $privacys = PrivacySection::orderBy('order')->get();

        return view('website.products',compact('socialLinks','whatsapp','headers','terms', 'privacys',
        'settings','plans','about','banner'));
   }

    public function learnings()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $learnings = Learning::where('status', 1)->orderBy('sort')->get()->groupBy('plan_category_id');
// dd($learnings);

        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        $about = AboutSection::first();
        return view('website.learnings',compact('socialLinks','whatsapp',
        'settings','plans','about','learnings'));
   }

    public function faq()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $faqs = Faq::where('status', 1)->orderBy('sort_order')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.faqs',compact('socialLinks','plans','whatsapp',
        'settings','faqs','about'));
   }
    public function terms()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $terms = TermSection::orderBy('order')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.terms',compact('socialLinks','plans','whatsapp',
        'settings','terms','about'));
   }
    public function privacys()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $privacys = PrivacySection::orderBy('order')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.privacys',compact('socialLinks','plans','whatsapp',
        'settings','privacys','about'));
   }

    public function risks()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $risks = Risk::first();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.risks',compact('socialLinks','plans','whatsapp',
        'settings','risks','about'));
   }



    public function contact()
   {
        $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();


        return view('website.contact',compact('socialLinks','plans','whatsapp',
        'settings','about'));
   }

    public function message(Request $request)
   {

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email'],
        'message' => ['nullable', 'string'],

    'g-recaptcha-response' => ['required', 'captcha'],
    ], [
    'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
    'g-recaptcha-response.captcha' => 'Captcha verification failed, please try again.',
                                                
    ]);
    
        $data = $request->all();

    Message::create($data);

    // 📩 يوصلك إنت
    Mail::to('youssefalnagar1996@gmail.com')
        ->send(new ContactMessageMail($data));

    // 📩 Auto reply للعميل
    Mail::to($request->email)
        ->send(new ContactReplyMail());
            toastr()->success('Message sent successfully');

    return back();
   }
   
   
   
   

    public function detailsLearnings($id)
    {
               $lesson = Learning::findOrFail($id);
     $settings = Site_setting::first();
        $socialLinks = SocialLink::where('is_active', 1)->where('sort','!=','1')->orderBy('sort')->get();
        $about = AboutSection::first();
        $plans = PlanCategory::where('status', 1)->orderBy('sort')->get();
        $whatsapp = SocialLink::where('is_active', 1)->where('sort','1')->first();

        return view('website.lesson',compact('socialLinks','plans','whatsapp',
        'settings','lesson','about'));
    }
    public function getLessons($id)
    {
            $lessons = Learning::where('plan_category_id', $id)
        ->where('status', 1)
        ->orderBy('sort')
        ->get();

        return response()->json($lessons);
    }

    public function sendTryRequest()
{
    $user = auth()->user();

    if (!$user) {
        return response()->json(['success' => false]);
    }

    if (!$user->tradingview_username) {
        return response()->json(['success' => false]);
    }

    if ($user->status != 'active') {
        return response()->json(['success' => false]);
    }
    // سجل الطلب
    DB::table('try_requests')->insert([
        'user_id' => $user->id,
        'created_at' => now()
    ]);

    return response()->json(['success' => true]);
}

    public function changeLanguage($locale)
    {
        if (!in_array($locale, ['en', 'ar', 'zh'])) {
            abort(404);
        }

        session(['locale' => $locale]);

        return redirect()->back();
    }
}
