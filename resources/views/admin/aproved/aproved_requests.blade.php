


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i> Aproved Requests </h1>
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
                            <div class="col-md-12">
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

                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>TradingView</th>
                            <th>Request Date</th>
                            <th>Trial Start</th>
                            <th>Trial End</th>
                            <th>Status</th>

                            {{-- <th>Action</th> --}}
                          </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->tradingview_username }}</td>
                                    <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                    <td>{{ $user->trial_start }}</td>
                                    <td>{{ $user->trial_end }}</td>
                                    <td>{{ $user->status}}</td>
                                    <td>
                                        {{-- <form action="{{route('trial.approve',$user->id)}}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-success btn-sm">Approve</button>
                                        </form> --}}
                                        {{-- <form action="{{route('trial.approve',$user->id)}}" method="POST" style="display:inline;">
                                            @csrf

                                            <input type="number" name="days" value="14" min="1" style="width:70px">

                                            <button class="btn btn-success btn-sm">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{route('trial.reject',$user->id)}}" method="POST" style="display:inline;">
                                            @csrf
                                            <button class="btn btn-danger btn-sm">Reject</button>
                                        </form> --}}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                      </table>
                         {{ $users->links('pagination::bootstrap-5') }}

                    </div>

                  </div>
            </div>

          </main>
    @endsection
