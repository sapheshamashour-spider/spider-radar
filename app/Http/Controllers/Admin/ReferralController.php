<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Referral;

class ReferralController extends Controller
{
    public function index()
    {
        $referrals = Referral::latest()->paginate(10);
        return view('admin.referrals.index', compact('referrals'));
    }

    public function create()
    {
        return view('admin.referrals.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'nullable|unique:referrals,code'
        ]);

        Referral::create([
            'code' => $request->code,
            'created_by' =>  $request->created_by,
            'status' => 'active',
        ]);

        return redirect()->route('referrals.index')->with('success', 'Created');
    }

    public function edit($id)
    {
        $referral = Referral::findOrFail($id);
        return view('admin.referrals.edit', compact('referral'));
    }

    public function update(Request $request, $id)
    {
        $referral = Referral::findOrFail($id);

        $request->validate([
            'code' => 'required|unique:referrals,code,' . $referral->id,
            'status' => 'required'
        ]);

        $referral->update([
            'code' => $request->code,
            'status' => $request->status,
                        'created_by' =>  $request->created_by,

        ]);

        return redirect()->route('referrals.index')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        Referral::findOrFail($id)->delete();
        return back()->with('success', 'Deleted');
    }
}
