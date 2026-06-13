@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-users"></i> Learning</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="tile">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="{{ route('learnings.index') }}">
                            <div class="form-group mb-0">
                                <div class="row">

                                    <div class="col-md-4">
                                  <select name="category_id" class="form-control">

                                    <option value="">All Categories</option>
                                
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->title_en }}
                                        </option>
                                    @endforeach
                                
                                </select>
                                    </div>

                                    <div class="col-md-2">
                                        <button class="btn btn-success">Filter</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-6 text-right">
                        {{-- @if (auth()->user()->hasPermissionTo('plan create') || auth()->user()->hasPermissionTo('user create')) --}}
                            <a class="btn btn-primary" href="{{ route('learnings.create') }}">
                                <i class="fa fa-plus"></i> Add
                            </a>
                        {{-- @else
                            <button disabled class="btn btn-primary">
                                <i class="fa fa-plus"></i> Add Plan
                            </button>
                        @endif --}}
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Sort</th>
                                <th>Category</th>
                                <th>Title EN</th>
                                <th>Lesson</th>

                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($learnings as $row)
                                <tr>
                                    <td>{{ $row->sort }}</td>
                                    <td>{{ $row->category->title_en ?? '-' }}</td>
                                    <td>{{ $row->title_en }}</td>
                                    <td>{{ $row->lesson }}</td>

                                    <td>
                                    @if($row->status)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('learnings.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('learnings.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"> Delete </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center">No data found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($learnings, 'links'))
                    <div class="mt-3">
                        {{ $learnings->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

@endsection
