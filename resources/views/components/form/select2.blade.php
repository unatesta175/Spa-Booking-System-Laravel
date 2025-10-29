@props(['name' => '', 'title', 'value' => '', 'attribute' => '', 'onchange' => ''])
@php
    $banklist = array(
        'Affin Bank Berhad',
        'Affin Islamic Bank Berhad',
        'Alliance Bank Malaysia Berhad',
        'Alliance Islamic Bank Malaysia Berhad',
        'Al-Rajhi Banking & Investment Corporation (Malaysia) Berhad',
        'AmBank (M) Berhad',
        'Bank Islam Malaysia Berhad',
        'Bank Kerjasama Rakyat Malaysia Berhad',
        'Bank Muamalat Malaysia Berhad',
        'Bank of China (Malaysia) Berhad',
        'Bank Pertanian Malaysia Berhad (Agrobank)',
        'Bank Simpanan Nasional',
        'CIMB Bank Berhad',
        'CIMB Islamic Bank Berhad',
        'Citibank Berhad',
        'GX Bank',
        'Hong Leong Bank Berhad',
        'Hong Leong Islamic Bank Berhad',
        'HSBC Amanah Malaysia Berhad',
        'HSBC Bank Malaysia Berhad',
        'Industrial and Commercial Bank of China (Malaysia) Berhad',
        'Kuwait Finance House',
        'Maybank Berhad',
        'MBSB Bank Berhad',
        'OCBC Bank (Malaysia) Berhad',
        'Public Bank Berhad',
        'RHB Bank Berhad',
        'RHB Islamic Bank Berhad',
        'Standard Chartered Bank Malaysia Berhad',
        'Sumitomo Mitsui Banking Corporation Malaysia Berhad',
        'United Overseas Bank (Malaysia) Berhad',
    );
