@extends('admin.layouts.app')

@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-pencil"></i> Update settings</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="tile-body">

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin-bottom: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('site_settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf


                        <div class="row pt-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Main Title </label>
                                    <input type="text" name="site_name" class="form-control"
                                           value="{{ old('site_name', $settings->site_name ?? '') }}">
                                </div>
                            </div>
                            <div class="col-md-12 pt-3">
                                    <label>Favicon </label>

                                <input type="hidden" name="old_favicon" value="{{ old('old_favicon', $settings->favicon ?? '') }}">

                                @if(!empty($settings->favicon))
                                    <img src="{{ asset('public/storage/' . $settings->favicon) }}" width="100">
                                @endif

                                <input type="file" name="favicon">

                            </div>
                            <div class="col-md-12 pt-3">
                                    <label>Logo </label>

                                <input type="hidden" name="old_logo" value="{{ old('old_logo', $settings->logo ?? '') }}">

                                @if(!empty($settings->logo))
                                    <img src="{{ asset('public/storage/' . $settings->logo) }}" width="100">
                                @endif

                                <input type="file" name="logo">
                                <button type="submit" class="btn btn-primary">Save</button>

                            </div>


                    </form>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
