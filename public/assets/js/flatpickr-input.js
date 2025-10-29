flatpickr('#date', {
    dateFormat: 'Y-m-d', // Date format (Year-Month-Day)
    minDate: 'today', // Minimum selectable date (today's date)
    // defaultDate: new Date(), // Default date selected (today's date)
    altInput: true, // Enable alternate input field (to display formatted date)
    altFormat: 'F j, Y', // Date format for alternate input field (e.g., January 1, 2023)
    // enableTime: false, // Enable time selection
    // time_24hr: false, // Use 24-hour time format
    // hourIncrement: 1, // Increment value for hours
    // minuteIncrement: 5, // Increment value for minutes
    // allowInput: true, // Allow manual input of date
    disableMobile: false, // Disable Flatpickr on mobile devices
    inline: false, // Display Flatpickr inline instead of in a dropdown
    mode: 'single', // Date selection mode ('single', 'multiple', or 'range')
    // weekNumbers: true, // Display week numbers
    appendTo: document.body, // Specify parent element for Flatpickr calendar
    plugins: [], // Array of additional plugins to enable
    locale: 'ms', // Locale for language and date formatting
    // wrap: false, // Wrap input field with Flatpickr container
    clickOpens: true, // Clicking on input field opens the calendar
    // disable: [
    //     function (date) {
    //         // Return true to disable Tuesdays
    //         return (date.getDay() === 2); // 0: Sunday, 1: Monday, ..., 6: Saturday
    //     }
    // ],
    onChange: function(selectedDates, dateStr, instance) {
        // Callback function when date is changed
        console.log('Selected Date:', dateStr);
    },
    onClose: function(selectedDates, dateStr, instance) {
        // Callback function when calendar is closed
        console.log('Flatpickr Closed');
    },
    onOpen: function(selectedDates, dateStr, instance) {
        // Callback function when calendar is opened
        console.log('Flatpickr Opened');
    },
    onReady: function(selectedDates, dateStr, instance) {
        // Callback function when Flatpickr is initialized and ready
        console.log('Flatpickr Ready');
    },
    onMonthChange: function(selectedDates, dateStr, instance) {
        // Callback function when month changes
        console.log('Month Changed');
    },
    onYearChange: function(selectedDates, dateStr, instance) {
        // Callback function when year changes
        console.log('Year Changed');
    },
    onOpen: function(selectedDates, dateStr, instance) {
        // Callback function when calendar is opened
        console.log('Flatpickr Opened');
    },
    onError: function(err) {
        // Callback function for error handling
        console.error(err);
    },
    onValueUpdate: function(selectedDates, dateStr, instance) {
        // Callback function when value is updated
        console.log('Value Updated');
    }
});
