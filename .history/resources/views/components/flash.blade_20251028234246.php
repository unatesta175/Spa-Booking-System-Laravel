@if (session()->has('success'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            })
        });
    </script>
@endif

@if (session()->has('success-center'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            Toast.fire({
                icon: 'success',
                title: "{{ session('success-center') }}"
            })
        });
    </script>
@endif

@if (session()->has('error-center'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            Toast.fire({
                icon: 'error',
                title: "{{ session('error-center') }}"
            })
        });
    </script>
@endif

@if (session()->has('success-center-2'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: false,
                position: 'center',
                showConfirmButton: true
            });
            Toast.fire({
                icon: 'success',
                text: "{{ session('success-center-2') }}"
            })
        });
    </script>
@endif

@if (session()->has('error'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            })
        });
    </script>
@endif

@if (session()->has('info'))
    <script>
        $(function() {
            var Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 4000
            });
            Toast.fire({
                icon: 'info',
                title: "{{ session('info') }}"
            })
        });
    </script>
@endif

<script>
    $(function() {
        var Toast2 = Swal.mixin({
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya',
            cancelButtonText: 'Tidak'
        });
        $(document).on('click', '.confirmDelete2', function(event) {
            var form =  $(this).closest("form");
            event.preventDefault();
            Toast2.fire({
                text: "Anda pasti untuk padam kad ini?",
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
        $(document).on('click', '.confirmCancel', function(event) {
            var form =  $(this).closest("form");
            event.preventDefault();
            Toast2.fire({
                text: "Are you sure you want to cancel this appointment?",
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
        $(document).on('click', '.confirmDeleteRsvp', function(event) {
            var form =  $(this).closest("form");
            event.preventDefault();
            Toast2.fire({
                text: "Anda pasti untuk padam RSVP ini?",
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
        $(document).on('click', '.confirmDeleteWishes', function(event) {
            var form =  $(this).closest("form");
            event.preventDefault();
            Toast2.fire({
                text: "Anda pasti untuk padam ucapan ini?",
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
        $(document).on('click', '.confirmDeleteWishlist', function(event) {
            var form =  $(this).closest("form");
            event.preventDefault();
            Toast2.fire({
                text: "Anda pasti untuk padam item ini?",
                icon: 'warning'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });
</script>
