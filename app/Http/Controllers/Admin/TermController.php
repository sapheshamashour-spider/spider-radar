<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TermSection;
class TermController  extends Controller
{
     public function index()
    {
        $terms = TermSection::orderBy('order')->latest()->paginate(10);
        return view('admin.terms.index', compact('terms'));
    }

    public function create()
    {
        return view('admin.terms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'order' => ['nullable', 'integer'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],
            'content_en' => 'required|string',
            'content_ar' => 'required|string',
            'content_zh' => 'required|string',
        ]);

        $data = $request->only([
            'title_ar',
            'title_en',
            'title_zh',
            'content_en',
            'content_zh',
            'content_ar',
            'order',
        ]);


        TermSection::create($data);


        return redirect()->route('terms.index')->with('success', 'terms created successfully');
    }

    public function edit($id)
    {
        $terms = TermSection::findOrFail($id);
        return view('admin.terms.edit', compact('terms'));
    }
    public function update(Request $request,  $id)
    {
        $request->validate([
            'order' => ['nullable', 'integer'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],
            'content_en' => 'required|string',
            'content_ar' => 'required|string',
            'content_zh' => 'required|string',
        ]);

      $data = TermSection::findOrFail($id);
        $data->update([
            'order' => $request->order,
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'title_zh' => $request->title_zh,
            'content_en' => $request->content_en,
            'content_ar' => $request->content_ar,
            'content_zh' => $request->content_zh,

        ]);
        return redirect()->route('terms.index')->with('success', 'terms updated successfully');
    }

   public function destroy($id)
    {
        $terms = TermSection::findOrFail($id);
        $terms->delete();

        return redirect()->route('terms.index')->with('success', 'Deleted successfully');
    }

}
