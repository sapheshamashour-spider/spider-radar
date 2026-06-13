<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Partner;


class PartnersController  extends Controller
{
      public function index()
    {
        $partners = Partner::orderBy('sort')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'sort' => 'nullable|integer',
            'status' => 'required|boolean',
            'image' => 'required',
        ]);

        $partner = new Partner();
        $partner->name = $request->name;
        $partner->url = $request->url;
        $partner->sort = $request->sort ?? 0;
        $partner->status = $request->status;


        if ($request->hasFile('image')) {
            $partner->image = $request->file('image')->store('partners', 'public');
        }


        $partner->save();

        return redirect()->route('partner.index')->with('success', 'Partner created successfully');
    }

    public function edit($id)
    {
        $partner = Partner::findOrFail($id);
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
            'url' => 'nullable|url',
            'sort' => 'nullable|integer',
            'status' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        $partner = Partner::findOrFail($id);

        $partner->name = $request->name;
        $partner->url = $request->url;
        $partner->sort = $request->sort ?? 0;
        $partner->status = $request->status;


        if ($request->hasFile('image')) {
                $partner->image = $request->file('image')->store('image', 'public');
        } else {
            $partner->image = $request->old_image;
        }
        $partner->save();

        return redirect()->route('partner.index')->with('success', 'Partner updated successfully');
    }

    public function destroy($id)
    {
        $partners = Partner::findOrFail($id);
        $partners->delete();

        return redirect()->route('partner.index')->with('success', 'Deleted successfully');
    }
}
