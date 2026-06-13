<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrivacySection;
class PrivacyController  extends Controller
{
     public function index()
    {
        $privacys = PrivacySection::orderBy('order')->latest()->paginate(10);
        return view('admin.privacys.index', compact('privacys'));
    }

    public function create()
    {
        return view('admin.privacys.create');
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


        PrivacySection::create($data);

        return redirect()->route('privacys.index')->with('success', 'privacys created successfully');
    }

    public function edit($id)
    {
        $privacys = PrivacySection::findOrFail($id);
        return view('admin.privacys.edit', compact('privacys'));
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
        $data = PrivacySection::findOrFail($id);
        $data->update([
            'order' => $request->order,
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'title_zh' => $request->title_zh,
            'content_en' => $request->content_en,
            'content_ar' => $request->content_ar,
            'content_zh' => $request->content_zh,

        ]);


        return redirect()->route('privacys.index')->with('success', 'privacys updated successfully');
    }

   public function destroy($id)
    {
        $privacys = PrivacySection::findOrFail($id);
        $privacys->delete();

        return redirect()->route('privacys.index')->with('success', 'Deleted successfully');
    }

}
