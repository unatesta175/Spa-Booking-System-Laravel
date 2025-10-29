@props(['name' => '', 'title', 'type', 'value' => '', 'attribute' => '', 'accept' => '', 'placeholder' => '', 'required' => ''])
{{-- 
    name: Name for POST method
    title: Title for the input field
    type: Type of input
    value: If the input has value, used in edit form
    attribute: Any additional features added with this
    accept: For file type 
--}}
<div class="form-group">
    <label id="{{ $name."_label" }}">{{ ucwords($title) }} {!! $required ? ('<span class="required">*</span>') : '' !!}</label>
    @if ($type=='textarea')
        <textarea class="form-control text-center @error($name) is-invalid @enderror" rows="{{ $name == 'prayer' ? 5 : 3}}" name="{{ $name }}" {{ $attribute }}>{!! old($name, $value) !!}</textarea>
        @if ($name == 'prayer')  
            <small id="char_count"></small>
        @endif
        {{-- <x-form.error name="{{ $name }}" /> --}}
    @else
        @if ($type == 'file')
            @if ($value != '')
                <img class="img-fluid pb-1" src="{{ asset('storage/' . $value) }}" alt="Photo">                
            @endif
        <div class="custom-file">
        @endif
            <input 
            class="{{ $type == 'file' ? 'custom-file-input' : 'form-control' }} @error($name) is-invalid @enderror" 
            type="{{ $type }}"
            name="{{ $name }}" 
            id="{{ $name }}" 
            placeholder="{{ $placeholder == '' ? ucwords($title) : ucwords($placeholder) }}"
            value="{!! $type != 'password' ? old($name, $value) : '' !!}" 
            accept="{{ $accept }}"
            {{ $attribute }}>
            <x-form.error name="{{ $name }}" />
        @if ($type == 'file')
            <label class="custom-file-label" for="{{ $name }}">Choose {{ ucwords($title) }}</label>
        </div>
        @endif        
    @endif
</div>