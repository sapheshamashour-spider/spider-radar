



@extends('admin.layouts.app')
@section('content')

    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update privacy </h1>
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
                  <h3 class="tile-title"> Update privacy   </h3>
                <div class="tile-body">
                    @include('admin.layouts.massage.errors')

    <form action="{{ route('privacys.update', $privacys->id) }}" method="POST"enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="card mb-4">
            <div class="card-header">General</div>
            <div class="card-body">


                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="order" class="form-control @error('order') is-invalid @enderror"
                           value="{{ old('order', $privacys->order) }}">
                    @error('order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                                value="{{ old('title_en', $privacys->title_en)}}">

                            @error('title_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">content</label>
                           <textarea name="content_en" rows="4"
                                  id="editor_en"  class="form-control @error('content_en') is-invalid @enderror">{{ old('content_en', $privacys->content_en) }}</textarea>

                            @error('content_en')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="tab-pane fade" id="ar-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">العنوان</label>
                           <input type="text" name="title_ar"
                                class="form-control @error('title_ar') is-invalid @enderror"
                                value="{{ old('title_ar', $privacys->title_ar) }}">

                            @error('title_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الوصف</label>
                          <textarea name="content_ar" rows="4"
                                 id="editor_ar"   class="form-control @error('content_ar') is-invalid @enderror">{{ old('content_ar', $privacys->content_ar) }}</textarea>

                            @error('content_ar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="tab-pane fade" id="zh-pane" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label">标题</label>
                            <input type="text" name="title_zh"
                                class="form-control @error('title_zh') is-invalid @enderror"  value="{{ old('title_zh', $privacys->title_zh) }}">

                            @error('title_zh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">描述</label>
                           <textarea name="content_zh"id="editor_zh" rows="4" class="form-control @error('content_zh') is-invalid @enderror">{{ old('content_zh', $privacys->content_zh) }}</textarea>
                            @error('content_zh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('privacys.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>

                  </div>

                </div>
            </div>
        </div>

      </main>

      <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#editor_en'));
ClassicEditor.create(document.querySelector('#editor_ar'), {
    language: 'ar'
});
ClassicEditor.create(document.querySelector('#editor_zh'), {
    language: 'zh-cn'
});
</script>
@endsection
