<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\SocialLink;


class SocialLinkController  extends Controller
{
      public function index()
    {
        $socialLinks = SocialLink::orderBy('sort')->get();
        return view('admin.social_links.index', compact('socialLinks'));
    }

    public function create()
    {
        return view('admin.social_links.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'url' => 'nullable|url',
            'sort' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        SocialLink::create([
            'name' => $request->name,
            'icon' => $request->icon,
            'url' => $request->url,
            'sort' => $request->sort ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('social-links.index')->with('success', 'Added successfully');
    }

    public function edit($id)
    {
        $socialLink = SocialLink::findOrFail($id);
        return view('admin.social_links.edit', compact('socialLink'));
    }

    public function update(Request $request, $id)
    {
        $socialLink = SocialLink::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|string|max:255',
            'url' => 'nullable|url',
            'sort' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $socialLink->update([
            'name' => $request->name,
            'icon' => $request->icon,
            'url' => $request->url,
            'sort' => $request->sort ?? 0,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('social-links.index')->with('success', 'Updated successfully');
    }

    public function destroy($id)
    {
        $socialLink = SocialLink::findOrFail($id);
        $socialLink->delete();

        return redirect()->route('social-links.index')->with('success', 'Deleted successfully');
    }
}