@endphp
<div class="form-group">
    <label>{{ ucwords($title) }}</label>
    <select class="form-control overflow-hidden" name="{{ $name }}" {{ $attribute }} id="{{ $name }}"
        onchange="{{ $onchange }}" >
        @if ($name == 'package')
            <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                Cinta Rahmah ❤️
            </option>
            <option value="2" {{ old($name, $value) == '2' ? 'selected' : '' }}>
                Honey Moon 🌙
            </option>
            <option value="3" {{ old($name, $value) == '3' ? 'selected' : '' }}>
                Golden Star ✨
            </option>            
        @endif
        @if ($name == 'design')
            @php
                $designs = \App\Models\Design::orderBy('name', 'asc')->get();
            @endphp
            @foreach ($designs as $design)
                <option value="{{ $design->id }}" {{ old($name, $value) == $design->id ? 'selected' : '' }}>
                    {{ $design->name }}
                </option>
            @endforeach
        @endif
        @if ($name == 'music')
            <option value="">No Music</option>
            <option value="YouTube" {{ old($name, $value) == 'YouTube' ? 'selected' : '' }}>YouTube</option>
            @php
                $musics = \App\Models\Music::orderBy('name', 'asc')->get();
            @endphp
            @foreach ($musics as $music)
                <option value="{{ $music->id }}" {{ old($name, $value) == $music->id ? 'selected' : '' }}>
                    {{ $music->name }}
                </option>
            @endforeach
        @endif
        @if ($name == 'user_id')
            @php
                $users = \App\Models\User::orderBy('name', 'asc')->get();
            @endphp
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ old($name, $value) == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        @endif
        @if ($name == 'status')
            <option value="0" {{ old($name, $value) == '0' ? 'selected' : '' }}>
                Unpaid
            </option>
            <option value="-1" {{ old($name, $value) == '-1' ? 'selected' : '' }}>
                Processing
            </option>
            <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                Paid
            </option>
        @endif
        @if ($name == 'side')
            <option value="bride" {{ old($name, $value) == 'bride' ? 'selected' : '' }}>
                Bride
            </option>
            <option value="groom" {{ old($name, $value) == 'groom' ? 'selected' : '' }}>
                Groom
            </option>
            <option value="both" {{ old($name, $value) == 'both' ? 'selected' : '' }}>
                Both (Groom)
            </option>
            <option value="both2" {{ old($name, $value) == 'both2' ? 'selected' : '' }}>
                Both (Bride)
            </option>
            <option value="duo" {{ old($name, $value) == 'duo' ? 'selected' : '' }}>
                Two Couples
            </option>
        @endif
        @if ($name == 'layout')
            <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                Layout 1
            </option>
            <option value="2" {{ old($name, $value) == '2' ? 'selected' : '' }}>
                Layout 2
            </option>
        @endif
        @if ($name == 'bank_name') 
            <option>-- Choose Bank --</option>  
            @foreach ($banklist as $item)
                <option value="{{ $item }}" {{ old($name, $value) == $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>                
            @endforeach
        @endif
        @if ($name == 'feature_status')
            <option value="0" {{ old($name, $value) == '0' ? 'selected' : '' }}>
                Disable
            </option>
            <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                Enable
            </option>
        @endif
        @if ($name == 'prayer') 
            <option value="1" {{ old($name, $value) == '1' ? 'selected' : '' }}>
                Doa 1
            </option>     
            <option value="2" {{ old($name, $value) == '2' ? 'selected' : '' }}>
                Doa 2
            </option>   
            <option value="3" {{ old($name, $value) == '3' ? 'selected' : '' }}>
                Doa 3
            </option>   
            <option value="4" {{ old($name, $value) == '4' ? 'selected' : '' }}>
                Doa 4
            </option>   
        @endif
        @if ($name == 'text_font')
            <option class="fontType-1" value="fontType-1" {{ old($name, $value) == 'fontType-1' ? 'selected' : '' }}>
                Tangerine
            </option>
            <option class="fontType-2" value="fontType-2" {{ old($name, $value) == 'fontType-2' ? 'selected' : '' }}>
                Cinzel Decorative
            </option>
            <option class="fontType-3" value="fontType-3" {{ old($name, $value) == 'fontType-3' ? 'selected' : '' }}>
                Great Vibes
            </option>
            <option class="fontType-4" value="fontType-4" {{ old($name, $value) == 'fontType-4' ? 'selected' : '' }}>
                Marck Script
            </option>
            <option class="fontType-5" value="fontType-5" {{ old($name, $value) == 'fontType-5' ? 'selected' : '' }}>
                Libre Caslon Text
            </option>
            <option class="fontType-6" value="fontType-6" {{ old($name, $value) == 'fontType-6' ? 'selected' : '' }}>
                Kaushan Script
            </option>
            <option class="fontType-7" value="fontType-7" {{ old($name, $value) == 'fontType-7' ? 'selected' : '' }}>
                La-Graziela
            </option>
            <option class="fontType-8" value="fontType-8" {{ old($name, $value) == 'fontType-8' ? 'selected' : '' }}>
                Julietta Messie
            </option>
            <option class="fontType-9" value="fontType-9" {{ old($name, $value) == 'fontType-9' ? 'selected' : '' }}>
                Hearthway
            </option>
        @endif
        @if ($name == 'language')
            <option value="ms" {{ old($name, $value) == 'ms' ? 'selected' : '' }}>
                Malay
            </option>
            <option value="en" {{ old($name, $value) == 'en' ? 'selected' : '' }}>
                English
            </option>
        @endif
        @if ($name == 'frame')
            @php
                $frames = \App\Models\Frame::all();
            @endphp
            @foreach ($frames as $frame)
                <option data-src="{{ asset('storage/' . $frame->file) }}" value="{{ $frame->id }}" {{ old($name, $value) == $frame->id ? 'selected' : '' }}>
                    {{ $frame->name }}
                </option>
            @endforeach
        @endif
    </select>
</div>
@if ($name == 'prayer')
    <div class="form-group">       
        <textarea class="form-control @error($name) is-invalid @enderror" onkeyup="countPrayer()" rows="5" name="{{ $name }}" id="prayer_input" maxlength="350">{{ old($name, $value) }}</textarea>
        <small id="char_count"></small>
    </div>
@endif
@if ($name == 'frame')
    <div class="form-group">       
        <img class="img-fluid pb-1" id="frame-img" width="250px" src="" alt="Photo"> 
    </div>
@endif
