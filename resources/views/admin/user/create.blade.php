

@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Add Account Manager </h1>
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

                <h3 class="tile-title"> Add User </h3>

                <div class="tile-body">

                    <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label"> Username</label>
                                    <input class="form-control" type="text" name="name" value="{{ old('name') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label"> Email</label>
                                    <input class="form-control" type="email" name="email" value="{{ old('email') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                            <div class="form-group position-relative mb-3">
                                    <label class="control-label">Password</label>
                                    <input class="form-control password-input" type="password" name="password">
                                    <span class="toggle-password"><i class="fa fa-eye"></i></span>

                                </div>
                            </div>

                            <div class="col-md-6">
                            <div class="form-group position-relative mb-3">
                                    <label class="control-label">Password Confirmation</label>
                                    <input class="form-control password-input" type="password" name="password_confirmation">
                                    <span class="toggle-password"><i class="fa fa-eye"></i></span>

                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Gender</label>
                                    <select name="gender" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Account Type</label>
                                    <select name="account_type" class="form-control">
                                        <option value="">Select</option>
                                        <option value="Admin" {{ old('account_type') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="User" {{ old('account_type') == 'User' ? 'selected' : '' }}>User</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Date Of Birth</label>
                                    <input class="form-control" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label">Trading View Username</label>
                                    <input class="form-control" type="text" name="tradingview_username" value="{{ old('tradingview_username') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="country" style="width: 100%" class="control-label">{{ __('Country') }}</label>
                                        <input type="text" id="country" name="country" class="form-control" placeholder="All Countries">


                                </div>
                            </div>
                           
                        </div>

                        <div class="form-group">
                            <h3 class="inline-block text-xl sm:text-2xl font-extrabold py-4">Roles</h3>

                            <div class="grid grid-cols-4 gap-4">
                                @forelse ($roles as $role)

                                <div class="col-span-4 sm:col-span-2 md:col-span-1">
                                    <label class="form-check-label">

                                        <input
                                            type="checkbox"
                                            name="roles[]"
                                            value="{{ $role->name }}"
                                            {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}
                                        >

                                        {{ $role->name }}

                                    </label>
                                </div>

                                @empty
                                ----
                                @endforelse
                            </div>

                        </div>

                        <div class="form-group">
                            <button type='submit' class="btn btn-primary btn-md">
                                Create
                            </button>
                        </div>

                    </form>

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
