



@extends('admin.layouts.app')
@section('content')

    <main class="app-content">
        <div class="app-title">
          <div>
            <h1><i class="fa fa-dashboard"></i> Update partner </h1>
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
                  <h3 class="tile-title"> Update partner   </h3>
                <div class="tile-body">
                    @include('admin.layouts.massage.errors')
                <form action="{{ route('partner.update', $partner->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="old_image" value="{{ old('old_image', $partner->image) }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $partner->name) }}"
                                >
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="url" class="form-label">URL</label>
                                <input
                                    type="text"
                                    name="url"
                                    id="url"
                                    class="form-control @error('url') is-invalid @enderror"
                                    value="{{ old('url', $partner->url) }}"
                                >
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sort" class="form-label">Sort</label>
                                <input
                                    type="number"
                                    name="sort"
                                    id="sort"
                                    class="form-control @error('sort') is-invalid @enderror"
                                    value="{{ old('sort', $partner->sort) }}"
                                >
                                @error('sort')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select
                                    name="status"
                                    id="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                >
                                    <option value="1" {{ old('status', $partner->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $partner->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Current Image</label>
                                <div>
                                    @if(!empty($partner->image))
                                        <img src="{{ asset('public/storage/' . $partner->image) }}" alt="partner-image" width="120" style="border:1px solid #ddd; padding:5px; border-radius:8px;">
                                    @else
                                        <p class="text-muted mb-0">No image uploaded</p>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="image" class="form-label">Change Image</label>
                                <input
                                    type="file"
                                    name="image"
                                    id="image"
                                    class="form-control @error('image') is-invalid @enderror"
                                >
                                @error('image')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="{{ route('partner.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </div>

                </form>

                  </div>

                </div>
            </div>
        </div>

      </main>
@endsection
