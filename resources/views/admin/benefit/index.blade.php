


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  benefit </h1>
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
                                <form method="GET" action="{{ route('benefit.index') }}">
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
                                <a class="btn btn-primary pull-right"  href="{{ route('benefit.create') }}"> <i class="fa fa-plus"></i> Add benefit</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add benefit</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Title EN</th>
                            <th>Rate</th>
                            <th>Sort</th>
                            <th>Active</th>
                            <th width="180">Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>
                                        @if(!empty($row->image))
                                            <img src="{{ asset('public/storage/' . $row->image) }}" width="80">
                                        @endif
                                    </td>
                                    <td>{{ $row->title_en }}</td>
                                    <td>{{ $row->rate }}</td>
                                    <td>{{ $row->sort }}</td>
                                    <td>
                                        @if($row->is_active)
                                            Active
                                        @else
                                            Inactive
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('benefit.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('benefit.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">No data found</td>
                                </tr>
                            @endforelse

                        </tbody>
                      </table>

                    </div>

                  </div>
            </div>

          </main>
    @endsection
