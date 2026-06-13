<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlanCategory;
use App\Models\Plan;

class PlanController  extends Controller
{
    public function index()
    {
        $plans = Plan::with('category')->orderBy('sort')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $categories = PlanCategory::where('status', 1)->orderBy('sort')->get();
        return view('admin.plans.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_category_id' => ['required', 'exists:plan_categories,id'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],
            'price_before_discount' => ['required', 'numeric', 'min:0'],
            'discount_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'subscription_days' => ['required', 'integer', 'min:1'],
            'trial_days' => ['nullable', 'integer', 'min:0'],
            'enable_trial' => ['nullable', 'boolean'],
            'enable_subscribe' => ['nullable', 'boolean'],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',

            'des_ar' => ['nullable', 'string'],
            'des_en' => ['nullable', 'string'],
            'des_zh' => ['nullable', 'string'],
            'sort' => ['nullable', 'integer'],
            'status' => ['required', 'boolean'],
                    ], [
                'image.image' => 'The uploaded file must be an image.',
                'image.mimes' => 'The image must be a file of type: jpg, jpeg, png, svg, webp.',
                'image.max'   => 'The image size must not exceed 2 MB.',
            ]);

            $plan = new Plan();

            $plan->plan_category_id = $request->plan_category_id;

            $plan->title_en = $request->title_en;
            $plan->title_ar = $request->title_ar;
            $plan->title_zh = $request->title_zh;

            $plan->price_before_discount = $request->price_before_discount;
            $plan->discount_percentage = $request->discount_percentage ?? 0;
            $plan->subscription_days = $request->subscription_days;
            $plan->trial_days = $request->trial_days;

            $plan->enable_trial =  $request->has('enable_trial') ? 1 : 0;
            $plan->enable_subscribe = $request->has('enable_subscribe') ? 1 : 0;

            $plan->sort = $request->sort ?? 0;
            $plan->status = $request->status;

            $plan->des_ar = $request->des_ar;
            $plan->des_en = $request->des_en;
            $plan->des_zh = $request->des_zh;

            $plan->features_en = $request->features_en;
            $plan->features_ar = $request->features_ar;
            $plan->features_zh = $request->features_zh;

            $plan->button_text_en = $request->button_text_en;
            $plan->button_text_ar = $request->button_text_ar;
            $plan->button_text_zh = $request->button_text_zh;

            $plan->button_two_text_en = $request->button_two_text_en;
            $plan->button_two_text_ar = $request->button_two_text_ar;
            $plan->button_two_text_zh = $request->button_two_text_zh;


            if ($request->hasFile('image')) {
                $plan['image'] = $request->file('image')->store('plans', 'public');
            }

            $plan->save();

        return redirect()->route('plan.index')->with('success', 'Plan created successfully');
    }

    public function edit($id)
    {
        $plan = Plan::findOrFail($id);
        $categories = PlanCategory::where('status', 1)->orderBy('sort')->get();

        return view('admin.plans.edit', compact('plan', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'plan_category_id' => ['required', 'exists:plan_categories,id'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],

            'price_before_discount' => ['required', 'numeric', 'min:0'],
            'discount_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
            'subscription_days' => ['required', 'integer', 'min:1'],
            'trial_days' => ['nullable', 'integer', 'min:0'],

            'enable_trial' => ['nullable', 'boolean'],
            'enable_subscribe' => ['nullable', 'boolean'],

            'theme_color' => ['nullable', 'string', 'max:50'],
            'sort' => ['nullable', 'integer'],
            'status' => ['required', 'boolean'],
        ]);

        $plan = Plan::findOrFail($id);

        $plan->update([
            'plan_category_id' => $request->plan_category_id,

            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'title_zh' => $request->title_zh,

            'price_before_discount' => $request->price_before_discount,
            'discount_percentage' => $request->discount_percentage ?? 0,
            'subscription_days' => $request->subscription_days,
            'trial_days' => $request->trial_days ?? 0,

            'enable_trial' => $request->has('enable_trial') ? 1 : 0,
            'enable_subscribe' => $request->has('enable_subscribe') ? 1 : 0,

            'theme_color' => $request->theme_color,
            'sort' => $request->sort ?? 0,
            'status' => $request->status,

            'current_price' => $request->price_before_discount,

            'discount_badge_one_en' => $request->discount_badge_one_en,
            'discount_badge_one_ar' => $request->discount_badge_one_ar,
            'discount_badge_one_zh' => $request->discount_badge_one_zh,

            'discount_badge_two_en' => $request->discount_badge_two_en,
            'discount_badge_two_ar' => $request->discount_badge_two_ar,
            'discount_badge_two_zh' => $request->discount_badge_two_zh,

            'features_en' => $request->features_en,
            'features_ar' => $request->features_ar,
            'features_zh' => $request->features_zh,

            'button_text_en' => $request->button_text_en,
            'button_text_ar' => $request->button_text_ar,
            'button_text_zh' => $request->button_text_zh,

            'details_text_en' => $request->details_text_en,
            'details_text_ar' => $request->details_text_ar,
            'details_text_zh' => $request->details_text_zh,
        ]);

        return redirect()->route('plan.index')->with('success', 'Plan updated successfully');
    }

    public function destroy($id)
    {
        Plan::findOrFail($id)->delete();
        return redirect()->route('plan.index')->with('success', 'Plan deleted successfully');
    }
}
