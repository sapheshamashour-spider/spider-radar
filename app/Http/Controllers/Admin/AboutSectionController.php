<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;
class AboutSectionController  extends Controller
{
     public function edit()
    {
        $about = AboutSection::first();

        if (!$about) {
            $about = new AboutSection();
        }

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_ar' => 'required|string|max:255',
            'title_zh' => 'required|string|max:255',

            'description_en' => 'required|string',
            'description_ar' => 'required|string',
            'description_zh' => 'required|string',

            'vision_en' => 'required|string|max:255',
            'vision_ar' => 'required|string|max:255',
            'vision_zh' => 'required|string|max:255',

            'vision_des_en' => 'required|string',
            'vision_des_ar' => 'required|string',
            'vision_des_zh' => 'required|string',

            'challenge_en' => 'required|string|max:255',
            'challenge_ar' => 'required|string|max:255',
            'challenge_zh' => 'required|string|max:255',

            'challenge_des_en' => 'required|string',
            'challenge_des_ar' => 'required|string',
            'challenge_des_zh' => 'required|string',


        ]);

        $about = AboutSection::first();

        if (!$about) {
            $about = new AboutSection();
        }

        $about->title_en = $request->title_en;
        $about->title_ar = $request->title_ar;
        $about->title_zh = $request->title_zh;

        $about->description_en = $request->description_en;
        $about->description_ar = $request->description_ar;
        $about->description_zh = $request->description_zh;



        $about->vision_en = $request->vision_en;
        $about->vision_ar = $request->vision_ar;
        $about->vision_zh = $request->vision_zh;

        $about->vision_des_en = $request->vision_des_en;
        $about->vision_des_ar = $request->vision_des_ar;
        $about->vision_des_zh = $request->vision_des_zh;




        $about->challenge_en = $request->challenge_en;
        $about->challenge_ar = $request->challenge_ar;
        $about->challenge_zh = $request->challenge_zh;

        $about->challenge_des_en = $request->challenge_des_en;
        $about->challenge_des_ar = $request->challenge_des_ar;
        $about->challenge_des_zh = $request->challenge_des_zh;

        $about->save();

        return redirect()->back()->with('success', 'About section updated successfully');
    }

}
