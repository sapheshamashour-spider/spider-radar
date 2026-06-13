<?php

namespace App\Http\Controllers\Admin    ;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Message;

class MessagesController   extends Controller
{
    public function index()
    {
        $messages = Message::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }


   public function destroy($id)
    {
        $messages = Message::findOrFail($id);
        $messages->delete();

        return redirect()->route('messages.index')->with('success', 'Deleted successfully');
    }

}
