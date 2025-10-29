@props(['name', 'title', 'value' => '1'])
<div class="form-group mb-0">
    <div class="custom-control custom-switch">
        <input type="checkbox" name="{{ $name }}" class="custom-control-input" id="switch_{{ $name }}" {{ old($name, $value) == '1' || old($name, $value) == 'on' ? 'checked' : '' }}>
        <label class="custom-control-label" for="switch_{{ $name }}">{{ $title }}</label>
    </div>
</div>