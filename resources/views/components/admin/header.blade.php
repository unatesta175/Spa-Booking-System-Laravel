@props(['title' , 'value' => ''])
<div class="mb-2">
    <h2 class="mb-2">{{ $title }}</h2>
    <ol class="breadcrumb float-sm-left">
        {{ Breadcrumbs::render( strtolower($title), $value) }}
    </ol>

  </div>
