@props(['title', 'name', 'value' => '', 'onchange' => '', 'required' => '', 'attribute' => '', 'tooltip' => ''])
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
        'Hong Leong Bank Berhad',
        'Hong Leong Islamic Bank Berhad',
        'HSBC Amanah Malaysia Berhad',
        'HSBC Bank Malaysia Berhad',
        'Industrial and Commercial Bank of China (Malaysia) Berhad',
        'Kuwait Finance House',
        'Maybank Berhad',
        'GX Bank',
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
    <label class="mb-0">{{ ucwords($title) }} {!! $required ? ('<span class="required">*</span>') : '' !!}</label>
    @if ($tooltip)
        <i class="ml-1 fa fa-question-circle text-info" data-toggle="tooltip" data-placement="top" title="{{ $tooltip }}"></i>        
    @endif
    @if ($name == 'music')
        <div class="row p-3">        
            <audio id="audio" class="w-100" style="height: 30px" controls controlsList="nodownload">
                <source id="player" src="" type="audio/mpeg">
            </audio>
        </div>
    @endif
    <select class="form-control form-control-sm select2 overflow-hidden" name={{ $name }} onchange="{{ $onchange }}" id="{{ $name }}">
        @if ($name == 'side')
            @php
                $design = App\Models\Design::find($attribute);
            @endphp
            <option value="groom" {{ old($name, $value) == 'groom' ? 'selected' : '' }}>
                Belah Pengantin Lelaki
            </option>
            <option value="bride" {{ old($name, $value) == 'bride' ? 'selected' : '' }}>
                Belah Pengantin Perempuan
            </option>
            <option value="both" {{ old($name, $value) == 'both' ? 'selected' : '' }}>
                Kedua-dua Belah Pihak (Lelaki)
            </option>
            <option value="both2" {{ old($name, $value) == 'both2' ? 'selected' : '' }}>
                Kedua-dua Belah Pihak (Perempuan)
            </option>
            @if ($design->layout == 1)
                <option value="duo" {{ old($name, $value) == 'duo' ? 'selected' : '' }}>
                    Dua Pasangan
                </option>                
            @endif
        @endif
        @if ($name == 'music')
            <option value="">- Pilih Musik -</option>
            <option value="">Tiada Musik</option>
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
        @if ($name == 'design')
            @php
                $designs = \App\Models\Design::all();
            @endphp
            @foreach ($designs as $design)
                <option value="{{ $design->id }}" {{ old($name, $value) == $design->id ? 'selected' : '' }}>
                    {{ $design->name }}
                </option>
            @endforeach
        @endif
        @if ($name == 'bank_name') 
            <option>-- Pilih Bank --</option>  
            @foreach ($banklist as $item)
                <option value="{{ $item }}" {{ old($name, $value) == $item ? 'selected' : '' }}>
                    {{ $item }}
                </option>                
            @endforeach
        @endif
        @if ($name == 'prayer') 
            <option value="1" {{ old($name, $value) == 'Ya Allah, berkatilah majlis perkahwinan ini, limpahkan baraqah dan rahmat kepada kedua mempelai ini, Kurniakanlah mereka zuriat yang soleh dan solehah. Kekalkanlah jodoh mereka di dunia dan di akhirat dan sempurnakanlah agama mereka dengan berkat ikatan ini.' ? 'selected' : '' }}>
                Doa 1
            </option>     
            <option value="2" {{ old($name, $value) == 'Ya Allah, berkatilah satukanlah hati kedua pasangan mempelai ini dengan iman, keyakinan dan tawakal kepadaMu, panjangkan umur mereka, lapangkanlah rezeki mereka, dekatlah mereka menuju kebaikan, jauhkanlah mereka dari keburukan, kurniakanlah mereka zuriat yang soleh dan solehah.' ? 'selected' : '' }}>
                Doa 2
            </option>   
            <option value="3" {{ old($name, $value) == 'Ya Allah, jadikanlah majlis ini majlis yang mendapat keberkatan dan keredhaanMu, kekalkanlah ikatan perkahwinan mereka sepanjang hayat, tetapkanlah kasih sayang antara mereka selagi tidak melebihi kasih padaMu.' ? 'selected' : '' }}>
                Doa 3
            </option>   
            <option value="4" {{ old($name, $value) == 'Ya Allah, kami memohon doa restumu, berkatilah majlis perkahwinan ini, berjalan dengan sempurna seperti mana yang Engkau kehendaki, dan semoga jodoh perkahwinan ini akan berkekalan buat selama-lamanya hingga ke akhir hayat.' ? 'selected' : '' }}>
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
                Bahasa Melayu
            </option>
            <option value="en" {{ old($name, $value) == 'en' ? 'selected' : '' }}>
                English
            </option>
        @endif
    </select>
    @if ($name == 'prayer')
        <div class="row pt-3 pl-3 pr-3">        
            <textarea class="form-control text-center @error($name) is-invalid @enderror" onkeyup="countPrayer()" rows="5" name="{{ $name }}" id="prayer_input" maxlength="350">{{ old($name, $value) }}</textarea>
            <small id="char_count"></small>
        </div>
    @endif
</div>