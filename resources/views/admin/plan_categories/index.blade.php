


@extends('admin.layouts.app')
@section('content')


        <!-- Content Header (Page header) -->
        <main class="app-content">
            <div class="app-title">
              <div>
                <h1><i class="fa fa-users"></i>  plan category </h1>
              </div>
              <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
              </ul>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="tile">
                        <div class="row">
                            <div class="col-md-6">
                                <form method="GET" action="{{ route('plan-category.index') }}">
                                        <div class="from-group">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <input type="search" name="search" value="{{ request()->input('search') }}" class="form-control" placeholder="Search">
                                                </div>
                                                <div class="col-md-4">
                                                    <button type='submit' class='btn btn-success'> {{ __('Search') }}</button>
                                                </div>
                                            </div>

                                        </div>
                                </form>
                            </div>
                            <div class="col-md-6">
                                {{-- @if (auth()->user()->hasPermissionTo('user create')) --}}
                                <a class="btn btn-primary pull-right"  href="{{ route('plan-category.create') }}"> <i class="fa fa-plus"></i> Add plan category</a></h3>
                                {{-- @else
                                <a disabled class="btn btn-primary pull-right" > <i class="fa fa-plus"></i> Add plan category</a></h3>

                                @endif --}}
                            </div>
                        </div>
                      <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sort</th>
                                <th>Title EN</th>
                                <th>Status</th>
                                <th>Color</th>
                                <th>Image</th>

                                <th>Icon</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $row)
                                <tr>
                                    <td>{{ $row->sort }}</td>
                                    <td>{{ $row->title_en }}</td>
                                <td>
                                    @if($row->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>                                    <td> <span style="width:30px; background:{{ $row->color}}"> color</span></td>


                                     <td>
                                        @if(!empty($row->image))
                                            <img src="{{ asset('public/storage/' . $row->image) }}" width="50">
                                        @endif
                                    </td>
                                    <td>
                                        @if(!empty($row->icon))
                                            <img src="{{ asset('public/storage/' . $row->icon) }}" width="50">
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('plan-category.edit', $row->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('plan-category.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">No data found</td>
                                </tr>
                            @endforelse

                        </tbody>
                      </table>

                    </div>

                  </div>
            </div>
<div class="row">
        <div class="tile">

    <div class="col-md-12">

 <div class="app-title">
              <div>
                <h1>Header  plan category </h1>
              </div>
            </div>

        <form action="{{ route('header_product.update') }}" method="POST" enctype="multipart/form-data">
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
                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $headers->title_en) }}">
                </div>
                <div class="form-group">
                    <label>Description (EN)</label>
                    <textarea name="des_en" class="form-control" rows="5">{{ old('des_en', $headers->des_en) }}</textarea>
                </div>
            </div>
            <div id="ar" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (AR)</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $headers->title_ar) }}">
                </div>

                <div class="form-group">
                    <label>Description (AR)</label>
                    <textarea name="des_ar" class="form-control" rows="5">{{ old('des_ar', $headers->des_ar) }}</textarea>
                </div>
            </div>
            <div id="zh" class="tab-pane fade">
                <div class="form-group">
                    <label>Title (ZH)</label>
                    <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh', $headers->title_zh) }}">
                </div>
                <div class="form-group">
                    <label>Description (ZH)</label>
                    <textarea name="des_zh" class="form-control" rows="5">{{ old('des_zh', $headers->des_zh) }}</textarea>
                </div>
            </div>
        </div>

        <hr>


        <button type="submit" class="btn btn-primary">Save</button>
    </form>
        </div>

    </div>
</div>
          </main>
    @endsection
