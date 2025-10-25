 <div class="col-{{$col}}">
    <div class="mb-1">
        <label class="form-label" for="{{ $name }}">{{ $label }} @if($required) <span class="text-danger">*</span> @endif</label>
        <textarea class="form-control" id="{{ $name }}" name="{{ $name }}" rows="{{$rows}}" maxlength="{{$maxLength}}"  @if($required) required @endif placeholder="{{ $label }}">{{$value}}</textarea>
    </div>
    <span class="error-{{$name}} text-danger"></span>
    @if($error)
        <span class="text-danger">{{ $error }}</span>
    @endif
</div>
