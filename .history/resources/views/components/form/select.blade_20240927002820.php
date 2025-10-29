@props(['name' => '', 'title', 'value' => '', 'attribute' => '', 'onchange' => ''])
<div class="form-group row" id="{{ $name }}">
    <label for="{{ $name }}" class="col-sm-4 col-form-label">{{ ucwords($title) }}</label>
    <div class="col-sm-8">
        <select class="form-control" name="{{ $name }}" {{ $attribute }} id="{{ $name }}"
            onchange="{{ $onchange }}">
            @if ($name == 'email')
                @php
                    $email = App\Models\User::where('role', 'User')->orderBy('email', 'asc')->get()->pluck('email');
                @endphp
                <option>-- Select Email --</option>
                @foreach ($email as $item)
                    <option value="{{ $item }}" {{ old($name, $value) == $item ? 'selected' : '' }}>
                        {{ $item }}
                    </option>
                @endforeach
            @endif
            @if ($name == 'role')
                <option value="Superadmin" {{ old($name, $value) == 'Superadmin' ? 'selected' : '' }}>
                    Superadmin
                </option>
                <option value="Admin" {{ old($name, $value) == 'Admin' ? 'selected' : '' }}>
                    Admin
                </option>
            @endif
            @if ($name == 'category')
                <option value="Floral" {{ old($name, $value) == 'Floral' ? 'selected' : '' }}>
                    Floral
                </option>
                <option value="Khat" {{ old($name, $value) == 'Khat' ? 'selected' : '' }}>
                    Khat
                </option>
                <option value="Traditional" {{ old($name, $value) == 'Traditional' ? 'selected' : '' }}>
                    Traditional
                </option>
                <option value="Luxury" {{ old($name, $value) == 'Luxury' ? 'selected' : '' }}>
                    Luxury
                </option>
                <option value="Simple" {{ old($name, $value) == 'Simple' ? 'selected' : '' }}>
                    Simple
                </option>
                <option value="Motion" {{ old($name, $value) == 'Motion' ? 'selected' : '' }}>
                    Motion
                </option>
                <option value="Custom" {{ old($name, $value) == 'Custom' ? 'selected' : '' }}>
                    Custom
                </option>
            @endif
            @if ($name == 'layout')
                <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                    Layout 1
                </option>
                <option value="2" {{ old($name, $value) == '2' ? 'selected' : '' }}>
                    Layout 2
                </option>
                <option value="3" {{ old($name, $value) == '3' ? 'selected' : '' }}>
                    Layout 3
                </option>
            @endif
            @if ($name == 'staff')
                @php
                    $staffs = App\Models\User::whereIn('role', ['Staff', 'Manager'])
                        ->orderBy('name', 'asc')
                        ->get();
                @endphp
                <option>-- Select Therapist --</option>
                @foreach ($staffs as $staff)
                    <option value="{{ $staff->id }}" {{ old($name, $value) == $staff->name ? 'selected' : '' }}>
                        {{ $staff->name }}
                    </option>
                @endforeach
            @endif
        </select>
    </div>
</div>

{{-- @php
    // Fetch staff members from the database
    $staffs = App\Models\User::whereIn('role', ['Staff', 'Manager'])->orderBy('name', 'asc')->get();
@endphp

<div class="form-group row">
    <label for="staff" class="col-sm-4 col-form-label">Staff</label>
    <div class="col-sm-8">
        <select class="form-control" name="staff" id="staff">
            <option value="">-- Select Therapist --</option>
            @foreach ($staffs as $staff)
                <option value="{{ $staff->id }}" {{ old('staff') == $staff->id ? 'selected' : '' }}>
                    {{ $staff->name }}
                </option>
            @endforeach
        </select>
        @error('staff')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div> --}}

