<div class="form-group col-lg-{{ $col }} col-12">
    <div class="mb-1">
        <label  >{{ $label }} @if ($required)
                <span class="text-danger">*</span>
            @endif
        </label>
        <input {{ $attributes->merge(['class' => 'form-control']) }} type="{{ $type }}" id="{{ $name }}" class="form-control" name="{{ $name }}"
            placeholder="{{ $label }}" value="{{ old($name, $value) }}" maxlength="{{ $maxLength }}"
            @if ($required) required @endif>
        <span class="error-{{ $name }} text-danger"></span>
        @if ($error)>{{ $error }}
            <span class="text-danger">{{ $error }}</span>
        @endif
    </div>

</div>
