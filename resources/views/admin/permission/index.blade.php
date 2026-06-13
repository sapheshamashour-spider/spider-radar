@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-dashboard"></i> Permissions </h1>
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
                                <h3 class="tile-title"> </h3>
                            </div>
                            <div class="col-md-6">
                                {{-- @if (auth()->user()->hasPermissionTo('permission create')) --}}
                                <a class="btn btn-primary pull-right"  href="{{ route('permission.create') }}"> <i class="fa fa-plus"></i> Add Permission</a></h3>
                                {{-- @else
                                <a class="btn btn-primary pull-right" disabled > <i class="fa fa-plus"></i> Add Permission</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                          <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $row )

                          <tr>

                            <td>{{ $row->id }}</td>

                            <td>{{ $row->name}}</td>

                            <td>
                                @if (auth()->user()->hasPermissionTo('permission edit'))
                                <a href="{{ route('permission.edit' , $row->id) }}" class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>
                                @else
                                <a  disabled class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>

                                @endif

                                @if (auth()->user()->hasPermissionTo('permission delete'))
                                <form action="{{ route('permission.destroy' ,  $row->id)}}" method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button type = "submit" onclick="return confirm('Delete this item?')"  class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>
                                @else
                                <form method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button disabled type = "submit" class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
                                </form>

                                @endif




                            </td>

                          </tr>
                          @endforeach

                        </tbody>
                      </table>
                    <div class="d-flex custom-pagination">
                        {{ $permissions->links('pagination::bootstrap-5') }}
                    </div>
                    </div>

                  </div>
            </div>

          </main>
    @endsection
