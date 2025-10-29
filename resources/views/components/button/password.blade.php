@props(['name', 'href', 'float' => ''])
<a href="{{ $href }}" role="button" class="btn btn-sm btn-primary {{ $float }}">
    <i class="fa fa-key"></i> {{ $name }}
</a>