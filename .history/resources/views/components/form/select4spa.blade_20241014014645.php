@props(['name' => '', 'title', 'value' => '', 'attribute' => '', 'onchange' => ''])
<div class="col-12 col-lg-6" id="{{ $name }}">
    <label for="{{ $name }}" class="form-label text-body-highlight fs-8 pb-2 ps-0 text-capitalize lh-sm">{{ ucwords($title) }}</label>

        <select class="form-control form-control-sm" name="{{ $name }}" {{ $attribute }} id="{{ $name }}"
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
            @if ($name == 'category_id')
                @php
                    $categories = App\Models\ServiceCategory::orderBy('name', 'asc')
                        ->get();
                @endphp
                <option>-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old($name, $value) == $category->name ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            @endif
            @if ($name == 'type')

            <option>-- Select Type --</option>

                <option value="Biasa" {{ old($name, $value) == 'Biasa' ? 'selected' : '' }}>
                    Biasa
                </option>
                <option value="Promo" {{ old($name, $value) == 'Promo' ? 'selected' : '' }}>
                    Promo
                </option>

        @endif
        </select>

</div>



