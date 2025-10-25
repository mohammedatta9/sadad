<div class="form-group col-lg-{{ $col }} col-12">
    <div class="mb-1">

        <label>{{ $label }} @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        <select {{ $attributes->merge(['class' => 'form-select']) }} name="{{ $name }}"
            @if ($required) required @endif>
            <option value="">{{ __('اختر من القائمة') }}</option>
            @foreach ($options as $key => $option)
                <option value="{{ $key }}" @if ($key == $value) selected @endif>{{ $option }}
                </option>
            @endforeach
        </select>
        <span class="error-{{ $name }} text-danger"></span>
        @if ($error)
            <span class="text-danger">{{ $error }}</span>
        @endif
    </div>
</div>
