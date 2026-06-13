
@extends('admin.layouts.app')

@section('content')

<main class="app-content">

<div class="app-title">
    <div>
        <h1><i class="fa fa-shield"></i> Legal Settings</h1>
    </div>
</div>

<div class="row">

    <!-- LEFT SIDE -->
    <div class="col-md-8">

        <div class="tile">

            <form method="POST" action="{{ route('legals.saveLegal')}}">
                @csrf

                <ul class="nav nav-tabs mb-4">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#ar">Arabic</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#en">English</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#zh">Chines</a>
                    </li>
                </ul>


                <div class="tab-content">

                    <!-- Arabic -->
                    <div class="tab-pane fade show active" id="ar">

                        <div class="form-group">
                            <label>Title AR</label>
                            <input type="text" class="form-control"
                                   name="legal_title_ar"
                                   value="{{ settingByLang('legal_title','ar') }}">
                        </div>

                        <div class="form-group">
                            <label>Description AR</label>
                            <textarea class="form-control"
                                      rows="4"
                                      name="legal_desc_ar">{{ settingByLang('legal_desc','ar') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Warning AR</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_warning_ar">{{ settingByLang('legal_warning','ar') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Goal AR</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_goal_ar">{{ settingByLang('legal_goal','ar') }}</textarea>
                        </div>

                    </div>


                    <!-- English -->
                    <div class="tab-pane fade" id="en">

                        <div class="form-group">
                            <label>Title EN</label>
                            <input type="text" class="form-control"
                                   name="legal_title_en"
                                   value="{{ settingByLang('legal_title','en') }}">
                        </div>

                        <div class="form-group">
                            <label>Description EN</label>
                            <textarea class="form-control"
                                      rows="4"
                                      name="legal_desc_en">{{ settingByLang('legal_desc','en') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Warning EN</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_warning_en">{{ settingByLang('legal_warning','en') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Goal EN</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_goal_en">{{ settingByLang('legal_goal','en') }}</textarea>
                        </div>

                    </div>


                    <!-- French -->
                    <div class="tab-pane fade" id="zh">

                        <div class="form-group">
                            <label>Title zh</label>
                            <input type="text" class="form-control"
                                   name="legal_title_zh"
                                   value="{{ settingByLang('legal_title','zh') }}">
                        </div>

                        <div class="form-group">
                            <label>Description zh</label>
                            <textarea class="form-control"
                                      rows="4"
                                      name="legal_desc_zh">{{ settingByLang('legal_desc','zh') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Warning zh</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_warning_zh">{{ settingByLang('legal_warning','zh') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Goal zh</label>
                            <textarea class="form-control"
                                      rows="2"
                                      name="legal_goal_zh">{{ settingByLang('legal_goal','zh') }}</textarea>
                        </div>

                    </div>

                </div>

                <button class="btn btn-success mt-3">
                    Save All Languages
                </button>

            </form>

        </div>

    </div>


    <!-- RIGHT SIDE -->
    <div class="col-md-4">
<!-- Left Points -->
<div class="tile">
    <h4>Left Points</h4>

    @foreach($left as $item)

    <div class="border p-2 mb-2">

        <strong>AR:</strong> {{ $item->title_ar }} <br>
        <strong>EN:</strong> {{ $item->title_en }} <br>
        <strong>ZH:</strong> {{ $item->title_zh }}

        <div class="mt-2 text-right">
            <form action="{{ route('legals.delete', $item->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"> Delete </button>
            </form>
            <button class="btn btn-sm btn-primary" data-toggle="modal"  data-target="#editModal{{ $item->id }}">  Edit </button>
        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="editModal{{ $item->id }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('legals.update', $item->id) }}">
                    @csrf

                    <div class="modal-header">
                        <h5>Edit Point</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        <input type="text"
                            name="title_ar"
                            class="form-control mb-2"
                            value="{{ $item->title_ar }}"
                            placeholder="Arabic">

                        <input type="text"
                            name="title_en"
                            class="form-control mb-2"
                            value="{{ $item->title_en }}"
                            placeholder="English">

                        <input type="text"
                            name="title_zh"
                            class="form-control mb-2"
                            value="{{ $item->title_zh }}"
                            placeholder="French">

                        <select name="side" class="form-control">
                            <option value="left" {{ $item->side=='left'?'selected':'' }}>Left</option>
                            <option value="right" {{ $item->side=='right'?'selected':'' }}>Right</option>
                        </select>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Save</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    @endforeach

</div>



<!-- Right Points -->
<div class="tile">
    <h4>Right Points</h4>

    @foreach($right as $item)

    <div class="border p-2 mb-2">

        <strong>AR:</strong> {{ $item->title_ar }} <br>
        <strong>EN:</strong> {{ $item->title_en }} <br>
        <strong>ZH:</strong> {{ $item->title_zh }}

        <div class="mt-2 text-right">
            <form action="{{ route('legals.delete', $item->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')"> Delete </button>
            </form>


            <button class="btn btn-sm btn-primary"
                data-toggle="modal"
                data-target="#editModal{{ $item->id }}">
            Edit
        </button>
        </div>

    </div>
  <!-- Modal -->
    <div class="modal fade" id="editModal{{ $item->id }}">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('legals.update', $item->id) }}">
                    @csrf

                    <div class="modal-header">
                        <h5>Edit Point</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">

                        <input type="text"
                            name="title_ar"
                            class="form-control mb-2"
                            value="{{ $item->title_ar }}"
                            placeholder="Arabic">

                        <input type="text"
                            name="title_en"
                            class="form-control mb-2"
                            value="{{ $item->title_en }}"
                            placeholder="English">

                        <input type="text"
                            name="title_zh"
                            class="form-control mb-2"
                            value="{{ $item->title_zh }}"
                            placeholder="French">

                        <select name="side" class="form-control">
                            <option value="left" {{ $item->side=='left'?'selected':'' }}>Left</option>
                            <option value="right" {{ $item->side=='right'?'selected':'' }}>Right</option>
                        </select>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Save</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    @endforeach

</div>


        <!-- Add Point -->
        <div class="tile">

            <h4>Add Point</h4>

            <form method="POST" action="{{ route('legals.add') }}">
                @csrf

                <div class="form-group">

                <input name="title_ar" class="form-control mb-2" placeholder="AR">

<input name="title_en" class="form-control mb-2" placeholder="EN">

<input name="title_zh" class="form-control mb-2" placeholder="ZH">
                </div>

                <div class="form-group">
                    <select name="side" class="form-control">
                        <option value="left">Left</option>
                        <option value="right">Right</option>
                    </select>
                </div>

                <button class="btn btn-primary btn-block">
                    Add Point
                </button>

            </form>

        </div>

    </div>

</div>

</main>


@endsection
