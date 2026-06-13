<?php
namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sendmail;
class SendmailsController  extends Controller
{
     public function edit()
    {
        $sendmails = Sendmail::first();

        if (!$sendmails) {
            $sendmails = new Sendmail();
        }

        return view('admin.sendmails.edit', compact('sendmails'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'value_trial' => 'required|integer|max:255',
            'reject' => 'required|string',
            'approve' => 'required|string',


        ]);

        $sendmails = Sendmail::first();

        if (!$sendmails) {
            $sendmails = new Sendmail();
        }

        $sendmails->value_trial = $request->value_trial;
        $sendmails->reject = $request->reject;
        $sendmails->approve = $request->approve;


        $sendmails->save();

        return redirect()->back()->with('success', ' section updated successfully');
    }

}
