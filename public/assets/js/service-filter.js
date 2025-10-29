$(document).ready(function() {
    $('#categoryFilter').on('change', function() {
        var categoryId = $(this).val();

        $.ajax({
            url: publicserviceindex, // The route to your indexPublic function
            method: 'GET',
            data: { category_id: categoryId },
            success: function(data) {
                $('#serviceList').html(data);
            },
            error: function(xhr) {
                console.error("An error occurred: " + xhr.status + " " + xhr.statusText);
            }
        });
    });
});

$(document).on('click', '.pagination a', function(event) {
    event.preventDefault();

    var page = $(this).attr('href').split('page=')[1];
    var categoryId = $('#categoryFilter').val();

    $.ajax({
        url: publicserviceindex,
        method: 'GET',
        data: {
            category_id: categoryId,
            page: page
        },
        success: function(data) {
            $('#serviceList').html(data);
        },
        error: function(xhr) {
            console.error("An error occurred: " + xhr.status + " " + xhr.statusText);
        }
    });
});



