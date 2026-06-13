<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\BenefitItem;
use Illuminate\Support\Facades\Storage;


class BenefitItemController   extends Controller
{
      public function index()
    {
        $items = BenefitItem::orderBy('sort')->get();
        return view('admin.benefit.index', compact('items'));
    }

    public function create()
    {
        return view('admin.benefit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',

            'rate' => 'required|string|max:255',

            'rate_text_en' => 'required|string|max:255',
            'rate_text_ar' => 'required|string|max:255',
            'rate_text_zh' => 'required|string|max:255',

            'sort' => 'nullable|integer',
            'is_active' => 'nullable|boolean',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        if ($request->is_active == 1) {
            BenefitItem::query()->update(['is_active' => 0]);
        }

        $item = new BenefitItem();
        $item->title_en = $request->title_en;
        $item->title_ar = $request->title_ar;
        $item->title_zh = $request->title_zh;

        $item->rate = $request->rate;

        $item->rate_text_en = $request->rate_text_en;
        $item->rate_text_ar = $request->rate_text_ar;
        $item->rate_text_zh = $request->rate_text_zh;

        $item->sort = $request->sort ?? 0;
        $item->is_active = $request->is_active ?? 0;

        if ($request->hasFile('image')) {
            $item->image = $request->file('image')->store('benefits', 'public');
        }

        $item->save();

        return redirect()->route('benefit.index')->with('success', 'Benefit item created successfully');
    }

    public function edit($id)
    {
        $item = BenefitItem::findOrFail($id);
        return view('admin.benefit.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',

            'rate' => 'required|string|max:255',

            'rate_text_en' => 'required|string|max:255',
            'rate_text_ar' => 'required|string|max:255',
            'rate_text_zh' => 'required|string|max:255',

            'sort' => 'nullable|integer',
            'is_active' => 'nullable|boolean',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $item = BenefitItem::findOrFail($id);

        if ($request->is_active == 1) {
            BenefitItem::where('id', '!=', $item->id)->update(['is_active' => 0]);
        }

        $item->title_en = $request->title_en;
        $item->title_ar = $request->title_ar;
        $item->title_zh = $request->title_zh;

        $item->rate = $request->rate;

        $item->rate_text_en = $request->rate_text_en;
        $item->rate_text_ar = $request->rate_text_ar;
        $item->rate_text_zh = $request->rate_text_zh;

        $item->sort = $request->sort ?? 0;
        $item->is_active = $request->is_active ?? 0;

        if ($request->hasFile('image')) {
            if (!empty($item->image)) {
                Storage::disk('public')->delete($item->image);
            }

            $item->image = $request->file('image')->store('benefits', 'public');
        }

        $item->save();

        return redirect()->route('benefit.index')->with('success', 'Benefit item updated successfully');
    }

    public function destroy($id)
    {
        $item = BenefitItem::findOrFail($id);

        if (!empty($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('benefit.index')->with('success', 'Benefit item deleted successfully');
    }
}
