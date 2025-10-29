@props(['name'])
@error($name)
    <p class="text-danger text-sm m-0 p-0">{{ $message }}</p>
@enderror