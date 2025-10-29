@props(['name' => '', 'title', 'type', 'value' => '', 'attribute' => '', 'accept' => '', 'placeholder' => '', 'required' => ''])
{{--
    name: Name for POST method
    title: Title for the input field
    type: Type of input
    value: If the input has value, used in edit form
    attribute: Any additional features added with this
    accept: For file type
--}}
@if ($type == 'file')
    @if ($value != '')
        <img class="img-fluid pr-3" src="{{ asset('storage/' . $value) }}" width="40%" alt="Photo" id="{{ $name }}_img" /> 
    @else 
        <img class="img-fluid pr-3 d-none" src="" width="40%" alt="Photo" id="{{ $name }}_img" /> 
    @endif
    <div class="custom-file p-0">
@endif
    <input 
    class="{{ $type == 'file' ? 'custom-file-input' : 'form-control' }} rounded-0 @error($name) is-invalid @enderror" 
    type="{{ $type }}"
    name="{{ $name }}" 
    id="{{ $name }}" 
    placeholder="{{ $placeholder == '' ? ucwords($title) : ucwords($placeholder) }} {!! $required ? '*' : '' !!}"
    value="{!! $type != 'password' ? old($name, $value) : '' !!}" 
    accept="{{ $accept }}"
    {{ $attribute }}>
    @if ($value != '' && $type == 'file')
        <button type="button" class="btn btn-sm btn-danger position-absolute" style="top: 45px; left: 0" data-toggle="tooltip" title="Delete" id="{{ $name }}_delete">
            <i class="fas fa-trash"></i> Delete
        </button>
    @endif 
    @if ($value == '' && $type == 'file')
        <button type="button" class="btn btn-sm btn-danger position-absolute d-none" style="top: 45px; left: 0" data-toggle="tooltip" title="Delete" id="{{ $name }}_delete">
            <i class="fas fa-trash"></i> Delete
        </button>
    @endif 
@if ($type == 'file')
    <label class="custom-file-label" for="{{ $name }}">@if ($errors->has($name)) @error($name) <span class="text-danger">{{ $message }}</span> @enderror @else Upload {{ ucwords($title) }} @endif</label>
    </div>
@endif