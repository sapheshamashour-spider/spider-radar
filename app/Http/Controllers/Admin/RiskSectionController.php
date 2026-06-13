<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Risk;
class RiskSectionController  extends Controller
{

    public function editRisk()
    {
        $risk = Risk::first();
        return view('admin.risks.edit', compact('risk'));
    }

    public function updateRisk(Request $request)
    {
        Risk::updateOrCreate(
    ['id' => 1], // شرط
    [
        'value_en' => $request->value_en,
        'value_ar' => $request->value_ar,
        'value_zh' => $request->value_zh,
    ]
);

        return back()->with('success', 'Updated');
    }

}
