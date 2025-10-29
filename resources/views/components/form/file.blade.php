{{-- resources/views/components/image-upload.blade.php --}}

@props([
    'title',
    'name',
    'url',
    'maxFiles' => 1,
    'dictDefaultMessage' => 'Choose or Drop a file here',

    'accept' => '',
    'spacing' => '6',
])

<div class="col-12 col-lg-{{ $spacing }}">
    <label class="form-label text-body-highlight fs-8 pb-2 ps-0 text-capitalize lh-sm" id="{{ $name . '_label' }}">
        {{ $title }}
    </label>

 

    <div class="dropzone dropzone-multiple p-0" id="dropzone"
         data-dropzone="data-dropzone"
         data-options='{"url":"{{ $url }}","maxFiles":{{ $maxFiles }},"dictDefaultMessage":"{{ $dictDefaultMessage }}"}'>
        <div class="fallback">
            <input type="file" name="{{ $name }}" accept="{{ $accept }}" />
        </div>
        <div class="dz-message" data-dz-message="data-dz-message">
            <div class="dz-message-text">
                <img class="me-2" src="{{ asset('assets/img/icons/cloud-upload.svg') }}" width="25" alt="" />
                {{ $dictDefaultMessage }}
            </div>
        </div>
        <div class="dz-preview dz-preview-multiple m-0 d-flex flex-column">
            <div class="d-flex pb-3 border-bottom border-translucent media px-2">
                <div class="border p-2 rounded-2 me-2">
                    <img class="rounded-2 dz-image" src="{{ asset('assets/img/icons/file.png') }}" alt="..." data-dz-thumbnail="data-dz-thumbnail" />
                </div>
                <div class="flex-1 d-flex flex-between-center">
                    <div>
                        <h6 data-dz-name="data-dz-name"></h6>
                        <div class="d-flex align-items-center">
                            <p class="mb-0 fs-9 text-body-quaternary lh-1" data-dz-size="data-dz-size"></p>
                            <div class="dz-progress">
                                <span class="dz-upload" data-dz-uploadprogress=""></span>
                            </div>
                        </div>
                        <span class="fs-10 text-danger" data-dz-errormessage="data-dz-errormessage"></span>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-link text-body-quaternary btn-sm dropdown-toggle btn-reveal dropdown-caret-none"
                                type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="fas fa-ellipsis-h"></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end border border-translucent py-2">
                            <a class="dropdown-item" href="#!" data-dz-remove="data-dz-remove">Remove File</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
