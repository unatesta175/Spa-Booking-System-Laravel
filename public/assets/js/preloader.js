(function ($) {
    "use strict";

    /* Preloader */
    $(window).on("load", function () {
        var preloaderFadeOutTime = 500;
        function hidePreloader() {
            console.log("Attempting to hide the preloader"); // Log to check if this runs
            var preloader = $(".spinner-wrapper");

            // Force the spinner to hide after 3 seconds
            setTimeout(function () {
                console.log("Hiding the preloader after 3 seconds"); // Log to check setTimeout
                preloader.fadeOut(preloaderFadeOutTime, function() {
                    console.log("Preloader has been faded out"); // Log after fade out
                });
            }, 3000); // 3 seconds
        }

        hidePreloader(); // Call the function to start the process
    });

})(jQuery);
