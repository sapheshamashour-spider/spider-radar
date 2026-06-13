<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Site_setting;
class Site_settingsController  extends Controller
{
    public function edit()
    {
        $settings = Site_setting::first();
        return view('admin.settings.edit', compact('settings'));
    }
 public function update(Request $request)
{
    $request->validate([
        'site_name' => 'required|string|max:255',
        'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
    ]);

    $setting = Site_setting::first();

    if (!$setting) {
        $setting = new Site_setting();
    }

    // حفظ البيانات
    $setting->site_name = $request->site_name;

    // اللوجو


    if ($request->hasFile('logo')) {
        $setting->logo = $request->file('logo')->store('logo', 'public');
    } else {
        $setting->logo = $request->old_logo;
    }

    if ($request->hasFile('favicon')) {
        $setting->favicon = $request->file('favicon')->store('logo', 'public');
    } else {
        $setting->favicon = $request->old_favicon;
    }

    $setting->save();

    return redirect()->back()->with('success', 'Settings updated successfully');
}

}
