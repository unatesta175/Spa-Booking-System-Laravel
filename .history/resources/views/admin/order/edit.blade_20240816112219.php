@push('style')
    <link rel="stylesheet" href="{{ asset('card/css/fonts.css?id='.rand()) }}">    
    <!-- CodeMirror -->
    <link rel="stylesheet" href="{{ asset('plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/codemirror/theme/neat.css') }}">

    <style>
        .convert-button { 
            position: absolute; 
            top: 45%; 
            right: 15px; 
            border: none; 
            background: none; 
            cursor: pointer; 
        } 
    </style>
@endpush
@push('script')
    <!-- CodeMirror -->
    <script src="{{ asset('plugins/codemirror/codemirror.js') }}"></script>
    <script src="{{ asset('plugins/codemirror/mode/css/css.js') }}"></script>
    <script src="{{ asset('plugins/codemirror/mode/javascript/javascript.js') }}"></script>

    <script>
        CodeMirror.fromTextArea(document.getElementById("codeMirrorCSS"), {
            mode: "text/css",
            theme: "neat"
        });
        CodeMirror.fromTextArea(document.getElementById("codeMirrorJS"), {
            mode: "javascript",
            theme: "neat"
        });
    </script>

    <script src="{{ asset('dist/js/rumitojawi.js?id='.rand()) }}"></script>

    <script>
        if($( "#design option:selected" ).text().includes("Traditional")) {
            $('#groom_name').after(`
                <button type="button" class="convert-button" onclick="convertJawi('groom_name')"> 
                    <i class="fas fa-exchange-alt"></i> 
                </button> 
            `)
            $('#bride_name').after(`
                <button type="button" class="convert-button" onclick="convertJawi('bride_name')"> 
                    <i class="fas fa-exchange-alt"></i> 
                </button> 
            `)
        }

        $(document).ready(function () {
            $(window).scrollTop({{ session('scroll-position') }})
        })
        
        $(window).on( "scroll", function() {
            $('input[name="scroll-position"]').val(Math.round($(window).scrollTop()))
        });
    </script>
