<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
         $this->middleware('can:permission list', ['only' => ['index','show']]);
         $this->middleware('can:permission create', ['only' => ['create','store']]);
         $this->middleware('can:permission edit', ['only' => ['edit','update']]);
         $this->middleware('can:permission delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $permissions = Permission::latest()->paginate(10);
        return view('admin.permission.index',compact('permissions'))->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.permission.create');
    }


    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255|unique:'.config('permission.table_names.permissions', 'permissions').',name',]);
        Permission::create(['name' => $request->name , 'guard_name'=> 'web' ]);
        return redirect()->route('permission.index')->with('message','Permission created successfully.');
    }

    public function show(Permission $permission)
    {
        return view('admin.permission.show',compact('permission'));
    }


    public function edit(Permission $permission)
    {
        return view('admin.permission.edit',compact('permission'));
    }


    public function update(Request $request, Permission $permission)
    {
        $request->validate(['name' => 'required|string|max:255|unique:'.config('permission.table_names.permissions', 'permissions').',name,'.$permission->id,]);

        $permission->update(['name' => $request->name , 'guard_name'=> 'web' ]);

        return redirect()->route('permission.index')->with('message','Permission updated successfully.');
    }


    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('permission.index')->with('message','Permission deleted successfully');
    }
}
