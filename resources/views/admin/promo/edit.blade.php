

@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> update promo </h1>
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

                <h3 class="tile-title"> update promo </h3>

                <div class="tile-body">

                     <form action="{{ route('promo.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">General</div>
            <div class="card-body">




                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                           id="status" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">
                        Active
                    </label>
                </div>
                <div class="mb-3">
                    <label>Page</label>
                    <select name="page" class="form-control">
                        <option value="home" {{ $banner->page == 'home' ? 'selected' : '' }}>Home</option>
                        <option value="products" {{ $banner->page == 'products' ? 'selected' : '' }}>Products</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>datetime</label>

                    <input type="datetime-local" name="end_date" class="form-control" value="{{ $banner->end_date ? \Carbon\Carbon::parse($banner->end_date)->format('Y-m-d\TH:i') : '' }}">                </div>
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">Translations</div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="langTabs" role="tablist">

                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="en-tab" data-bs-toggle="tab" data-bs-target="#en-pane" type="button" role="tab">
                            English
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link " id="ar-tab" data-bs-toggle="tab" data-bs-target="#ar-pane" type="button" role="tab">
                            العربية
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="zh-tab" data-bs-toggle="tab" data-bs-target="#zh-pane" type="button" role="tab">
                            中文
                        </button>
                    </li>
                </ul>

                <div class="tab-content border border-top-0 p-4" id="langTabsContent">

                    <div class="tab-pane fade show active" id="en-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" name="title_en"
                                class="form-control @error('title_en') is-invalid @enderror"  value="{{ old('title_en', $banner->title_en) }}"
                                value="{{ old('title_en')}}">

                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                    <div class="tab-pane fade" id="ar-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                           <input type="text" name="title_ar"
                                class="form-control @error('title_ar') is-invalid @enderror"  value="{{ old('title_ar', $banner->title_ar) }}"
                                value="{{ old('title_ar') }}">

                            @error('title_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>

                    <div class="tab-pane fade" id="zh-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">标题</label>
                            <input type="text" name="title_zh"
                                class="form-control @error('title_zh') is-invalid @enderror"  value="{{ old('title_zh', $banner->title_zh) }}">

                            @error('title_zh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>


                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('promo.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

                </div>
            </div>
        </div>
    </div>

</main>

@endsection
