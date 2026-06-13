


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-message"></i>  Messages Contact Us </h1>
              </div>
              <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-message fa-lg"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tile">
                        <div class="row">
                            <div class="col-md-6">
                                <form method="GET" action="{{ route('messages.index') }}">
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

                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th width="220">Actions</th>

                          </tr>
                        </thead>
                        <tbody>
                             @forelse($messages as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->message }}</td>

                                <td>

                                    <form action="{{ route('messages.destroy', $item->id) }}" method="POST" style="display:inline-block">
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
                    {{ $messages->links() }}

                    </div>

                  </div>
            </div>

          </main>
    @endsection
