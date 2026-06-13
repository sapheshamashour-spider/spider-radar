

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

                     <form action="{{ route('benefit.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#en">English</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#ar">العربية</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#zh">中文</a>
            </li>
        </ul>

        <div class="tab-content">
            <div id="en" class="tab-pane fade show active">
                <div class="form-group">
                    <label>Title (EN)</label>
                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en') }}">
                </div>

                <div class="form-group">
                    <label>Rate Text (EN)</label>
                    <input type="text" name="rate_text_en" class="form-control" value="{{ old('rate_text_en') }}">
                </div>
            </div>

            <div id="ar" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (AR)</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar') }}">
                </div>

                <div class="form-group">
                    <label>Rate Text (AR)</label>
                    <input type="text" name="rate_text_ar" class="form-control" value="{{ old('rate_text_ar') }}">
                </div>
            </div>

            <div id="zh" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (ZH)</label>
                    <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh') }}">
                </div>

                <div class="form-group">
                    <label>Rate Text (ZH)</label>
                    <input type="text" name="rate_text_zh" class="form-control" value="{{ old('rate_text_zh') }}">
                </div>
            </div>
        </div>

        <hr>

        <div class="form-group">
            <label>Rate</label>
            <input type="text" name="rate" class="form-control" value="{{ old('rate') }}" placeholder="15%">
        </div>

        <div class="form-group">
            <label>Sort</label>
            <input type="number" name="sort" class="form-control" value="{{ old('sort', 0) }}">
        </div>

        <div class="form-group">
            <label>Active Item</label>
            <select name="is_active" class="form-control">
                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>No</option>
                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('benefit.index') }}" class="btn btn-secondary">Back</a>
    </form>

                </div>
            </div>
        </div>
    </div>

</main>

@endsection
