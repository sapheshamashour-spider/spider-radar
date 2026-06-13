


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  Referrals </h1>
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
                                
                            </div>
                            <div class="col-md-6">
                                {{-- @if (auth()->user()->hasPermissionTo('user create')) --}}
                                <a class="btn btn-primary pull-right"  href="{{ route('referrals.create') }}"> <i class="fa fa-plus"></i> Add referral</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add referral</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Code</th>
                            <th>Link</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th>Actions</th>

                          </tr>
                        </thead>
                        <tbody>
                              @foreach($referrals as $ref)
                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $ref->code }}</td>
                        
                                    <td>
                                        <input type="text" value="{{ url('/signup?ref='.$ref->code) }}" readonly class="form-control">
                                    </td>
                        
                                    <td>{{ $ref->created_by }}</td>
                                    <td>{{ $ref->status }}</td>
                        
                                    <td>
                                        <a href="{{ route('referrals.edit',$ref->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        
                                        <form action="{{ route('referrals.destroy',$ref->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach

                        </tbody>
                      </table>
                    {{ $referrals->links() }}

                    </div>

                  </div>
            </div>

          </main>
    @endsection
