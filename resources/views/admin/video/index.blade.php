

@extends('admin.layouts.app')

@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-pencil"></i> Update video</h1>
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

                    <form action="{{ route('video.update') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Video Title</label>
                            <input type="text" name="title" class="form-control"
                                value="{{ old('title', $video->title ?? '') }}">
                        </div>

                        <div class="form-group">
                            <label>Video URL</label>
                            <input type="url" name="video_url" class="form-control"
                                value="{{ old('video_url', $video->video_url ?? '') }}"
                                placeholder="https://youtube.com/...">
                        </div>

                        <button class="btn btn-primary mt-2">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
