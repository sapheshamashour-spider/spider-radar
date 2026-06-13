<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController   extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
{

    $request->validate([
        'icon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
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

    if ($request->hasFile('icon')) {
        $data['icon'] = $request->file('icon')->store('services', 'public');
    }

    Service::create($data);

    return redirect()->route('service.index')->with('success', 'Service created successfully');
}

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('admin.services.edit', compact('service'));
    }
public function update(Request $request, Service $service)
{
    $request->validate([
        'icon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,svg,webp', 'max:2048'],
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

 if ($request->hasFile('icon')) {
                $service->icon = $request->file('icon')->store('icon', 'public');
        } else {
            $service->icon = $request->old_icon;
        }

    $service->update($data);

    return redirect()->route('service.index')->with('success', 'Service updated successfully');
}

   public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Deleted successfully');
    }

}
