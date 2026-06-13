<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PromoBanner;
class PromoBannerController  extends Controller
{
    public function index()
    {
        $banners = PromoBanner::latest()->get();
        return view('admin.promo.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        PromoBanner::create($request->all());
        return redirect()->route('promo.index')->with('success', 'Created');
    }

    public function edit($id)
    {
        $banner = PromoBanner::findOrFail($id);
        return view('admin.promo.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = PromoBanner::findOrFail($id);

        $banner->update($request->all());

        return redirect()->route('promo.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        PromoBanner::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }

}
