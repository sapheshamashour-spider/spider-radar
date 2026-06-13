<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSection;
class HeroSectionController  extends Controller
{
    public function edit()
    {
        $hero = HeroSection::first();
        return view('admin.hero.edit', compact('hero'));
    }
   public function update(Request $request)
{
    $request->validate([
        'title_en' => 'required|string|max:255',
        'title_ar' => 'required|string|max:255',
        'title_zh' => 'required|string|max:255',

        'highlight_text_en' => 'required|string|max:255',
        'highlight_text_ar' => 'required|string|max:255',
        'highlight_text_zh' => 'required|string|max:255',

        'description_en' => 'required|string',
        'description_ar' => 'required|string',
        'description_zh' => 'required|string',

        'des_en' => 'required|string',
        'des_ar' => 'required|string',
        'des_zh' => 'required|string',


    ]);

    $hero = HeroSection::first();

    if (!$hero) {
        $hero = new HeroSection();
    }

    $hero->title_en = $request->title_en;
    $hero->title_ar = $request->title_ar;
    $hero->title_zh = $request->title_zh;

    $hero->highlight_text_en = $request->highlight_text_en;
    $hero->highlight_text_ar = $request->highlight_text_ar;
    $hero->highlight_text_zh = $request->highlight_text_zh;

    $hero->description_en = $request->description_en;
    $hero->description_ar = $request->description_ar;
    $hero->description_zh = $request->description_zh;

    $hero->des_en = $request->des_en;
    $hero->des_ar = $request->des_ar;
    $hero->des_zh = $request->des_zh;

    $hero->save();

    return redirect()->back()->with('success', 'Hero section updated successfully');
}

}
