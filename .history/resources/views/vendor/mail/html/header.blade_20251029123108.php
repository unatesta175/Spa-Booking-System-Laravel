<tr>
<td class="header">
<a href="http://127.0.0.1:8000" style="display: inline-block;">
@if (trim($slot) === 'Laravel')
<img src="https://laravel.com/img/notification-logo.png" class="logo" alt="Laravel Logo">
@else
{{-- <img src="http://127.0.0.1:8000/img/logoKSB.png" alt="Kapas Spa Beauty Logo"> --}}

<img src="{{ asset('assets/img/favicons/faviconKSB.png') }}" alt="Lunara Spa Logo" style="max-width:100%; height:75px;">



@endif
</a>
</td>
</tr>
