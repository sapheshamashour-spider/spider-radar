

@extends('admin.layouts.app')
@section('content')
    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update Role </h1>
          </div>
          <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
          </ul>
        </div>
        <div class="row">
            @if ($errors->any())
            <ul class="mt-3 list-none list-inside text-sm text-red-400">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif
            <div class="col-md-12">
                <div class="tile">
                  <h3 class="tile-title"> Update Role   </h3>
                  <div class="tile-body">
                    @include('admin.layouts.massage.errors')
                    <form  action="{{ route('role.update', $role->id) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')

                      <div class="form-group">
                        <label class="control-label">  Name </label>

                        <input class="form-control" name="name" type="text" placeholder="Add Name Permission" value="{{ old('name', $role->name) }}">
                        @error('name')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
                      </div>
                      <div class="py-2">
                        <h3 class="inline-block text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight dark:text-slate-200 py-4 block sm:inline-block flex">Permissions</h3>
                        <div class="grid grid-cols-4 gap-4">
                            @forelse ($permissions as $permission)
                            <div class="col-span-4 sm:col-span-2 md:col-span-1">
                                <label class="form-check-label">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" {{ in_array($permission->id, $roleHasPermissions) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    {{ $permission->name }}
                                </label>
                            </div>
                            @empty
                            ----
                            @endforelse
                        </div>
                    </div>


                      <div class="tile-footer">
                        <button type="submit" class="btn btn-primary btn-md"> <i class="fa fa-plus"></i> Update </button>
                      </div>
                    </form>
                  </div>

                </div>
            </div>
        </div>

    </main>
@endsection
