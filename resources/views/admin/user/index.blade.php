


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i> Users </h1>
              </div>
              <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tile">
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
                                        <option value="hold"  {{ request('status') == 'hold' ? 'selected' : '' }}>Hold</option>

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
                            @if(request()->hasAny(['name','email','country','gender','status']))
                                <button class="btn btn-success mb-3" onclick="openEmailModal()">
                                    Send Email To Filtered Users
                                </button>
                            @endif
                            <div id="emailModal" class="custom-modal">
                                <div class="modal-box">
                            
                                    <span class="close-btn" onclick="closeEmailModal()">×</span>
                            
                                    <h4>Send Email</h4>
                            
                                    <form method="POST" action="{{ route('send.filtered.email') }}">
                                        @csrf
                            
                                        {{-- نخزن الفلاتر --}}
                                        <input type="hidden" name="name" value="{{ request('name') }}">
                                        <input type="hidden" name="email" value="{{ request('email') }}">
                                        <input type="hidden" name="country" value="{{ request('country') }}">
                                        
                                        <input type="hidden" name="gender" value="{{ request('gender') }}">
                                        <input type="hidden" name="status" value="{{ request('status') }}">
                            
                                        <input type="text" name="subject" class="form-control mb-2" placeholder="Subject">
                            
                                        <textarea name="message"id="editor_en"  class="form-control" rows="5" placeholder="Message"></textarea>
                            
                                        <button type="submit" class="btn btn-primary mt-2">Send</button>
                                    </form>
                            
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
                            <th>Trial Start</th>
                            <th>Trial End</th>
                            <th>Request Date</th>
                            <th>Trading View Username</th>
                            <th>Referrer</th>
                            <th>Status</th>
                            <th>Action</th>

                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $row )

                          <tr>

                            <td>{{ $row->id }}</td>

                            <td>{{ $row->name}}</td>
                            <td>{{ $row->email}}</td>

                            <td>{{ $row->country}}</td>

                            <td>{{ $row->gender}}</td>


                            <td>{{ $row->trial_start }}</td>
                            <td>{{ $row->trial_end }}</td>
                            <td>{{ $row->created_at->format('Y-m-d') }}</td>
                            <td>{{ $row->tradingview_username}}</td>
                            <td>{{ $row->referred_by  ?? '—' }}</td>
                            <td>{{ $row->status}}</td>

                           
                            <td>
                                {{-- @if (auth()->user()->hasPermissionTo('user edit')) --}}
                                <a href="{{ route('user.edit' , $row->id) }}" class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>
                                {{-- @else
                                <a disabled class="btn btn-warning btn-sm"  type="button"> <i class="fa fa-pencil"></i>  Edit </a>

                                @endif
                                @if (auth()->user()->hasPermissionTo('user delete')) --}}
                                <form action="{{ route('user.destroy' ,  $row->id)}}" method="post" style="display: inline-block" >
                                    @csrf
                                    @method('delete')
                                    <button type = "submit" onclick="return confirm('Delete this item?')"  class=" btn btn-danger btn-sm"> <i class="fa fa-trash"></i> Delete </button>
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
                      {{ $users->appends(request()->query())->links('pagination::bootstrap-5') }}

                    </div>

                  </div>
            </div>

          </main>
                   <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

          <script>
            function openEmailModal() {
                document.getElementById('emailModal').style.display = 'flex';
            }

            function closeEmailModal() {
                document.getElementById('emailModal').style.display = 'none';
            }
ClassicEditor.create(document.querySelector('#editor_en'));
ClassicEditor.create(document.querySelector('#editor_ar'), {
    language: 'ar'
});
ClassicEditor.create(document.querySelector('#editor_zh'), {
    language: 'zh-cn'
});
          </script>
    @endsection
