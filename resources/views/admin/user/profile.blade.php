



@extends('admin.layouts.app')
@section('content')

    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update User </h1>
          </div>
          <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
          </ul>
        </div>
        <div class="row">
            @if ($errors->any())
            <ul class="mt-3 list-none list-inside text-sm text-red-400">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif
            <div class="col-md-12">
                <div class="tile">
                  <h3 class="tile-title"> Update User   </h3>

         <div class="tile-body">
                    @include('admin.layouts.massage.errors')


                    <form action="{{ route('admin.profile.password.store') }}" method="POST"enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @elseif (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="form-group position-relative mb-3">
                                <label>Old Password</label>
                                <input name="old_password" type="password"
                                    class="form-control password-input @error('old_password') is-invalid @enderror"
                                    placeholder="Old Password">

                                <span class="toggle-password"><i class="fa fa-eye"></i></span>
                                @error('old_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="form-group position-relative mb-3">
                                <label>New Password</label>
                                <input name="new_password" type="password"
                                    class="form-control password-input"
                                    placeholder="New Password">

                                <span class="toggle-password"><i class="fa fa-eye"></i></span>
                            </div>


                            <div class="form-group position-relative mb-3">
                                <label>Confirm Password</label>
                                <input name="new_password_confirmation" type="password"
                                    class="form-control password-input"
                                    placeholder="Confirm Password">

                                <span class="toggle-password"><i class="fa fa-eye"></i></span>
                            </div>


                        </div>



                        </div>

                        <div class="card-footer">
                            <button class="btn btn-success">Submit</button>
                        </div>

                    </form>
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
        </div>

                  </div>
                </div>
            </div>
        </div>

    </main>

    <script>
        document.querySelectorAll('.toggle-password').forEach(icon => {
            icon.addEventListener('click', function () {
                let input = this.previousElementSibling;

                if (input.type === "password") {
                    input.type = "text";
                    this.textContent = "🙈";
                } else {
                    input.type = "password";
                    this.textContent = "👁";
                }
            });
        });
    </script>
@endsection
