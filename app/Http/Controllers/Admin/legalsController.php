<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LegalItem;
use App\Models\Setting;

class legalsController  extends Controller
{

   public function legalPage()
    {
        $left = LegalItem::where('side','left')->where('status',1)->get();
        $right = LegalItem::where('side','right')->where('status',1)->get();

        return view('admin.legals.index',compact('left','right'));
    }

public function saveLegal(Request $request)
{
    $fields = [
        'legal_title',
        'legal_desc',
        'legal_warning',
        'legal_goal'
    ];

    $langs = ['ar','en','zh'];

    foreach ($fields as $field) {

        foreach ($langs as $lang) {

            $inputName = $field . '_' . $lang;

            Setting::updateOrCreate(
                [
                    'key' => $field,
                    'locale' => $lang
                ],
                [
                    'value' => $request->$inputName
                ]
            );

        }

    }

    return back()->with('success','Saved Successfully');
}
  public function addItem(Request $request)
{
    LegalItem::create([
        'title_ar' => $request->title_ar,
        'title_en' => $request->title_en,
        'title_zh' => $request->title_zh,
        'side'     => $request->side,
        'status'   => 1
    ]);

    return back();
}

public function update(Request $request,$id)
{
    $item = LegalItem::findOrFail($id);

    $item->update([
        'title_ar' => $request->title_ar,
        'title_en' => $request->title_en,
        'title_zh' => $request->title_zh,
        'side'     => $request->side,
    ]);

    return back()->with('success','Updated');
}

public function delete($id)
{
    $item = LegalItem::findOrFail($id);

    $item->delete();

    return redirect()->back()->with('success', 'Deleted Successfully');
}

}
