

@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Add referrals </h1>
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

                <h3 class="tile-title"> Add referrals </h3>

                <div class="tile-body">

                    <form action="{{ route('referrals.store') }}" method="POST"enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="created_by" class="form-control">
                        </div>
                        

                        <div class="form-group">
                            <label>Code</label>
                            <input type="text" name="code" class="form-control">
                        </div>
                    
                        <button class="btn btn-success mt-2">Create</button>
                    </form>

                </div>
            </div>
        </div>
    </div>

</main>

@endsection
