@guest
    @if (request()->is('/'))
        @push('script')
            <script>
                $.magnificPopup.open({
                    items: {
                        src: "#popup",
                        type: "inline",
                        fixedContentPos: true /* keep it false to avoid html tag shift with margin-right: 17px */,
                        fixedBgPos: true,
                        overflowY: "auto",
                        closeBtnInside: true,
                        preloader: false,
                        midClick: true,
                        removalDelay: 300,
                        mainClass: "my-mfp-slide-bottom",
                    }
                });
            </script>
        @endpush
        <div id="popup" class="p-0 lightbox-basic zoom-anim-dialog mfp-hide rounded">
            {{-- Login form --}}
            <div id="login-box" class="row d-block">
                <div class="col-lg-12">
                    <img class="img-fluid" src="{{ asset('main/images/popup.jpg') }}">            
                </div>
            </div> <!-- end of row -->
        </div>    
    @endif
@endguest
