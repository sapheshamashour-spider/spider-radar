@extends('admin.layouts.app')
@section('content')
    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update Permission </h1>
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
                  <h3 class="tile-title"> Update Permission   </h3>
                  <div class="tile-body">
                    @include('admin.layouts.massage.errors')
                    <form  action="{{ route('permission.update', $permission->id) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')

                      <div class="form-group">
                        <label class="control-label">  Name </label>

                        <input class="form-control" name="name" type="text" placeholder="Add Name Permission" value="{{ old('name', $permission->name) }}">
                        @error('name')
                        <span class="text-danger">{{$message}}</span>
                        @enderror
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
