<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sendmail;

use Carbon\Carbon;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Mail;
use App\Mail\TrialRejectedMail;
use App\Mail\TrialApprovedMail;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // function __construct()
    // {
    //     $this->middleware('can:user list', ['only' => ['index', 'show']]);
    //     $this->middleware('can:user create', ['only' => ['create', 'store']]);
    //     $this->middleware('can:user edit', ['only' => ['edit', 'update']]);
    //     $this->middleware('can:user delete', ['only' => ['destroy']]);
    // }
    public function index(Request $request)
    {

     $query = User::query();

    $query->when($request->name, function ($q) use ($request) {
        $q->where('name', 'like', '%' . $request->name . '%');
    });
    
    $query->when($request->email, function ($q) use ($request) {
        $q->where('email', 'like', '%' . $request->email . '%');
    });
    
    $query->when($request->country, function ($q) use ($request) {
        $q->where('country', trim($request->country));
    });
    
    $query->when($request->gender, function ($q) use ($request) {
        $q->where('gender', $request->gender);
    });
    
    $query->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
        $q->where('status', $request->status);
    });
    if ($request->filled('country')) {
        $query->where('country', $request->country);
    }
    
    // فلتر اللي ملهمش بلد
    if ($request->no_country) {
        $query->where(function ($q) {
            $q->whereNull('country')
              ->orWhere('country', '');
        });
    }
    $users = $query->where('account_type', 'User')
               ->latest()
               ->paginate(10);

    return view('admin.user.index', compact('users'));
    }



    public function create()
    {

        $roles = Role::all();
        return view('admin.user.create', compact('roles'));
    }

    public function store(Request $request)
    {


        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'tradingview_username' => ['nullable', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);



        $user = User::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'country' => $request->country,
            'date_of_birth' => $request->date_of_birth,
            'account_type' => $request->account_type,
            'tradingview_username' => $request->tradingview_username,
            'email' => $request->email,
            
            'password' => Hash::make($request->password),
        ]);
        if (!empty($request->roles)) {
            $user->assignRole($request->roles);
        }

        toastr()->success('User created successfully');

        return redirect()->back();
    }

    public function show(User $user)
    {
        $roles = Role::all();
        $userHasRoles = array_column(json_decode(
            $user->roles, true), 'id');
        return view('admin.user.show', compact('user', 'roles', 'userHasRoles'));
    }

    public function edit(User $user)
    {

        $roles = Role::all();
        $userHasRoles = array_column(json_decode($user->roles, true), 'id');
        return view('admin.user.edit', compact('user', 'roles', 'userHasRoles'));
    }


    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable'],
            'account_type' => ['required'],
            'tradingview_username' => ['nullable'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],

            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);
        $data = $request->except(['password', 'password_confirmation']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        $user->syncRoles($request->roles ?? []);
        toastr()->success('User updated successfully');
        return redirect()->back();
    }


    public function destroy(User $user)
    {
        $user->delete();
        toastr()->success('User deleted successfully');

        return redirect()->route('user.index');
    }
    public function profile()
    {


        $user = Auth::user();
        return view('admin.user.profile', compact('user'));
    }
    public function profileStore(Request $request)
    {

         $request->validate([
        'old_password' => ['required'],
        'new_password' => ['nullable', 'confirmed', 'min:6'],
    ]);

    $user = auth()->user();

    // ✅ تحقق من الباسورد القديم
    if (!Hash::check($request->old_password, $user->password)) {
        return back()->with('error', "Old Password doesn't match!");
    }

    // ✅ لو كتب باسورد جديد
    if ($request->filled('new_password')) {
        $user->password = Hash::make($request->new_password);
        $user->save(); // 👈 أهم سطر
    }

    toastr()->success('Password updated successfully');

    return redirect()->back();
    }



    public function changeStatus(Request $request,$id)
{
    $user = User::findOrFail($id);

    $user->status = $request->status;
    $user->save();

    return redirect()->back()->with('success','Status Updated Successfully');
}





    public function adminIndex(Request $request)
    {
        
         $query = User::query();

        $query->when($request->name, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->name . '%');
        });
        
        $query->when($request->email, function ($q) use ($request) {
            $q->where('email', 'like', '%' . $request->email . '%');
        });
        
        $query->when($request->country, function ($q) use ($request) {
            $q->where('country', trim($request->country));
        });
        
        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        });
        
        $query->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
            $q->where('status', $request->status);
        });
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        
        // فلتر اللي ملهمش بلد
        if ($request->no_country) {
            $query->where(function ($q) {
                $q->whereNull('country')
                  ->orWhere('country', '');
            });
        }
        $admins = $query->where('account_type', 'Admin')
               ->latest()
               ->paginate(10);

        
                return view('admin.user.admins', compact('admins'));

    }

    public function saveTradingView(Request $request)
    {
        $request->validate([
            'tradingview_username' => 'required',
         
        ]);
        $user = auth()->user();
        $user->tradingview_username = $request->tradingview_username;

        if ($request->filled('date_of_birth')) {
            $user->date_of_birth = $request->date_of_birth;
        }
        
        if ($request->filled('gender')) {
            $user->gender = $request->gender;
        }
        
        if ($request->filled('country')) {
            $user->country = $request->country;
        }
        
        // 🔥 هنا بقى المهم
        $user->status = 'waiting';
        
        $user->save();
        
        return redirect('/')->with('success', 'Trial request sent successfully');
    }
    public function trialRequests(Request $request)
    {
        
         $query = User::query();

        $query->when($request->name, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->name . '%');
        });
        
        $query->when($request->email, function ($q) use ($request) {
            $q->where('email', 'like', '%' . $request->email . '%');
        });
        
        $query->when($request->country, function ($q) use ($request) {
            $q->where('country', trim($request->country));
        });
        
        $query->when($request->gender, function ($q) use ($request) {
            $q->where('gender', $request->gender);
        });
        
        $query->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
            $q->where('status', $request->status);
        });
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        
        // فلتر اللي ملهمش بلد
        if ($request->no_country) {
            $query->where(function ($q) {
                $q->whereNull('country')->orWhere('country', '');
            });
        }
        $users = $query->where('account_type','User')->where('status', 'waiting')->latest()->paginate(15);
        
        $value = Sendmail::first();
        return view('admin.trials.trial_requests', compact('users','value'));
        
    }


     public function aprovedRequests(Request $request)
    {
       
         $query = User::query();

            $query->when($request->name, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->name . '%');
            });
            
            $query->when($request->email, function ($q) use ($request) {
                $q->where('email', 'like', '%' . $request->email . '%');
            });
            
            $query->when($request->country, function ($q) use ($request) {
                $q->where('country', trim($request->country));
            });
            
            $query->when($request->gender, function ($q) use ($request) {
                $q->where('gender', $request->gender);
            });
            
            $query->when($request->status !== null && $request->status !== '', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
            if ($request->filled('country')) {
                $query->where('country', $request->country);
            }
            
            // فلتر اللي ملهمش بلد
            if ($request->no_country) {
                $query->where(function ($q) {
                    $q->whereNull('country')
                      ->orWhere('country', '');
                });
            }
        $users = $query->where('account_type','User')->where('status', 'active')->latest()->paginate(15);

        return view('admin.aproved.aproved_requests', compact('users'));
    }


    public function approveTrial(Request $request, $id)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);
        $user = User::findOrFail($id);
        $days = $request->days;
        $user->status = 'active';
        $user->trial_start =  Carbon::today();
        $user->trial_end = Carbon::today()->addDays($days);
        $user->save();
        $approve = Sendmail::first();

        Mail::to($user->email)->send(new TrialApprovedMail($approve));

        return back()->with('success', 'Trial Activated');
    }
    public function rejectTrial($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'waiting_for_edit';
        $user->save();
        $reject = Sendmail::first();
        Mail::to($user->email)->send(new TrialRejectedMail($reject));
        return back()->with('success', 'User Rejected');
    }
    public function sendFilteredEmail(Request $request)
    {
        $query = User::query();
        if ($request->name) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        if ($request->email) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }
        if ($request->country) {
            $query->where('country', 'like', '%' . $request->country . '%');
        }
        if ($request->gender) {
            $query->where('gender', $request->gender);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $users = $query->get();
        foreach ($users as $user) {
            Mail::send([], [], function ($mail) use ($user, $request) {
                $mail->to($user->email)
                ->subject($request->subject)
                ->html($request->message);
            });
        }
        return back()->with('success', 'Emails sent successfully');
    }
}
