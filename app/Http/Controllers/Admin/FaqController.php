<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController   extends Controller
{
    public function index()
    {
        $faqs = Faq::orderBy('sort_order')->latest()->paginate(10);
        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'sort_order' => ['nullable', 'integer'],
        'status' => ['nullable', 'boolean'],
        'title_ar' => ['required', 'string', 'max:255'],
        'title_en' => ['required', 'string', 'max:255'],
        'title_zh' => ['required', 'string', 'max:255'],
        'description_ar' => ['nullable', 'string'],
        'description_en' => ['nullable', 'string'],
        'description_zh' => ['nullable', 'string'],
    ]);

    $data = $request->only([
        'title_ar',
        'title_en',
        'title_zh',
        'description_ar',
        'description_en',
        'description_zh',
        'sort_order',
    ]);

    $data['status'] = $request->boolean('status');

    Faq::create($data);

    return redirect()->route('faq.index')->with('success', 'faq created successfully');
}

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('admin.faqs.edit', compact('faq'));
    }
public function update(Request $request, Faq $faq)
{
    $request->validate([
        'sort_order' => ['nullable', 'integer'],
        'status' => ['nullable', 'boolean'],

        'title_ar' => ['required', 'string', 'max:255'],
        'title_en' => ['required', 'string', 'max:255'],
        'title_zh' => ['required', 'string', 'max:255'],

        'description_ar' => ['nullable', 'string'],
        'description_en' => ['nullable', 'string'],
        'description_zh' => ['nullable', 'string'],
    ]);

    $data = $request->only([
        'title_ar',
        'title_en',
        'title_zh',
        'description_ar',
        'description_en',
        'description_zh',
        'sort_order',
    ]);

    $data['status'] = $request->boolean('status');


    $faq->update($data);

    return redirect()->route('faq.index')->with('success', 'faq updated successfully');
}

   public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('faq.index')->with('success', 'Deleted successfully');
    }

}
