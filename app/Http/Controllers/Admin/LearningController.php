<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlanCategory;
use App\Models\Learning;

class LearningController  extends Controller
{
    public function index(Request $request)
    {
        $query = Learning::with('category')->orderBy('sort');
    
        if ($request->filled('category_id')) {
            $query->where('plan_category_id', $request->category_id);
        }
    
        $learnings = $query->get();
    
        $categories = PlanCategory::all();
    
        return view('admin.learnings.index', compact('learnings', 'categories'));
    }
    public function create()
    {
        $categories = PlanCategory::where('status', 1)->orderBy('sort')->get();
        return view('admin.learnings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plan_category_id' => ['required', 'exists:plan_categories,id'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],

            'des_ar' => ['nullable', 'string'],
            'des_en' => ['nullable', 'string'],
            'des_zh' => ['nullable', 'string'],

            'article_en' => ['nullable', 'string'],
            'article_ar' => ['nullable', 'string'],
            'article_zh' => ['nullable', 'string'],
            'video_url' => ['required', 'string', 'max:255'],
            'lesson' => ['required', 'string', 'max:255'],
            'sort' => ['nullable', 'integer'],
            'status' => ['required', 'boolean']
        ]);


            $learnings = Learning::create($request->all());


        return redirect()->route('learnings.index')->with('success', 'created successfully');
    }

    public function edit($id)
    {
        $learnings = Learning::findOrFail($id);
        $categories = PlanCategory::where('status', 1)->orderBy('sort')->get();

        return view('admin.learnings.edit', compact('learnings', 'categories'));
    }

    public function update(Request $request, $id)
    {
         $request->validate([
            'plan_category_id' => ['required', 'exists:plan_categories,id'],

            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['required', 'string', 'max:255'],
            'title_zh' => ['required', 'string', 'max:255'],

            'des_ar' => ['nullable', 'string'],
            'des_en' => ['nullable', 'string'],
            'des_zh' => ['nullable', 'string'],

            'article_en' => ['nullable', 'string'],
            'article_ar' => ['nullable', 'string'],
            'article_zh' => ['nullable', 'string'],
            'video_url' => ['required', 'string', 'max:255'],
            'lesson' => ['required', 'string', 'max:255'],
            'sort' => ['nullable', 'integer'],
            'status' => ['required', 'boolean']
        ]);

        $learning = Learning::findOrFail($id);

        $learning->update($request->all());

        return redirect()->back()->with('success', 'updated successfully');
    }

    public function destroy($id)
    {
        Learning::findOrFail($id)->delete();
        return redirect()->route('learnings.index')->with('success', 'deleted successfully');
    }
}
