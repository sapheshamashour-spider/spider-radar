@extends('admin.layouts.app')

@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-pencil"></i> Update Hero</h1>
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

                    <form action="{{ route('hero.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <ul class="nav nav-tabs" id="heroLangTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#enTab">English</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#arTab">العربية</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#zhTab">中文</a>
                            </li>
                        </ul>

                        <div class="tab-content pt-3">

                            <div class="tab-pane fade show active" id="enTab">
                                <div class="form-group">
                                    <label>Main Title (EN)</label>
                                    <input type="text" name="title_en" class="form-control"
                                           value="{{ old('title_en', $hero->title_en ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Highlight Text (EN)</label>
                                    <input type="text" name="highlight_text_en" class="form-control"
                                           value="{{ old('highlight_text_en', $hero->highlight_text_en ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Description (EN)</label>
                                    <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', $hero->description_en ?? '') }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Description (EN)</label>
                                    <textarea name="des_en" class="form-control" rows="4">{{ old('des_en', $hero->des_en ?? '') }}</textarea>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="arTab">
                                <div class="form-group">
                                    <label>Main Title (AR)</label>
                                    <input type="text" name="title_ar" class="form-control"
                                           value="{{ old('title_ar', $hero->title_ar ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Highlight Text (AR)</label>
                                    <input type="text" name="highlight_text_ar" class="form-control"
                                           value="{{ old('highlight_text_ar', $hero->highlight_text_ar ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Description (AR)</label>
                                    <textarea name="description_ar" class="form-control" rows="4">{{ old('description_ar', $hero->description_ar ?? '') }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Description (AR)</label>
                                    <textarea name="des_ar" class="form-control" rows="4">{{ old('des_ar', $hero->des_ar ?? '') }}</textarea>
                                </div>

                            </div>

                            <div class="tab-pane fade" id="zhTab">
                                <div class="form-group">
                                    <label>Main Title (ZH)</label>
                                    <input type="text" name="title_zh" class="form-control"
                                           value="{{ old('title_zh', $hero->title_zh ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Highlight Text (ZH)</label>
                                    <input type="text" name="highlight_text_zh" class="form-control"
                                           value="{{ old('highlight_text_zh', $hero->highlight_text_zh ?? '') }}">
                                </div>

                                <div class="form-group">
                                    <label>Description (ZH)</label>
                                    <textarea name="description_zh" class="form-control" rows="4">{{ old('description_zh', $hero->description_zh ?? '') }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Description (ZH)</label>
                                    <textarea name="des_zh" class="form-control" rows="4">{{ old('des_zh', $hero->des_zh ?? '') }}</textarea>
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
@endsection
