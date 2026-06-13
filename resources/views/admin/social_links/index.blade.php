


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  Social Links </h1>
              </div>
              <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tile">
                        <div class="row">
                            <div class="col-md-6">
                                <form method="GET" action="{{ route('social-links.index') }}">
                                        <div class="from-group">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="search" name="search" value="{{ request()->input('search') }}" class="form-control" placeholder="Search">
                                                </div>
                                                <div class="col-md-4">
                                                    <button type='submit' class='btn btn-success'> {{ __('Search') }}</button>
                                                </div>
                                            </div>

                                        </div>
                                </form>
                            </div>
                            <div class="col-md-6">
                                {{-- @if (auth()->user()->hasPermissionTo('user create')) --}}
                                <a class="btn btn-primary pull-right"  href="{{ route('social-links.create') }}"> <i class="fa fa-plus"></i> Add Social Link</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add Social Link</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>

                            <th>Status</th>
                            <th>Sort</th>

                            <th>Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($socialLinks as $row )

                          <tr>

                            <td>{{ $row->id }}</td>

                            <td>{{ $row->name}}</td>
                            <td>
                                    @if($row->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                            </td>
                            <td>{{ $row->sort}}</td>

                            <td>

                                {{-- @if (auth()->user()->hasPermissionTo('user edit')) --}}
                                <a href="{{ route('social-links.edit' , $row->id) }}" class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>
                                {{-- @else
                                <a disabled class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>

                                @endif
                                @if (auth()->user()->hasPermissionTo('user delete')) --}}
                                <form action="{{ route('social-links.destroy' ,  $row->id)}}" method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button type = "submit" class=" onclick="return confirm('Are you sure?')" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>
                                {{-- @else
                                <form method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button disabled type = "submit" class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>
                                @endif --}}




                            </td>

                          </tr>
                          @endforeach

                        </tbody>
                      </table>

                    </div>

                  </div>
            </div>

          </main>
    @endsection
