@props(['name' => '', 'title', 'value', 'type' => ''])
<div class="form-group row">
    <label for="{{ $name }}" class="col-sm-4 col-form-label">{{ ucwords($title) }}</label>
    <div class="col-sm-8 col-form-label">
        @if ($name == 'status')
            {{ $value ? 'Active' : 'Inactive' }}
        @else
            {{ $value }}
            @if ($name == 'referral')
                &nbsp;<a href="javascript:void(0)" onclick="copyReferral('{{ $value }}')"><i class="far fa-clone"></i></a>
            @endif
        @endif
    </div>
</div>
