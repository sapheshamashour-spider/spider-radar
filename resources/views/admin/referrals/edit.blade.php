



@extends('admin.layouts.app')
@section('content')

    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update referral </h1>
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
                  <h3 class="tile-title"> Update referral   </h3>
                <div class="tile-body">
                    @include('admin.layouts.massage.errors')

    
<form method="POST" action="{{ route('referrals.update',$referral->id) }}">
    @csrf
    @method('PUT')
 <div class="form-group">
        <label>Name</label>
        <input type="text" name="created_by" value="{{ $referral->created_by }}" class="form-control">
    </div>
    <div class="form-group">
        <label>Code</label>
        <input type="text" name="code" value="{{ $referral->code }}" class="form-control">
    </div>

    <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="active" {{ $referral->status=='active'?'selected':'' }}>Active</option>
            <option value="inactive" {{ $referral->status=='inactive'?'selected':'' }}>Inactive</option>
        </select>
    </div>

    <button class="btn btn-primary mt-2">Update</button>
</form>
                  </div>

                </div>
            </div>
        </div>

      </main>
@endsection
