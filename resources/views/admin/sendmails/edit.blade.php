@extends('admin.layouts.app')

@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-pencil"></i> Update Content Mail</h1>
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

                    <form action="{{ route('sendmails.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf


                                <div class="form-group">
                                    <label>Value Trial</label>
                                    <input type="text" name="value_trial" class="form-control" value="{{ old('value_trial', $sendmails->value_trial) }}">
                                </div>

                                <div class="form-group">
                                    <label>Reject Content </label>
                                    <textarea id="editor_zh"  name="reject" class="form-control" rows="5">{{ old('reject', $sendmails->reject) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label>Approve Content</label>
                                    <textarea id="editor_en"  name="approve" class="form-control" rows="5">{{ old('approve', $sendmails->approve) }}</textarea>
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
