


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i> Admins </h1>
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
                            <div class="col-md-9">
                                 <form method="GET" action="{{ url()->current() }}" class="mb-3">
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">

                                    <input class="form-control"  type="text" name="name" placeholder="Name" value="{{ request('name') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <input class="form-control"  type="text" name="email" placeholder="Email" value="{{ request('email') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                         <input type="text" id="country" name="country" class="form-control" placeholder="All Countries">

                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">

                                    <select name="gender"class="form-control">
                                        <option value="">Gender</option>
                                        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <select name="status" class="form-control">
                                        <option value="">Status</option>
                                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive"  {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        <option value="expire"  {{ request('status') == 'expire' ? 'selected' : '' }}>Expire</option>
                                        <option value="waiting"  {{ request('status') == 'waiting' ? 'selected' : '' }}>Waiting</option>
                                    </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                    <button type="submit"class="btn btn-primary btn-md">Filter</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                            </div>
                            <div class="col-md-3">
                                {{-- @if (auth()->user()->hasPermissionTo('user create')) --}}
                                <a class="btn btn-primary pull-right"  href="{{ route('user.create') }}"> <i class="fa fa-plus"></i> Add User</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add User</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Country</th>
                            <th>Gender</th>
                            {{-- <th>Status</th> --}}
                            <th>Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($admins as $row )

                          <tr>

                            <td>{{ $row->id }}</td>

                            <td>{{ $row->name}}</td>
                            <td>{{ $row->email}}</td>

                            <td>{{ $row->country}}</td>

                            <td>{{ $row->gender}}</td>


                            {{-- <td>
                                <form action="{{ route('user.status',$row->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm {{ $row->status == 'inactive' ? 'btn-warning' : 'btn-success' }}">{{ $row->status }}</button>
                                </form>
                            </td> --}}
                            <td>
                                {{-- @if (auth()->user()->hasPermissionTo('user edit')) --}}
                                <a href="{{ route('user.edit' , $row->id) }}" class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>
                                {{-- @else
                                <a disabled class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>

                                @endif --}}
                                {{-- @if (auth()->user()->hasPermissionTo('user delete')) --}}
                                <form action="{{ route('user.destroy' ,  $row->id)}}" method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button type = "submit" onclick="return confirm('Delete this item?')"  class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>
                                {{-- @else
                                <form method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button disabled type = "submit"  onclick="return confirm('Delete this item?')"  class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>
                                @endif --}}




                            </td>

                          </tr>
                          @endforeach

                        </tbody>
                      </table>
                                              {{ $admins->links('pagination::bootstrap-5') }}

                    </div>

                  </div>
            </div>

          </main>
    @endsection
