


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  partners</h1>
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
                                <form method="GET" action="{{ route('partner.index') }}">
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
                                <a class="btn btn-primary pull-right"  href="{{ route('partner.create') }}"> <i class="fa fa-plus"></i> Add partner</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add partner</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Image</th>

                            <th>Name</th>
                            <th>url</th>
                            <th>Sort</th>

                            <th>Status</th>
                            <th>Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($partners as $row )
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($row->image)
                                            <img src="{{ asset('public/storage/' . $row->image) }}" width="80">
                                        @endif
                                    </td>
                                    <td>{{ $row->name }}</td>
                                    <td>{{ $row->url }}</td>
                                    <td>{{ $row->sort }}</td>
                                    <td>{{ $row->status ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                        <a href="{{ route('partner.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('partner.destroy', $row->id) }}" method="POST" style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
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
