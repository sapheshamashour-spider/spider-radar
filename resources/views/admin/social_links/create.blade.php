

@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Add Social Links </h1>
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

                <h3 class="tile-title"> Add Social Links </h3>

                <div class="tile-body">

                    <form action="{{ route('social-links.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                        </div>

                        <div class="form-group">
                            <label>Icon Class</label>
                            <input type="text" name="icon" class="form-control" value="{{ old('icon') }}" placeholder="fa fa-facebook">
                        </div>

                        <div class="form-group">
                            <label>URL</label>
                            <input type="url" name="url" class="form-control" value="{{ old('url') }}">
                        </div>

                        <div class="form-group">
                            <label>Sort</label>
                            <input type="number" name="sort" class="form-control" value="{{ old('sort', 0) }}">
                        </div>

                        <div class="form-group">
                            <label>
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
                                Active
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</main>

@endsection