@endpush
<x-admin.layout title="Edit Order">
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Order Form</h3>
                </div>
                <!-- /.card-header -->
                <form method="POST" action="/admin/order/edit/{{ $order->order_id }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="scroll-position" value="">
                    <div class="card-body">
                        <!-- Card Package -->
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="package" title="Card Package" attribute="{{ auth()->user()->role == 'Superadmin' ? '' : 'disabled' }}" value="{{ $order->package }}" />
                            </div> 
                            @can('superadmin')  
                                <div class="col-md-6">
                                    <x-form.input2 name="price" title="Price" type="number" value="{{ $order->price }}" />
                                </div>
                            @endcan
                        </div>
                        <h5>Order Details</h5>
                        <div class="row">                            
                            <div class="col-md-6">
                                <x-form.input2 name="" title="Order ID" type="text" attribute="disabled" value="{{ $order->order_id }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="" title="Customer Name" type="text" attribute="disabled" value="{{ $order->user->name }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="" title="Order Created" type="text" attribute="disabled" value="{{ Carbon\Carbon::parse($order->created_at)->format('m-d-Y h:s A') }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="" title="Order Updated" type="text" attribute="disabled" value="{{ Carbon\Carbon::parse($order->updated_at)->format('m-d-Y h:s A') }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="" title="Payment Date" type="text" attribute="disabled" value="{{ $order->payment_date ? Carbon\Carbon::parse($order->payment_date)->format('m-d-Y h:s A') : '' }}" />
                            </div>
                        </div>
                        <!-- Partner Details -->
                        <h5 class="pt-3">Bride & Groom</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="side" title="Event Side" value="{{ $event->side }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="text_font" title="Font Type" value="{{ $event->setting->text_font }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="groom_name" title="Groom Short Name" type="text" value="{{ $event->partner->groom_name }}" attribute="maxlength=12" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="groom_fullname" title="Groom Full Name" type="text" value="{{ $event->partner->groom_fullname }}" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="bride_name" title="Bride Short Name" type="text" value="{{ $event->partner->bride_name }}" attribute="maxlength=12" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="bride_fullname" title="Bride Full Name" type="text" value="{{ $event->partner->bride_fullname }}" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="father_fullname_1" title="Father Name" type="text" value="{{ $event->partner->father_fullname_1 }}" required="true" />
                                <x-form.input2 name="father_fullname_2" title="Father Name (Bride)" type="text" value="{{ $event->partner->father_fullname_2 }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="mother_fullname_1" title="Mother Name" type="text" value="{{ $event->partner->mother_fullname_1 }}" required="true" />
                                <x-form.input2 name="mother_fullname_2" title="Mother Name (Bride)" type="text" value="{{ $event->partner->mother_fullname_2 }}" />
                            </div>
                        </div>
                        <!-- Event Details -->
                        <h5 class="pt-3">Event Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="title" title="Event Title" type="text" value="{!! $event->title !!}" attribute="maxlength=100" required="true" />
                                <x-form.input2 name="opening" title="Opening Phrase" type="textarea" value="{!! $event->opening !!}" attribute="maxlength=255" required="true" />
                                <x-form.input2 name="greeting" title="Greeting Phrase" type="textarea" value="{!! $event->greeting !!}" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="date" title="Event Date" type="date" value="{{ $event->date }}" required="true" />
                                <x-form.input2 name="time_start" title="Event Start" type="time" value="{{ $event->time_start }}" required="true" />
                                <x-form.input2 name="time_end" title="Event End" type="time" value="{{ $event->time_end }}" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="location_name" title="Location Name" type="text" value="{{ $event->location->location_name }}" required="true" />
                                <x-form.input2 name="shared_link" title="Shared Google Maps Link" type="text" value="{{ $event->location->shared_link }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="address" title="Location Address" type="textarea" value="{{ $event->location->address }}" required="true" />
                            </div>
                        </div>
                        <div class="row pb-3">
                            <div class="col-md-6">
                                <label>Event Contacts</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_1" title="Name" type="text" value="{{ $event->contact->name_1 }}" required="true" />
                                            <x-form.input3 name="phone_1" title="Phone Number" type="tel" value="{{ $event->contact->phone_1 }}" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_2" title="Name" type="text" value="{{ $event->contact->name_2 }}" required="true" />
                                            <x-form.input3 name="phone_2" title="Phone Number" type="tel" value="{{ $event->contact->phone_2 }}" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_3" title="Name" type="text" value="{{ $event->contact->name_3 }}" />
                                            <x-form.input3 name="phone_3" title="Phone Number" type="tel" value="{{ $event->contact->phone_3 }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_4" title="Name" type="text" value="{{ $event->contact->name_4 }}" />
                                            <x-form.input3 name="phone_4" title="Phone Number" type="tel" value="{{ $event->contact->phone_4 }}" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <label>Event Schedule</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_1" title="Time" type="time" value="{{ $event->schedule->time_1 }}" required="true" />
                                            <x-form.input3 name="activity_1" title="Activity" type="text" value="{{ $event->schedule->activity_1 }}" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_2" title="Time" type="time" value="{{ $event->schedule->time_2}}" required="true" />
                                            <x-form.input3 name="activity_2" title="Activity" type="text" value="{{ $event->schedule->activity_2 }}" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_3" title="Time" type="time" value="{{ $event->schedule->time_3 }}" />
                                            <x-form.input3 name="activity_3" title="Activity" type="text" value="{{ $event->schedule->activity_3 }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_4" title="Time" type="time" value="{{ $event->schedule->time_4 }}" />
                                            <x-form.input3 name="activity_4" title="Activity" type="text" value="{{ $event->schedule->activity_4 }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_5" title="Time" type="time" value="{{ $event->schedule->time_5 }}" />
                                            <x-form.input3 name="activity_5" title="Activity" type="text" value="{{ $event->schedule->activity_5 }}" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <!-- Other Details -->
                        <h5 class="pt-3">Other Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="design" title="Card Design" value="{{ $event->design_id }}" />
                                <div id="khat-picture" style="display: none">
                                    <label>Khat Picture</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="picture_khat" title="Khat Picture" type="file" accept="image/png, image/jpeg" value="{{ $event->picture_khat }}" />
                                    </div>
                                </div>
                                <div class="mb-3" id="custom-design" style="display: none">
                                    <label>Custom Design</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="custom_design" title="Custom Design" type="file" accept="image/png, image/jpeg" value="{{ $event->custom_design }}" />
                                    </div>
                                    <label>Custom Background</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="custom_bg" title="Custom Background" type="file" accept="image/png, image/jpeg" value="{{ $event->custom_bg }}" />
                                    </div>
                                    <x-form.toggle title="Display Partner Info" name="display_info" value="{{ $event->setting->display_info }}" />
                                    <x-form.toggle title="Display Info on Cover" name="display_cover" value="{{ $event->setting->display_cover }}" />
                                    <div class="pt-3">
                                        <x-form.input2 name="text_color" title="Text Color" type="color" value="{{ $event->setting->text_color }}" />
                                        <x-form.input2 name="bg_color" title="Background Color" type="color" value="{{ $event->setting->bg_color ?? '#ffffff' }}" />
                                        <x-form.input2 name="particle_color" title="Particle Color" type="color" value="{{ $event->setting->particle_color ?? '#ffffff' }}" />
                                    </div>
                                </div>
                                <x-form.input2 name="prayer" title="Prayer" type="textarea" value="{{ $event->prayer }}" attribute="maxlength=350 id=prayer_input onkeyup=countPrayer()" />
                                <x-form.select2 name="frame" title="Frame Selection" onchange="displayFrame(this)" value="{{ $event->frame ? $event->frame->id : '' }}" />                            
                                <x-form.input2 name="dress_code" title="Dress Code" type="text" value="{{ $event->dress_code }}" attribute="maxlength=255" />
                                <x-form.input2 name="hashtag" title="Hashtag" type="text" value="{{ $event->hashtag }}" attribute="maxlength=28" required="true" />
                                <x-form.input2 name="contact" title="Phone Number" type="tel" value="{{ $order->contact }}" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="music" title="Background Music" value="{{ $event->music_id ? $event->music_id : ($event->youtube_link ? 'YouTube' : '') }}" onchange="selectMusic(this)" />
                                <x-form.input2 name="youtube_link" title="YouTube Link" type="text" value="{{ $event->youtube_link }}" />
                                <label>Main Picture</label>
                                <div class="input-group pb-3">
                                    <x-form.input3 name="picture_main" title="Main Picture" type="file" accept="image/png, image/jpeg" value="{{ $event->picture_main }}" />
                                </div>
                                <label>Gallery</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_1" title="Picture" type="file" accept="image/png, image/jpeg" value="{{ $event->gallery->picture_1 }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 pl-0 pr-0 pb-0">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_2" title="Picture" type="file" accept="image/png, image/jpeg" value="{{ $event->gallery->picture_2 }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 pl-0 pr-0 pb-3">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_3" title="Picture" type="file" accept="image/png, image/jpeg" value="{{ $event->gallery->picture_3 }}" />
                                        </div>
                                    </li>
                                </ul>                          
                            </div>
                        </div>                        
                        <!-- Money Gift -->
                        <h5 class="pt-3">Money Gift Details (Optional)</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="bank_name" title="Bank Name" value="{{ isset($event->bank->bank_name) ? $event->bank->bank_name : '' }}" />
                                <x-form.input2 name="account" title="Account Number" type="number" value="{{ isset($event->bank->account) ? $event->bank->account : '' }}" />
                            </div>
                            <div class="col-md-6">
                                <label>QR Code</label>
                                <div class="input-group pb-3">
                                    <x-form.input3 name="qr_code" title="QR Code" type="file" accept="image/png, image/jpeg" value="{{ isset($event->bank->qr_code) ? $event->bank->qr_code : '' }}" />
                                </div>
                            </div>
                        </div>
                        <!-- RSVP -->
                        <h5 class="pt-3">RSVP Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <x-form.toggle title="Time Slot?" name="rsvp_slot" value="{{ isset($event->setting->rsvp_slot) ? $event->setting->rsvp_slot : '1' }}" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <x-form.toggle title="Child Attendance?" name="rsvp_child" value="{{ isset($event->setting->rsvp_child) ? $event->setting->rsvp_child : '1' }}" />
                            </div>
                            <div class="col-md-6 mb-3 d-none" id="slot-input">
                                <label class="mb-0">Slot 1</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_1" title="Label" attribute="maxlength=20" type="text" value="{{ $slots['slot_label_1'] }}" required="true" />
                                            <x-form.input3 name="slot_limit_1" title="Guest Limit" type="number" value="{{ $slots['slot_limit_1'] }}" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_1" title="From (eg: 11:00 AM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_start_1'] }}" required="true" />
                                            <x-form.input3 name="slot_end_1"   title="To (eg: 12:30 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_end_1'] }}" required="true" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 2</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_2" title="Label" attribute="maxlength=20" type="text" value="{{ $slots['slot_label_2'] }}" />
                                            <x-form.input3 name="slot_limit_2" title="Guest Limit" type="number" value="{{ $slots['slot_limit_2'] }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_2" title="From (eg: 12:30 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_start_2'] }}" />
                                            <x-form.input3 name="slot_end_2"   title="To (eg: 2:00 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_end_2'] }}" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 3</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_3" title="Label" attribute="maxlength=20" type="text" value="{{ $slots['slot_label_3'] }}" />
                                            <x-form.input3 name="slot_limit_3" title="Guest Limit" type="number" value="{{ $slots['slot_limit_3'] }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_3" title="From (eg: 2:00 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_start_3'] }}" />
                                            <x-form.input3 name="slot_end_3"   title="To (eg: 3:30 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_end_3'] }}" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 4</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_4" title="Label" attribute="maxlength=20" type="text" value="{{ $slots['slot_label_4'] }}" />
                                            <x-form.input3 name="slot_limit_4" title="Guest Limit" type="number" value="{{ $slots['slot_limit_4'] }}" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_4" title="From (eg: 3:30 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_start_4'] }}" />
                                            <x-form.input3 name="slot_end_4"   title="To (eg: 5:00 PM)" type="text" attribute="maxlength=8" value="{{ $slots['slot_end_4'] }}" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="guest_max" title="RSVP Limit Overall" type="number" value="{{ $event->guest_max }}" attribute="min=0" required="true" />                                
                                <x-form.input2 name="guest_limit" title="RSVP Limit Per Guest" type="number" value="{{ $event->guest_limit }}" attribute="min=1" required="true" />    
                                <x-form.input2 name="rsvp_end" title="RSVP End Date" type="date" value="{{ $event->rsvp_end }}" />  
                            </div>
                        </div>
                        <!-- Settings -->
                        <h5 class="pt-3">Settings</h5>
                        <div class="row pb-3">
                            <div class="col-md-3">
                                <x-form.toggle title="Guestbook" name="guestbook" value="{{ isset($event->setting->guestbook) ? $event->setting->guestbook : '1' }}" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="RSVP" name="rsvp" value="{{ isset($event->setting->rsvp) ? $event->setting->rsvp : '1' }}" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="Money Gift" name="moneygift" value="{{ isset($event->setting->moneygift) ? $event->setting->moneygift : '1' }}" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="Wishlist" name="wishlist" value="{{ isset($event->setting->wishlist) ? $event->setting->wishlist : '1' }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="language" title="Language" value="{{ $event->setting->language }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="user_id" title="User" value="{{ $event->order->user_id }}" />
                            </div>
                        </div>
                        <!-- Additional Details -->
                       <h5 class="pt-3">Additional Details <span style="font-size: 16px">(Filled by admin)</span></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="google_maps" title="Google Maps Link " type="text" value="{{ $event->location->google_maps }}" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="waze" title="Waze Link" type="text" value="{{ $event->location->waze }}" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="embed_map" title="Embeded Map Link" type="text" value="{{ $event->location->embed_map }}" />
                            </div>
                            @can('superadmin')  
                                <div class="col-md-6">
                                    <x-form.input2 name="slug" title="Slug" type="text" value="{{ $event->slug }}" />
                                </div>                                
                            @endcan
                        </div>
                        <div class="row">
                            @can('superadmin')  
                                <div class="col-md-6">
                                    <x-form.select2 name="status" title="Payment Status" value="{{ $order->status }}" />
                                </div>                                
                            @endcan
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label id="style">Custom Style</label>
                                    <textarea id="codeMirrorCSS" class="form-control" name="style">{!! old('style', $order->event->setting->style) !!}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label id="style">Custom Script</label>
                                    <textarea id="codeMirrorJS" class="form-control" name="script">{!! old('script', $order->event->setting->script) !!}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <x-button.submit name="Save" />
                        <x-button.cancel name="Cancel" href="/admin/order" float="float-right" />
                    </div>
                </form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/picture_main" id="picture_main_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/picture_khat" id="picture_khat_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/picture_1" id="picture_1_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/picture_2" id="picture_2_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/picture_3" id="picture_3_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/qr_code" id="qr_code_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/custom_design" id="custom_design_delete_form">@csrf @method('DELETE')</form>
                <form method="POST" action="/admin/order/image/{{ $event->id }}/custom_bg" id="custom_bg_delete_form">@csrf @method('DELETE')</form>
            </div>
            <!-- /.card -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</x-admin.layout>
