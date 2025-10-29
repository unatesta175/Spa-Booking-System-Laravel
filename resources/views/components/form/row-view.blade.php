

@props(['name' => '', 'title', 'value', 'type' => ''])
<tr>
    <td class="py-2 ps-0">
        <div class="d-flex"></span>
            <h5 class="lh-sm me-4 ">{{ ucwords($title) }}</h5>
        </div>
    </td>

    <td class="py-2 px-3">
        <h5 class="lh-sm fw-normal text-body-secondary">
        @if ($name == 'status')
            {{ $value ? 'Active' : 'Inactive' }}
        @else
            {{ $value }}
            @if ($name == 'referral')
                &nbsp;<a href="javascript:void(0)" onclick="copyReferral('{{ $value }}')"><i class="far fa-clone"></i></a>
            @endif
        @endif</h5>
    </td>
</tr>
