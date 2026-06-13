<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlanCategory;
use Illuminate\Support\Facades\Storage;
use App\Models\Header_product;


class PlanCategoryController  extends Controller
{
    public function index()
    {
        $categories = PlanCategory::orderBy('sort')->get();
                $headers = Header_product::first();

        if (!$headers) {
            $headers = new Header_product();
        }

        return view('admin.plan_categories.index', compact('categories','headers'));
    }

    public function create()
    {
        return view('admin.plan_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',
            'subtitle_en' => 'required|string|max:255',
            'subtitle_ar' => 'required|string|max:255',
            'subtitle_zh' => 'required|string|max:255',

            'sort' => 'nullable|integer',
            'status' => 'required|boolean',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',

        ]);

        $category = new PlanCategory();
        $category->title_en = $request->title_en;
        $category->title_ar = $request->title_ar;
        $category->title_zh = $request->title_zh;
        $category->subtitle_en = $request->subtitle_en;
        $category->subtitle_ar = $request->subtitle_ar;
        $category->subtitle_zh = $request->subtitle_zh;
        $category->features_en = $request->features_en;
        $category->features_ar = $request->features_ar;
        $category->features_zh = $request->features_zh;
        $category->des_en = $request->des_en;
        $category->des_ar = $request->des_ar;
        $category->des_zh = $request->des_zh;
        $category->color = $request->color;

        $category->sort = $request->sort ?? 0;
        $category->status = $request->status;

        if ($request->hasFile('icon')) {
            $category->icon = $request->file('icon')->store('plan_categories', 'public');
        }
        if ($request->hasFile('image')) {
            $category->image = $request->file('image')->store('plan_categories', 'public');
        }

        $category->save();

        return redirect()->route('plan-category.index')->with('success', 'Category created successfully');
    }

    public function edit($id)
    {
        $category = PlanCategory::findOrFail($id);
        return view('admin.plan_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',
            'subtitle_en' => 'required|string|max:255',
            'subtitle_ar' => 'required|string|max:255',
            'subtitle_zh' => 'required|string|max:255',
            'sort' => 'nullable|integer',
            'status' => 'required|boolean',
            'icon' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',

        ]);

        $category = PlanCategory::findOrFail($id);

        $category->title_en = $request->title_en;
        $category->title_ar = $request->title_ar;
        $category->title_zh = $request->title_zh;
        $category->subtitle_en = $request->subtitle_en;
        $category->subtitle_ar = $request->subtitle_ar;
        $category->subtitle_zh = $request->subtitle_zh;
        $category->features_en = $request->features_en;
        $category->features_ar = $request->features_ar;
        $category->features_zh = $request->features_zh;
        $category->des_en = $request->des_en;
        $category->des_ar = $request->des_ar;
        $category->des_zh = $request->des_zh;
        $category->color = $request->color;
        $category->sort = $request->sort ?? 0;
        $category->status = $request->status;

        if ($request->hasFile('icon')) {
            if (!empty($category->icon)) {
                Storage::disk('public')->delete($category->icon);
            }

            $category->icon = $request->file('icon')->store('plan_categories', 'public');
        }
        if ($request->hasFile('image')) {
            if (!empty($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $category->image = $request->file('image')->store('plan_categories', 'public');
        }


        $category->save();

        return redirect()->route('plan-category.index')->with('success', 'Category updated successfully');
    }

    public function destroy($id)
    {
        $category = PlanCategory::findOrFail($id);

        if (!empty($category->icon)) {
            Storage::disk('public')->delete($category->icon);
        }
        if (!empty($category->image)) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();

        return redirect()->route('plan-category.index')->with('success', 'Category deleted successfully');
    }


 public function header_product_edit()
    {
        $headers = Header_product::first();

        if (!$headers) {
            $headers = new Header_product();
        }

        return view('admin.plan_categories.edit', compact('headers'));
    }

    public function header_product_update(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',
            'des_en' => 'required|string',
            'des_ar' => 'required|string',
            'des_zh' => 'required|string',
        ]);

        $headers = Header_product::first();

        if (!$headers) {
            $headers = new Header_product();
        }

        $headers->title_en = $request->title_en;
        $headers->title_ar = $request->title_ar;
        $headers->title_zh = $request->title_zh;

        $headers->des_en = $request->des_en;
        $headers->des_ar = $request->des_ar;
        $headers->des_zh = $request->des_zh;

        $headers->save();

        return redirect()->back()->with('success', 'section updated successfully');
    }


}
