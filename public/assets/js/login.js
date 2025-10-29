$("#register-btn, #login-btn").click(function (e) {
    e.preventDefault();
    if ($("#forgot-box").hasClass("d-block")) {
        $("#login-box").toggleClass("d-block d-none");
        $("#forgot-box").toggleClass("d-block d-none");
    } else {
        $("#login-box").toggleClass("d-block d-none");
        $("#register-box").toggleClass("d-block d-none");
    }
});

$("#forgot-btn").click(function (e) {
    e.preventDefault();
    $("#login-box").toggleClass("d-block d-none");
    $("#forgot-box").toggleClass("d-block d-none");
});

$("#login-form").submit(function (e) {
    e.preventDefault();
    const loading = $("i", this);
    loading.addClass("fa fa-circle-notch fa-spin mr-1");
    $.ajax({
        url: $(this).attr("action"),
        method: $(this).attr("method"),
        data: new FormData(this),
        processData: false,
        dataType: "json",
        contentType: false,
        success: function (data) {
            if (data) {
                window.location.href = "/";
            } else {
                $("#login-error").addClass("d-block");
                $("#login-error").removeClass("d-none");
            }
            loading.removeClass("fa fa-circle-notch fa-spin mr-1");
        },
    });
});


$("#register-form").submit(function (e) {
    e.preventDefault();
    $.ajax({
        url: $(this).attr("action"),
        method: $(this).attr("method"),
        data: new FormData(this),
        processData: false,
        dataType: "json",
        contentType: false,
        success: function (data) {
            if (data.success) {
                // Show the success message with SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: data.success,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                }).then(() => {
                    // Optionally redirect after showing the toast
                    window.location.href = "/";
                });} else if (data.error) {
                // Handle validation errors
                const errors = ["email", "password"];
                errors.forEach((item) => {
                    $(`#${item}-error`).addClass("d-none");
                    if (data.error[item]) {
                        $(`#${item}-error`).removeClass("d-none");
                        $(`#${item}-error`).text(data.error[item].join(', '));
                    }
                });
            }
        },
    });
});





$("#forgot-form").submit(function (e) {
    e.preventDefault();
    const loading = $("i", this);
    loading.addClass("fa fa-circle-notch fa-spin ms-2");
    $.ajax({
        url: $(this).attr("action"),
        method: $(this).attr("method"),
        data: new FormData(this),
        processData: false,
        dataType: "json",
        contentType: false,
        success: function (data) {
            if (data) {
                $("#login-btn").trigger("click");
                $(".mfp-close").trigger("click");
                success();
                $("#forgot-form")[0].reset();
                $("#forgot-error").addClass("d-none");
            } else {
                $("#forgot-error").removeClass("d-none");
            }
            loading.removeClass("fa fa-circle-notch fa-spin ms-2");
        },
    });
});

function success() {
    var Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 4000
    });
    Toast.fire({
        icon: "success",
        title: "Email for password reset has been sent. Please check your email.",
    });
}


