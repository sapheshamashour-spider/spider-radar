@extends('admin.layouts.app')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Update Plan</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item">Plans</li>
            <li class="breadcrumb-item active">Update Plan</li>
        </ul>
    </div>

    <div class="row">
        @if ($errors->any())
            <div class="col-md-12">
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="col-md-12">
            <div class="tile">
                <h3 class="tile-title">Update Plan</h3>

                <div class="tile-body">
                    @include('admin.layouts.massage.errors')

                    <form action="{{ route('plan.update', $plan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="plan_category_id" class="form-control">
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('plan_category_id', $plan->plan_category_id) == $category->id ? 'selected' : '' }}>
                                                {{ $category->title_en }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Sort</label>
                                    <input type="number" name="sort" class="form-control" value="{{ old('sort', $plan->sort ?? 0) }}">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ old('status', $plan->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $plan->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Price Before Discount</label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        name="price_before_discount"
                                        id="price_before_discount"
                                        class="form-control"
                                        value="{{ old('price_before_discount', $plan->price_before_discount ?? 0) }}"
                                    >
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Discount Percentage (%)</label>
                                    <input
                                        type="number"
                                        min="0"
                                        max="100"
                                        name="discount_percentage"
                                        id="discount_percentage"
                                        class="form-control"
                                        value="{{ old('discount_percentage', $plan->discount_percentage ?? 0) }}"
                                    >
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Price After Discount</label>
                                    <input
                                        type="text"
                                        id="price_after_discount"
                                        class="form-control"
                                        value="{{ old('price_after_discount', isset($plan) && isset($plan->price_after_discount) ? $plan->price_after_discount : '0.00') }}"
                                        readonly
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Subscription Days</label>
                                    <input
                                        type="number"
                                        min="1"
                                        name="subscription_days"
                                        class="form-control"
                                        value="{{ old('subscription_days', $plan->subscription_days ?? 30) }}"
                                    >
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Trial Days</label>
                                    <input
                                        type="number"
                                        min="0"
                                        name="trial_days"
                                        class="form-control"
                                        value="{{ old('trial_days', $plan->trial_days ?? 0) }}"
                                    >
                                    <small class="form-text text-muted">
                                        If value is 0, it will appear as Trial Period only.
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="width: 100%">Image</label>
                                                                <input type="file" name="icon">

                        <input type="hidden" name="old_image" value="{{ old('old_image', $plan->image ?? '') }}">

                            @if(!empty($plan->image))
                                <img src="{{ asset('public/storage/' . $plan->image) }}" width="100">
                            @endif

                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-check mt-4">
                                    <input
                                        type="checkbox"
                                        name="enable_trial"
                                        id="enable_trial"
                                        class="form-check-input"
                                        value="1"
                                        {{ old('enable_trial', $plan->enable_trial ?? 0) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="enable_trial">Enable Trial Button</label>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-check mt-4">
                                    <input
                                        type="checkbox"
                                        name="enable_subscribe"
                                        id="enable_subscribe"
                                        class="form-check-input"
                                        value="1"
                                        {{ old('enable_subscribe', $plan->enable_subscribe ?? 0) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="enable_subscribe">Enable Subscribe Button</label>
                                </div>
                            </div>
                        </div>

                        <ul class="nav nav-tabs mb-3" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#en" role="tab">English</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#ar" role="tab">العربية</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#zh" role="tab">中文</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            {{-- EN --}}
                            <div id="en" class="tab-pane fade show active" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (EN)</label>
                                    <input type="text" name="title_en" class="form-control" value="{{ old('title_en', $plan->title_en) }}">
                                </div>

                                <div class="form-group">
                                    <label>Discription (EN)</label>
                                    <textarea type="text" name="des_en" class="form-control">{{ old('des_en',$plan->des_en) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Features (EN) - one per line</label>

                                    <div id="features-en-wrapper">
                                        @php
                                            $featuresEn = old('features_en', $plan->features_en);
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
                                    <input type="hidden" name="features_en" id="features_en_hidden" value="{{ old('features_en', $plan->features_en) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text (EN)</label>
                                    <input type="text" name="button_text_en" class="form-control" value="{{ old('button_text_en', $plan->button_text_en) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text Two (EN)</label>
                                    <input type="text" name="button_two_text_en" class="form-control" value="{{ old('button_two_text_en', $plan->button_two_text_en) }}">
                                </div>
                            </div>

                            {{-- AR --}}
                            <div id="ar" class="tab-pane fade" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (AR)</label>
                                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $plan->title_ar) }}">
                                </div>
                                <div class="form-group">
                                    <label>Discription (AR)</label>
                                    <textarea type="text" name="des_ar" class="form-control">{{ old('des_ar',$plan->des_ar) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Features (AR) - one per line</label>

                                    <div id="features-ar-wrapper">
                                        @php
                                            $featuresAr = old('features_ar', $plan->features_ar);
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
                                    <input type="hidden" name="features_ar" id="features_ar_hidden" value="{{ old('features_ar', $plan->features_ar) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text (AR)</label>
                                    <input type="text" name="button_text_ar" class="form-control" value="{{ old('button_text_ar', $plan->button_text_ar) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text Two (AR)</label>
                                    <input type="text" name="button_two_text_ar" class="form-control" value="{{ old('button_two_text_ar', $plan->button_two_text_ar) }}">
                                </div>
                            </div>

                            {{-- ZH --}}
                            <div id="zh" class="tab-pane fade" role="tabpanel">
                                <div class="form-group">
                                    <label>Title (ZH)</label>
                                    <input type="text" name="title_zh" class="form-control" value="{{ old('title_zh', $plan->title_zh) }}">
                                </div>
                                <div class="form-group">
                                    <label>Discription (ZH)</label>
                                    <textarea type="text" name="des_zh" class="form-control">{{ old('des_zh',$plan->des_zh) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label>Features (ZH) - one per line</label>

                                    <div id="features-zh-wrapper">
                                        @php
                                            $featuresZh = old('features_zh', $plan->features_zh);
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
                                    <input type="hidden" name="features_zh" id="features_zh_hidden" value="{{ old('features_zh', $plan->features_zh) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text (ZH)</label>
                                    <input type="text" name="button_text_zh" class="form-control" value="{{ old('button_text_zh', $plan->button_text_zh) }}">
                                </div>

                                <div class="form-group">
                                    <label>Button Text Two (ZH)</label>
                                    <input type="text" name="button_two_text_zh" class="form-control" value="{{ old('button_two_text_zh', $plan->button_two_text_zh) }}">
                                </div>
                            </div>
                        </div>

                        <hr>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('plan.index') }}" class="btn btn-secondary">Back</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
{{--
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

        function updateHiddenInput() {
            const values = [];
            wrapper.querySelectorAll('.' + inputClass).forEach(function(input) {
                values.push(input.value);
            });
            hiddenInput.value = values.join("\n");
        }

        function bindRemoveButtons() {
            wrapper.querySelectorAll('.remove-feature').forEach(function(button) {
                button.onclick = function() {
                    if (wrapper.querySelectorAll('.feature-row').length > 1) {
                        this.closest('.feature-row').remove();
                        updateHiddenInput();
                    } else {
                        this.closest('.feature-row').querySelector('input').value = '';
                        updateHiddenInput();
                    }
                };
            });
        }

        addBtn.addEventListener('click', function() {
            const row = document.createElement('div');
            row.classList.add('d-flex', 'mb-2', 'feature-row');
            row.innerHTML = `
                <input type="text" class="form-control ${inputClass}" placeholder="Enter feature">
                <button type="button" class="btn btn-danger ml-2 remove-feature">X</button>
            `;
            wrapper.appendChild(row);
            bindRemoveButtons();

            row.querySelector('input').addEventListener('input', updateHiddenInput);
        });

        wrapper.querySelectorAll('.' + inputClass).forEach(function(input) {
            input.addEventListener('input', updateHiddenInput);
        });

        bindRemoveButtons();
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
    });
</script> --}}

@endsection
