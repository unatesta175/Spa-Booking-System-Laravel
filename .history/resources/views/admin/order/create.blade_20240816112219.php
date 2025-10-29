@push('style')
    <link rel="stylesheet" href="{{ asset('card/css/fonts.css?id='.rand()) }}">    
    <!-- CodeMirror -->
    <link rel="stylesheet" href="{{ asset('plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/codemirror/theme/neat.css') }}">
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
@endpush
<x-admin.layout title="Create Order">
    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="card card-default">
                <div class="card-header">
                    <h3 class="card-title">Order Form</h3>
                </div>
                <!-- /.card-header -->
                <form method="POST" action="/admin/order/create" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <!-- Card Package -->
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="package" title="Card Package" />
                            </div> 
                        </div>
                        <!-- Partner Details -->
                        <h5>Bride & Groom</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="side" title="Event Side" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="text_font" title="Font Type" />
                            </div> 
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="groom_name" title="Groom Short Name" type="text" attribute="maxlength=12" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="groom_fullname" title="Groom Full Name" type="text" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="bride_name" title="Bride Short Name" type="text" attribute="maxlength=12" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="bride_fullname" title="Bride Full Name" type="text" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="father_fullname_1" title="Father Name" type="text" required="true" />
                                <x-form.input2 name="father_fullname_2" title="Father Name (Bride)" type="text" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="mother_fullname_1" title="Mother Name" type="text" required="true" />
                                <x-form.input2 name="mother_fullname_2" title="Mother Name (Bride)" type="text" />
                            </div>
                        </div>
                        <!-- Event Details -->
                        <h5 class="pt-3">Event Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="title" title="Event Title" type="text" value="Walimatulurus" attribute="maxlength=100" required="true" />
                                <x-form.input2 name="opening" title="Opening Phrase" type="textarea" value="ASSALAMUALAIKUM WBT & SALAM SEJAHTERA" attribute="maxlength=255" required="true" />
                                <x-form.input2 name="greeting" title="Greeting Phrase" type="textarea" value="Dengan penuh kesyukuran kehadrat Illahi, kami mempersilakan Dato'/Datin/Dr/Tuan/Puan/Encik/Cik ke walimatulurus anakanda kesayangan kami" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="date" title="Event Date" type="date" required="true" />
                                <x-form.input2 name="time_start" title="Event Start" type="time" required="true" />
                                <x-form.input2 name="time_end" title="Event End" type="time" required="true" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="location_name" title="Location Name" type="text" required="true" />
                                <x-form.input2 name="shared_link" title="Shared Google Maps Link" type="text" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="address" title="Location Address" type="textarea" required="true" />
                            </div>
                        </div>
                        <div class="row pb-3">
                            <div class="col-md-6">
                                <label>Event Contacts</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_1" title="Name" type="text" required="true" />
                                            <x-form.input3 name="phone_1" title="Phone Number" type="tel" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_2" title="Name" type="text" required="true" />
                                            <x-form.input3 name="phone_2" title="Phone Number" type="tel" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_3" title="Name" type="text" />
                                            <x-form.input3 name="phone_3" title="Phone Number" type="tel" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="name_4" title="Name" type="text" />
                                            <x-form.input3 name="phone_4" title="Phone Number" type="tel" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <label>Event Schedule</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_1" title="Time" type="time" value="10:00" required="true" />
                                            <x-form.input3 name="activity_1" title="Activity" type="text" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_2" title="Time" type="time" value="12:30" required="true" />
                                            <x-form.input3 name="activity_2" title="Activity" type="text" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_3" title="Time" type="time" value="16:30" />
                                            <x-form.input3 name="activity_3" title="Activity" type="text" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_4" title="Time" type="time" />
                                            <x-form.input3 name="activity_4" title="Activity" type="text" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="time_5" title="Time" type="time" />
                                            <x-form.input3 name="activity_5" title="Activity" type="text" />
                                        </div>
                                    </li>
                                </ul>
                            </div>                            
                        </div>                        
                        <!-- Other Details -->
                        <h5 class="pt-3">Other Details</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="design" title="Card Design" />
                                <div id="khat-picture" style="display: none">
                                    <label>Khat Picture</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="picture_khat" title="Khat Picture" type="file" accept="image/png, image/jpeg" />
                                    </div>
                                </div>
                                <div class="mb-3" id="custom-design" style="display: none">
                                    <label>Custom Design</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="custom_design" title="Custom Design" type="file" accept="image/png, image/jpeg" />
                                    </div>
                                    <label>Custom Background</label>
                                    <div class="input-group pb-3">
                                        <x-form.input3 name="custom_bg" title="Custom Background" type="file" accept="image/png, image/jpeg" />
                                    </div>
                                    <x-form.toggle title="Display Partner Info" name="display_info" />
                                    <x-form.toggle title="Display Info on Cover" name="display_cover" />
                                    <div class="pt-3">
                                        <x-form.input2 name="text_color" title="Text Color" type="color" />
                                        <x-form.input2 name="bg_color" title="Background Color" type="color" value="#ffffff" />
                                        <x-form.input2 name="particle_color" title="Particle Color" type="color" value="#ffffff"  />
                                    </div>
                                </div>
                                <x-form.select2 name="prayer" title="Prayer Selection" onchange="displayPrayer(this)"/>
                                <x-form.select2 name="frame" title="Frame Selection" onchange="displayFrame(this)" />
                                <x-form.input2 name="dress_code" title="Dress Code" type="text" attribute="maxlength=255" />
                                <x-form.input2 name="hashtag" title="Hashtag" type="text" attribute="maxlength=28" required="true" />
                                <x-form.input2 name="contact" title="Phone Number" type="tel" required="true" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="music" title="Background Music" onchange="selectMusic(this)"/>
                                <x-form.input2 name="youtube_link" title="YouTube Link" type="text" />
                                <label>Main Picture</label>
                                <div class="input-group pb-3">
                                    <x-form.input3 name="picture_main" title="Picture" type="file" accept="image/png, image/jpeg" />
                                </div>
                                <label>Gallery</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_1" title="Picture" type="file" accept="image/png, image/jpeg" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 pl-0 pr-0 pb-0">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_2" title="Picture" type="file" accept="image/png, image/jpeg" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 pl-0 pr-0 pb-3">
                                        <div class="input-group">
                                            <x-form.input3 name="picture_3" title="Picture" type="file" accept="image/png, image/jpeg" />
                                        </div>
                                    </li>
                                </ul>     
                            </div>
                        </div>
                        <!-- Money Gift -->
                        <h5 class="pt-3">Money Gift Details (Optional)</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="bank_name" title="Bank Name" />
                                <x-form.input2 name="account" title="Account Number" type="number" />
                            </div>
                            <div class="col-md-6">
                                <label>QR Code</label>
                                <div class="input-group pb-3">
                                    <x-form.input3 name="qr_code" title="QR Code" type="file" accept="image/png, image/jpeg" />
                                </div>
                            </div>
                        </div>
                        <!-- RSVP -->
                        <h5 class="pt-3">RSVP Details</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <x-form.toggle title="Time Slot?" name="rsvp_slot" value="0" />
                            </div>
                            <div class="col-md-6 mb-3">
                                <x-form.toggle title="Child Attendance?" name="rsvp_child" value="0" />
                            </div>
                            <div class="col-md-6 mb-3 d-none" id="slot-input">
                                <label class="mb-0">Slot 1</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_1" title="Label" attribute="maxlength=20" type="text" required="true" />
                                            <x-form.input3 name="slot_limit_1" title="Guest Limit" type="number" required="true" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_1" title="From (eg: 11:00 AM)" type="text" attribute="maxlength=8" required="true" />
                                            <x-form.input3 name="slot_end_1"   title="To (eg: 12:30 PM)" type="text" attribute="maxlength=8" required="true" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 2</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_2" title="Label" attribute="maxlength=20" type="text" />
                                            <x-form.input3 name="slot_limit_2" title="Guest Limit" type="number" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_2" title="From (eg: 12:30 PM)" attribute="maxlength=8" type="text" />
                                            <x-form.input3 name="slot_end_2"   title="To (eg: 2:00 PM)" attribute="maxlength=8" type="text" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 3</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_3" title="Label" attribute="maxlength=20" type="text" />
                                            <x-form.input3 name="slot_limit_3" title="Guest Limit" type="number" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_3" title="From (eg: 2:00 PM)" attribute="maxlength=8" type="text" />
                                            <x-form.input3 name="slot_end_3"   title="To (eg: 3:30 PM)" attribute="maxlength=8" type="text" />
                                        </div>
                                    </li>
                                </ul>
                                <label class="mt-2 mb-0">Slot 4</label>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_label_4" title="Label" attribute="maxlength=20" type="text" />
                                            <x-form.input3 name="slot_limit_4" title="Guest Limit" type="number" />
                                        </div>
                                    </li>
                                    <li class="list-group-item border-0 p-0">
                                        <div class="input-group">
                                            <x-form.input3 name="slot_start_4" title="From (eg: 3:30 PM)" attribute="maxlength=8" type="text" />
                                            <x-form.input3 name="slot_end_4"   title="To (eg: 5:00 PM)" attribute="maxlength=8" type="text" />
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="guest_max" title="RSVP Limit Overall" type="number" value="500" attribute="min=0" required="true" />
                                <x-form.input2 name="guest_limit" title="RSVP Limit Per Guest" type="number" value="5" attribute="min=1" required="true" />
                                <x-form.input2 name="rsvp_end" title="RSVP End Date" type="date" />
                            </div>
                        </div>
                        <!-- Settings -->
                        <h5 class="pt-3">Settings</h5>
                        <div class="row pb-3">
                            <div class="col-md-3">
                                <x-form.toggle title="Guestbook" name="guestbook" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="RSVP" name="rsvp" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="Money Gift" name="moneygift" />
                            </div>
                            <div class="col-md-3">
                                <x-form.toggle title="Wishlist" name="wishlist" value="0" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.select2 name="language" title="Language" />
                            </div>
                            <div class="col-md-6">
                                <x-form.select2 name="user_id" title="User" value="{{ Auth::user()->id }}" />
                            </div>
                        </div>
                        <!-- Additional Details -->
                       <h5 class="pt-3">Additional Details <span style="font-size: 16px">(Filled by admin)</span></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="google_maps" title="Google Maps Link " type="text" />
                            </div>
                            <div class="col-md-6">
                                <x-form.input2 name="waze" title="Waze Link" type="text" />
                            </div>
                        </div>                        
                        <div class="row">
                            <div class="col-md-6">
                                <x-form.input2 name="embed_map" title="Embeded Map Link" type="text" />
                            </div>
                            @can('superadmin')  
                                <div class="col-md-6">
                                    <x-form.select2 name="status" title="Payment Status" />
                                </div>
                            @endcan
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label id="style">Custom Style</label>
                                    <textarea id="codeMirrorCSS" class="form-control" name="style">{!! old('style') !!}</textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label id="style">Custom Script</label>
                                    <textarea id="codeMirrorJS" class="form-control" name="script">{!! old('script') !!}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer">
                        <x-button.submit name="Submit" />
                        <x-button.cancel name="Cancel" href="/admin/order" float="float-right" />
                    </div>
                </form>
            </div>
            <!-- /.card -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
</x-admin.layout>
