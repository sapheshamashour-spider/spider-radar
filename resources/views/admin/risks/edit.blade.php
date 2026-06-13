@extends('admin.layouts.app')

@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-pencil"></i> Update Risk</h1>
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

                    <form action="{{ route('risk.update') }}" method="POST" enctype="multipart/form-data">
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
                    <label>Content (EN)</label>
                    <textarea name="value_en" class="form-control" id="editor_en" rows="15">{{ old('value_en', $risk->value_en) }}</textarea>
                </div>

            </div>

            <div id="ar" class="tab-pane fade">


                <div class="form-group">
                    <label>Content (AR)</label>
                    <textarea name="value_ar" class="form-control" id="editor_ar" rows="15">{{ old('value_ar', $risk->value_ar) }}</textarea>
                </div>

            </div>

            <div id="zh" class="tab-pane fade">


                <div class="form-group">
                    <label>Content (ZH)</label>
                    <textarea name="value_zh" class="form-control" id="editor_zh" rows="15">{{ old('value_zh', $risk->value_zh) }}</textarea>
                </div>

            </div>
        </div>


        <button type="submit" class="btn btn-primary">Save</button>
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
