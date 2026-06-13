@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-users"></i> Plans</h1>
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
                        <form method="GET" action="{{ route('plan.index') }}">
                            <div class="form-group mb-0">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input
                                            type="search"
                                            name="search"
                                            value="{{ request()->input('search') }}"
                                            class="form-control"
                                            placeholder="Search"
                                        >
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-success">
                                            Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-6 text-right">
                        {{-- @if (auth()->user()->hasPermissionTo('plan create') || auth()->user()->hasPermissionTo('user create')) --}}
                            <a class="btn btn-primary" href="{{ route('plan.create') }}">
                                <i class="fa fa-plus"></i> Add Plan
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
                                <th>#</th>
                                <th>Category</th>
                                <th>Title EN</th>
                                <th>Price Before</th>
                                <th>Discount %</th>
                                <th>Price After</th>
                                <th>Subscription Days</th>
                                <th>Trial Days</th>
                                <th>Trial Button</th>
                                <th>Subscribe Button</th>
                                <th>Sort</th>
                                <th>Status</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($plans as $row)
                                <tr>
                                    <td>{{ $row->id }}</td>
                                    <td>{{ $row->category->title_en ?? '-' }}</td>
                                    <td>{{ $row->title_en }}</td>
                                    <td>{{ number_format((float) $row->price_before_discount, 2) }}</td>
                                    <td>{{ $row->discount_percentage ?? 0 }}%</td>
                                    <td>{{ $row->price_after_discount ?? number_format((float) $row->price_before_discount, 2) }}</td>
                                    <td>{{ $row->subscription_days ?? '-' }}</td>

                                    <td>
                                        @if(($row->trial_days ?? 0) > 0)
                                            {{ $row->trial_days }} days
                                        @else
                                            Trial Period
                                        @endif
                                    </td>

                                    <td>
                                        @if($row->enable_trial)
                                            <span class="">Enabled</span>
                                        @else
                                            <span class="badge badge-">Disabled</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($row->enable_subscribe)
                                            <span class="">Enabled</span>
                                        @else
                                            <span class="">Disabled</span>
                                        @endif
                                    </td>

                                    <td>{{ $row->sort }}</td>

                                    <td>
                                        @if($row->status)
                                            <span class="">Active</span>
                                        @else
                                            <span class="">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('plan.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('plan.destroy', $row->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure?')"
                                            >
                                                Delete
                                            </button>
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

                @if(method_exists($plans, 'links'))
                    <div class="mt-3">
                        {{ $plans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</main>

@endsection
