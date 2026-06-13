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

                    <form action="{{ route('about.update') }}" method="POST" enctype="multipart/form-data">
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
                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $about->title_en) }}">
                </div>

                <div class="form-group">
                    <label>Description (EN)</label>
                    <textarea name="description_en" class="form-control" rows="5">{{ old('description_en', $about->description_en) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Vision Title (EN)</label>
                    <input type="text" name="vision_en" class="form-control" value="{{ old('vision_en', $about->vision_en) }}">
                </div>

                <div class="form-group">
                    <label>Vision Description (EN)</label>
                    <textarea name="vision_des_en" class="form-control" rows="5">{{ old('vision_des_en', $about->vision_des_en) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Challenge Title (EN)</label>
                    <input type="text" name="challenge_en" class="form-control" value="{{ old('challenge_en', $about->challenge_en) }}">
                </div>

                <div class="form-group">
                    <label>Challenge Description (EN)</label>
                    <textarea name="challenge_des_en" class="form-control" rows="5">{{ old('challenge_des_en', $about->challenge_des_en) }}</textarea>
                </div>

            </div>

            <div id="ar" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (AR)</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $about->title_ar) }}">
                </div>

                <div class="form-group">
                    <label>Description (AR)</label>
                    <textarea name="description_ar" class="form-control" rows="5">{{ old('description_ar', $about->description_ar) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Vision Title (AR)</label>
                    <input type="text" name="vision_ar" class="form-control" value="{{ old('vision_ar', $about->vision_ar) }}">
                </div>

                <div class="form-group">
                    <label>Vision Description (AR)</label>
                    <textarea name="vision_des_ar" class="form-control" rows="5">{{ old('vision_des_ar', $about->vision_des_ar) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Challenge Title (AR)</label>
                    <input type="text" name="challenge_ar" class="form-control" value="{{ old('challenge_ar', $about->challenge_ar) }}">
                </div>

                <div class="form-group">
                    <label>Challenge Description (AR)</label>
                    <textarea name="challenge_des_ar" class="form-control" rows="5">{{ old('challenge_des_ar', $about->challenge_des_ar) }}</textarea>
                </div>
            </div>

            <div id="zh" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (ZH)</label>
                    <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh', $about->title_zh) }}">
                </div>

                <div class="form-group">
                    <label>Description (ZH)</label>
                    <textarea name="description_zh" class="form-control" rows="5">{{ old('description_zh', $about->description_zh) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Vision Title (ZH)</label>
                    <input type="text" name="vision_zh" class="form-control" value="{{ old('vision_zh', $about->vision_zh) }}">
                </div>

                <div class="form-group">
                    <label>Vision Description (ZH)</label>
                    <textarea name="vision_des_zh" class="form-control" rows="5">{{ old('vision_des_zh', $about->vision_des_zh) }}</textarea>
                </div>


                <div class="form-group">
                    <label>Challenge Title (ZH)</label>
                    <input type="text" name="challenge_zh" class="form-control" value="{{ old('challenge_zh', $about->challenge_zh) }}">
                </div>

                <div class="form-group">
                    <label>Challenge Description (ZH)</label>
                    <textarea name="challenge_des_zh" class="form-control" rows="5">{{ old('challenge_des_zh', $about->challenge_des_zh) }}</textarea>
                </div>
            </div>
        </div>

        <hr>


        <button type="submit" class="btn btn-primary">Save</button>
    </form>

                </div>
            </div>
        </div>
    </div>
</main>
@endsection
