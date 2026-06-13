@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Update Learning</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item">Learning</li>
            <li class="breadcrumb-item active">Update Learning</li>
        </ul>
    </div>

    <div class="row">
        @if ($errors->any())
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="col-md-12">
            <div class="tile">
                <h3 class="tile-title">Update Learning</h3>

                <div class="tile-body">
                    @include('admin.layouts.massage.errors')

                    <form action="{{ route('learnings.update', $learnings->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="plan_category_id" class="form-control">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('plan_category_id', $learnings->plan_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->title_en }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Sort</label>
                                    <input type="number" name="sort" class="form-control" value="{{ old('sort', $learnings->sort ?? 0) }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ old('status', $learnings->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $learnings->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Video Url</label>
                                    <input type="text" name="video_url" class="form-control" value="{{ old('video_url',$learnings->video_url) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>video time</label>
                                    <input type="number" name="video_time" class="form-control" value="{{ old('video_time',$learnings->video_time) }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>lesson</label>
                                    <input type="number" name="lesson" class="form-control" value="{{ old('lesson',$learnings->lesson) }}">
                                </div>
                            </div>
                        </div>


                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#en" role="tab">English</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#ar" role="tab">العربية</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#zh" role="tab">中文</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            {{-- EN --}}
                            <div id="en" class="tab-pane fade show active" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (EN)</label>
                                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $learnings->title_en) }}">
                                </div>

                                <div class="form-group">
                                    <label>Discription (EN)</label>
                                    <textarea type="text" name="des_en" class="form-control">{{ old('des_en',$learnings->des_en) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Article (EN)</label>
                                    <textarea type="text" name="article_en"  id="editor_en" class="form-control">{{ old('article_en',$learnings->article_en) }}</textarea>
                                </div>

                            </div>

                            {{-- AR --}}
                            <div id="ar" class="tab-pane fade" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (AR)</label>
                                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $learnings->title_ar) }}">
                                </div>
                                <div class="form-group">
                                    <label>Discription (AR)</label>
                                    <textarea type="text" name="des_ar" class="form-control">{{ old('des_ar',$learnings->des_ar) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Article (AR)</label>
                                    <textarea type="text" name="article_ar"  id="editor_ar" class="form-control">{{ old('article_ar',$learnings->article_ar) }}</textarea>
                                </div>

                            </div>

                            {{-- ZH --}}
                            <div id="zh" class="tab-pane fade" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (ZH)</label>
                                    <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh', $learnings->title_zh) }}">
                                </div>
                                <div class="form-group">
                                    <label>Discription (ZH)</label>
                                    <textarea type="text" name="des_zh" class="form-control">{{ old('des_zh',$learnings->des_zh) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Article (ZH)</label>
                                    <textarea type="text" name="article_zh"  id="editor_zh" class="form-control">{{ old('article_zh',$learnings->article_zh) }}</textarea>
                                </div>

                            </div>
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('learnings.index') }}" class="btn btn-secondary">Back</a>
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
