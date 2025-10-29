@props(['name', 'href', 'float' => ''])
<a href="{{ $href }}" role="button" class="btn btn-sm btn-secondary {{ $float }}">
    <i class="fa fa-arrow-circle-left"></i> {{ $name }}
</a>