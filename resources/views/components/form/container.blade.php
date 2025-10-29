@props(['name'])
<div class="col-lg-12 col-xl-12">
    <div class="card h-200">
        <div class="card-body">
        <div class="border-bottom border-dashed">
            <h4 class="mb-3">{{ $name }}</h4>
        </div>
        <div class="pt-2 mb-4 mb-lg-2 mb-xl-2">
        {{ $slot }}
        </div>
    </div>
</div>
</div>


