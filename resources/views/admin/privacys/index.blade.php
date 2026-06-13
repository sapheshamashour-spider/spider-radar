


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  Privacy Section </h1>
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
                                <form method="GET" action="{{ route('privacys.index') }}">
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
                                @if (auth()->user()->hasPermissionTo('user create'))
                                <a class="btn btn-primary pull-right"  href="{{ route('privacys.create') }}"> <i class="fa fa-plus"></i> Add privacy</a></h3>
                                @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add privacy</a></h3>

                                @endif
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Title EN</th>
                            <th>Title AR</th>
                            <th>Title ZH</th>
                            <th>Order</th>
                            <th width="220">Actions</th>

                          </tr>
                        </thead>
                        <tbody>
                             @forelse($privacys as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->title_en }}</td>
                                <td>{{ $item->title_ar }}</td>
                                <td>{{ $item->title_zh }}</td>
                                <td>{{ $item->order }}</td>

                                <td>
                                    <a href="{{ route('privacys.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                    <form action="{{ route('privacys.destroy', $item->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this item?')" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No data found</td>
                            </tr>
                        @endforelse

                        </tbody>
                      </table>
                    {{ $privacys->links() }}

                    </div>

                  </div>
            </div>

          </main>
    @endsection
