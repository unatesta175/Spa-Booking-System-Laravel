@props([
    'title',
    'name',
    'type',
    'value' => '',
    'placeholder' => null,
    'attribute' => '',
    'required' => '',
    'tooltip' => '',
    'accept' => '',
    'spacing' => '6',
])

<div class="col-12 col-lg-{{ $spacing }}">
    <label class="form-label text-body-highlight fs-8 pb-2 ps-0 text-capitalize lh-sm" id="{{ $name . '_label' }}">
        {{ $title }} {!! $required ? '<span class="required">*</span>' : '' !!}
    </label>

    @if ($tooltip)
        <i class="ml-1 fa fa-question-circle text-info" data-toggle="tooltip" data-placement="top"
            title="{{ $tooltip }}"></i>
    @endif

    @if ($type == 'textarea')
        <textarea class="form-control text-center @error($name) is-invalid @enderror" rows="{{ $name == 'prayer' ? 5 : 3 }}"
            name="{{ $name }}" name="{{ $name }}" id="{{ $name }}" {{ $attribute }}
            placeholder="{{ $placeholder ?? $title }}">{{ old($name, $value) }}</textarea>
        @if ($name == 'prayer')
            <small id="char_count"></small>
        @endif
        @error($name)
            <p class="text-danger text-sm m-0 p-0">{{ $message }}</p>
        @enderror
    @else
        <input class="form-control form-control-sm @error($name) is-invalid @enderror" type="{{ $type }}"
            name="{{ $name }}" id="{{ $name }}"
            value="{{ $type != 'password' ? old($name, $value) : '' }}" placeholder="{{ $placeholder ?? $title }}"
            accept="{{ $accept }}" style="-webkit-appearance: none" {{ $attribute }}>
        @error($name)
            <p class="text-danger text-sm m-0 p-0">{{ $message }}</p>
        @enderror
    @endif
</div>
