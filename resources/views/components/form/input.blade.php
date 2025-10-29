@props(['name' => '', 'title', 'type', 'value' => '', 'attribute' => '', 'disabled' => false, 'accept' => ''])
{{--
    name: Name for POST method
    title: Title for the input field
    type: Type of input
    value: If the input has value, used in edit form
    attribute: Any additional features added with this
    accept: For file type
 --}}
<div class="form-group row">
    <label for="{{ $name }}" class="col-sm-4 col-form-label">{{ ucwords($title) }}</label>
    <div class="col-sm-8">
        @if ($type == 'textarea')
            <textarea class="form-control @error($name) is-invalid @enderror" rows="3" name="{{ $name }}"
                {{ $attribute }}>{{ old($name, $value) }}</textarea>
            {{-- <x-form.error name="{{ $name }}" /> --}}
        @else
            @if ($type == 'file')
                @if ($value != '')
                    @if (str_contains($value, 'music'))
                        <audio controls class="w-100">
                            <source src="{{ asset('storage/' . $value) }}" type="audio/ogg">
                        </audio>
                    @else
                        <img class="img-fluid pb-1 w-50"
                            src="{{ $name == 'image' ? (Storage::exists('public/' . $value) ? asset('storage/' . $value) : $value) : asset('storage/' . $value) }}"
                            alt="Photo" id="{{ $name }}_img">
                        @if ($value != '' && $name == 'secondary_bg')
                            <button type="button" class="btn btn-sm btn-danger position-absolute"
                                style="bottom: 45px; right: 7px" data-toggle="tooltip" title="Delete"
                                id="{{ $name }}_delete">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        @endif
                    @endif
                @else
                    @if ($value == '' && $name == 'secondary_bg')
                        <button type="button" class="btn btn-sm btn-danger position-absolute d-none"
                            style="bottom: 45px; right: 7px" data-toggle="tooltip" title="Delete"
                            id="{{ $name }}_delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    @endif
                    @if (!str_contains($value, 'music'))
                        <img class="img-fluid pb-1 w-50 d-none" src="" alt="Photo"
                            id="{{ $name }}_img">
                    @endif
                @endif
                <div class="custom-file">
            @endif
            <input
                class="{{ $type == 'file' ? 'custom-file-input' : 'form-control' }} @error($name) is-invalid @enderror"
                type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                placeholder="{{ ucwords($title) }}" value="{!! $type != 'password' ? old($name, $value) : '' !!}" accept="{{ $accept }}"
                {{ $attribute }} {{ $disabled ? 'disabled' : '' }}>
            <x-form.error name="{{ $name }}" />
            @if ($type == 'file')
                <label class="custom-file-label" for="{{ $name }}">Choose {{ ucwords($title) }}</label>
    </div>
    @endif
    @endif
</div>
</div>

{{-- <x-form.input name="date" title="Date" type="date" /> --}}


{{-- <div class="form-group row">
    <label for="date" class="col-sm-4 col-form-label">Date</label>
    <input class="form-control @error('date') is-invalid @enderror" type="date" name="date" id="date"
        placeholder="Date" value="{!! old('date', $value) !!}">
    <x-form.error name="date" />
    <div class="col-sm-8">
    </div>
</div> --}}
