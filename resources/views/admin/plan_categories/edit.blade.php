



    @extends('admin.layouts.app')
    @section('content')

        <main class="app-content">
            <div class="app-title">
            <div>
                <h1><i class="fa fa-dashboard"></i> Update plan category </h1>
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
                    <h3 class="tile-title"> Update plan category   </h3>
                    <div class="tile-body">
                        @include('admin.layouts.massage.errors')

                        <form action="{{ route('plan-category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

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
                                        <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $category->title_en) }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Subtitle (EN)</label>
                                        <input type="text" name="subtitle_en" class="form-control" value="{{ old('subtitle_en', $category->subtitle_en) }}">
                                    </div>

                                    <div class="form-group">
                                        <label>Discription (EN)</label>
                                        <textarea type="text" name="des_en" class="form-control">{{ old('des_en',$category->des_en) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Features (EN) - one per line</label>

                                        <div id="features-en-wrapper">
                                            @php
                                                $featuresEn = old('features_en', $category->features_en);
                                                $featuresEn = $featuresEn
                                                    ? preg_split('/\r\n|\r|\n/', $featuresEn)
                                                    : [''];
                                            @endphp

                                            @foreach($featuresEn as $feature)
                                                <div class="d-flex mb-2 feature-row">
                                                    <input type="text" class="form-control feature-input-en" value="{{ $feature }}" placeholder="Enter feature">
                                                    <button type="button" class="btn btn-danger ml-2 remove-feature">X</button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-sm btn-success mt-2" id="add-feature-en">+ Add feature</button>
                                        <input type="hidden" name="features_en" id="features_en_hidden" value="{{ old('features_en', $category->features_en) }}">
                                    </div>
                                </div>


                                <div id="ar" class="tab-pane fade">
                                    <div class="form-group">
                                        <label>Title (AR)</label>
                                        <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $category->title_ar) }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Subtitle (AR)</label>
                                        <input type="text" name="subtitle_ar" class="form-control" value="{{ old('subtitle_ar', $category->subtitle_ar) }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Discription (AR)</label>
                                        <textarea type="text" name="des_ar" class="form-control">{{ old('des_ar',$category->des_ar) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Features (AR) - one per line</label>

                                        <div id="features-ar-wrapper">
                                            @php
                                                $featuresAr = old('features_ar', $category->features_ar);
                                                $featuresAr = $featuresAr
                                                    ? preg_split('/\r\n|\r|\n/', $featuresAr)
                                                    : [''];
                                            @endphp

                                            @foreach($featuresAr as $feature)
                                                <div class="d-flex mb-2 feature-row">
                                                    <input type="text" class="form-control feature-input-ar" value="{{ $feature }}" placeholder="Enter feature">
                                                    <button type="button" class="btn btn-danger ml-2 remove-feature">X</button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-sm btn-success mt-2" id="add-feature-ar">+ Add feature</button>
                                        <input type="hidden" name="features_ar" id="features_ar_hidden" value="{{ old('features_ar', $category->features_ar) }}">
                                    </div>

                                </div>
                                {{-- ZH --}}
                                <div id="zh" class="tab-pane fade" role="tabpanel">
                                    <div class="form-group">
                                        <label>Title (ZH)</label>
                                        <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh', $category->title_zh) }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Subtitle (ZH)</label>
                                        <input type="text" name="subtitle_zh" class="form-control" value="{{ old('subtitle_zh', $category->subtitle_zh) }}">
                                    </div>
                                    <div class="form-group">
                                        <label>Discription (ZH)</label>
                                        <textarea type="text" name="des_zh" class="form-control">{{ old('des_zh',$category->des_zh) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Features (ZH) - one per line</label>

                                        <div id="features-zh-wrapper">
                                            @php
                                                $featuresZh = old('features_zh', $category->features_zh);
                                                $featuresZh = $featuresZh
                                                    ? preg_split('/\r\n|\r|\n/', $featuresZh)
                                                    : [''];
                                            @endphp

                                            @foreach($featuresZh as $feature)
                                                <div class="d-flex mb-2 feature-row">
                                                    <input type="text" class="form-control feature-input-zh" value="{{ $feature }}" placeholder="Enter feature">
                                                    <button type="button" class="btn btn-danger ml-2 remove-feature">X</button>
                                                </div>
                                            @endforeach
                                        </div>

                                        <button type="button" class="btn btn-sm btn-success mt-2" id="add-feature-zh">+ Add feature</button>
                                        <input type="hidden" name="features_zh" id="features_zh_hidden" value="{{ old('features_zh', $category->features_zh) }}">
                                    </div>

                                </div>
                            </div>

                            <hr>

                            <label>Color</label>
                            <div id="color" class="input-group colorpicker-component">
                                <input class="form-control" name="color" type="text" value="{{ old('color', $category->color) }}">
                                <span class="input-group-addon"><i style="display:block;width:20px;height:20px;"></i></span>
                            </div>
                            <div class="form-group">
                                <label>Sort</label>
                                <input type="number" name="sort" class="form-control" value="{{ old('sort', $category->sort) }}">
                            </div>

                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control">
                                    <option value="1" {{ old('status', $category->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $category->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Current Icon</label><br>
                                @if(!empty($category->icon))
                                    <img src="{{ asset('public/storage/' . $category->icon) }}" width="80" style="margin-bottom:10px;">
                                @else
                                    <span>No icon uploaded</span>
                                @endif
                            </div>

                            <div class="form-group">
                                <label>Change Icon</label>
                                <input type="file" name="icon" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Image</label><br>
                                @if(!empty($category->image))
                                    <img src="{{ asset('public/storage/' . $category->image) }}" width="80" style="margin-bottom:10px;">
                                @else
                                    <span>No icon uploaded</span>
                                @endif
                            </div>
                            <div class="form-group">
                                <label>Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('plan-category.index') }}" class="btn btn-secondary">Back</a>
                        </form>

                    </div>

                    </div>
                </div>
            </div>

        </main>
        <script>
    function calculateDiscountedPrice() {
        let price = parseFloat(document.getElementById('price_before_discount').value) || 0;
        let discount = parseFloat(document.getElementById('discount_percentage').value) || 0;

        let finalPrice = price;

        if (discount > 0) {
            finalPrice = price - ((price * discount) / 100);
        }

        document.getElementById('price_after_discount').value = finalPrice.toFixed(2);
    }

    function bindFeatureButtons(wrapperId, addBtnId, inputClass, hiddenInputId) {
        const wrapper = document.getElementById(wrapperId);
        const addBtn = document.getElementById(addBtnId);
        const hiddenInput = document.getElementById(hiddenInputId);

        // 🔥 منع تكرار الربط
        if (addBtn.dataset.bound === "true") return;
        addBtn.dataset.bound = "true";

        function updateHiddenInput() {
            const values = [];
            wrapper.querySelectorAll('.' + inputClass).forEach(function(input) {
                values.push(input.value);
            });
            hiddenInput.value = values.join("\n");
        }

        // ✅ إضافة عنصر
        addBtn.onclick = function() {
            const row = document.createElement('div');
            row.classList.add('d-flex', 'mb-2', 'feature-row');
            row.innerHTML = `
                <input type="text" class="form-control ${inputClass}" placeholder="Enter feature">
                <button type="button" class="btn btn-danger ml-2 remove-feature">X</button>
            `;
            wrapper.appendChild(row);

            row.querySelector('input').addEventListener('input', updateHiddenInput);
        };

        // ✅ حذف باستخدام delegation (أهم تعديل)
        wrapper.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-feature')) {
                const row = e.target.closest('.feature-row');

                if (wrapper.querySelectorAll('.feature-row').length > 1) {
                    row.remove();
                } else {
                    row.querySelector('input').value = '';
                }

                updateHiddenInput();
            }
        });

        // bind inputs القديمة
        wrapper.querySelectorAll('.' + inputClass).forEach(function(input) {
            input.addEventListener('input', updateHiddenInput);
        });

        updateHiddenInput();
    }

    document.addEventListener('DOMContentLoaded', function () {
        const priceInput = document.getElementById('price_before_discount');
        const discountInput = document.getElementById('discount_percentage');

        if (priceInput && discountInput) {
            priceInput.addEventListener('input', calculateDiscountedPrice);
            discountInput.addEventListener('input', calculateDiscountedPrice);
            calculateDiscountedPrice();
        }

        bindFeatureButtons('features-en-wrapper', 'add-feature-en', 'feature-input-en', 'features_en_hidden');
        bindFeatureButtons('features-ar-wrapper', 'add-feature-ar', 'feature-input-ar', 'features_ar_hidden');
        bindFeatureButtons('features-zh-wrapper', 'add-feature-zh', 'feature-input-zh', 'features_zh_hidden');
   console.log(document.querySelectorAll('#features-en-wrapper .feature-row').length);

   });
</script>

    @endsection
