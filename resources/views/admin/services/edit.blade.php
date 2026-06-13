



@extends('admin.layouts.app')
@section('content')

    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update service </h1>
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
                  <h3 class="tile-title"> Update service   </h3>
                <div class="tile-body">
                    @include('admin.layouts.massage.errors')

    <form action="{{ route('service.update', $service->id) }}" method="POST"enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">General</div>
            <div class="card-body">
                <div class="mb-3">
                      <label class="form-label">Icon</label>
                        <input type="hidden" name="old_icon" value="{{ old('old_icon', $service->icon ?? '') }}">

                            @if(!empty($service->icon))
                                <img src="{{ asset('public/storage/' . $service->icon) }}" width="100">
                            @endif

                            <input type="file" name="icon">
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $service->sort_order) }}">
                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input type="hidden" name="status" value="0">
                    <input class="form-check-input" type="checkbox" name="status" value="1"
                           id="status" {{ old('status', $service->status) ? 'checked' : '' }}>
                    <label class="form-check-label" for="status">
                        Active
                    </label>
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
                                class="form-control @error('title_en') is-invalid @enderror"
                                value="{{ old('title_en', $service->title_en)}}">

                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                           <textarea name="description_en" rows="4"
                                    class="form-control @error('description_en') is-invalid @enderror">{{ old('description_en', $service->description_en) }}</textarea>

                            @error('description_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="tab-pane fade" id="ar-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                           <input type="text" name="title_ar"
                                class="form-control @error('title_ar') is-invalid @enderror"
                                value="{{ old('title_ar', $service->title_ar) }}">

                            @error('title_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                          <textarea name="description_ar" rows="4"
                                    class="form-control @error('description_ar') is-invalid @enderror">{{ old('description_ar', $service->description_ar) }}</textarea>

                            @error('description_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="tab-pane fade" id="zh-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">标题</label>
                            <input type="text" name="title_zh"
                                class="form-control @error('title_zh') is-invalid @enderror"  value="{{ old('title_zh', $service->title_zh) }}">

                            @error('title_zh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">描述</label>
                           <textarea name="description_zh" rows="4" class="form-control @error('description_zh') is-invalid @enderror">{{ old('description_zh', $service->description_zh) }}</textarea>
                            @error('description_zh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('service.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

                  </div>

                </div>
            </div>
        </div>

      </main>
@endsection
