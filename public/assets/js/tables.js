$(function () {
    $("#table1")
        .DataTable({
            paging: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: false,
            responsive: true,
            language: {
                paginate: {
                    previous: '<span class="fa fa-angle-left"></span>',
                    next: '<span class="fa fa-angle-right"></span>'
                }
            },
            dom: 'lBfrtip',  // Enable buttons extension
            buttons: [
                'copy',       // Copy to clipboard
                'csv',        // Export to CSV
                'excel',      // Export to Excel
                'pdf',        // Export to PDF
                'print',      // Print table
                'colvis'      // Column visibility
            ]
        })
        .buttons()
        .container()
        .appendTo("#table1_wrapper .col-md-6:eq(0)");
});

$(function () {
    $("#table2")
        .DataTable({
            paging: true,
            lengthChange: true,
            ordering: true,
            info: true,
            autoWidth: false,
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.childRowImmediate
                }
            },
            language: {
                paginate: {
                    previous: '<span class="fa fa-angle-left"></span>',
                    next: '<span class="fa fa-angle-right"></span>'
                }
            }
        })
        .buttons()
        .container()
        .appendTo("#table1_wrapper .col-md-6:eq(0)");
});

$("#orderTable")
    .DataTable({
        ajax: ["/admin/order", "/affiliate/order", "/vendor/order"],
        deferRender: true,
        columns: [
            { data: "order_id" },
            { data: "created_date" },
            { data: "name" },
            { data: "contact" },
            { data: "date" },
            { data: "price" },
            { data: "code" },
            {
                data: null,
                render: function (data, type, full, meta) {
                    if (data.event_id) {
                        return (`
                            <span class="badge ${ data.status == 1 ? 'bg-success' : (data.status == -1 ? 'bg-warning' : 'bg-danger') }">
                                ${ data.status == 1 ? 'Paid' : (data.status == -1 ? 'Processing' : 'Unpaid') }
                            </span>
                        `)
                    } else {
                        return (`
                            <span class="badge bg-warning">
                                Deleted
                            </span>
                        `)
                    }
                },
            },
            {
                data: null,
                render: function (data, type, full, meta) {
                    if (data.event_id) {
                        return (`
                            <a href="/${ data.slug }" target="_blank">
                                <span class="badge bg-info">
                                    <i class="fa fa-play"></i> Digital Card
                                </span>
                            </a>
                            &nbsp;
                            <span class="badge bg-warning">
                                <i class="fa fa-eye" data-toggle="tooltip" title="Viewers"></i>
                                ${ data.viewer }
                            </span>
                        `)
                    } else {
                        return (``)
                    }
                },
            },
            {
            data: null,
            center: false,
            visible: ($('#userRole').val() == 'Superadmin' || $('#userRole').val() == 'Admin') ? true : false,
            render: function (data, type, row) {
                if (data.event_id) {
                    return (`
                        <form method="POST" action="/admin/order/${ data.event_id }">
                            <input type="hidden" name="_token" value="${ $('meta[name="csrf-token"]').attr("content") }">
                            <input type="hidden" name="_method" value="DELETE">
                            <div class="btn-group">
                                <button type="button" class="btn btn-xs btn-default"
                                    data-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-clipboard"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right" style="">
                                    <li>
                                        <a class="dropdown-item" onclick="copyOrderInfo('${ data.id }')" href="javascript:void(0)">
                                            Copy Order Info
                                        </a>
                                        <textarea id="orderInfo${ data.id }" hidden>${ data.orderInfo }</textarea>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" onclick="copySalesOrder('${ data.id }')" href="javascript:void(0)">
                                            Copy Sales Order
                                        </a>
                                        <textarea id="salesOrder${ data.id }" hidden>${ data.salesOrder }</textarea>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" onclick="copyInvitation('${ data.id }')" href="javascript:void(0)">
                                            Copy Invitation
                                        </a>
                                        <textarea id="invitation${ data.id }" hidden>${ data.invitation }</textarea>
                                    </li>
                                </ul>
                                <a href="/admin/order/rsvp/${ data.order_id }"
                                    role="button" class="btn btn-xs btn-default"
                                    data-toggle="tooltip" title="RSVP">
                                    <i class="fas fa-book"></i>
                                </a>
                                <a href="/admin/order/guestbook/${ data.order_id }"
                                    role="button" class="btn btn-xs btn-default"
                                    data-toggle="tooltip" title="Guestbook">
                                    <i class="fas fa-address-book"></i>
                                </a>
                                <a href="/admin/order/edit/${ data.order_id }"
                                    role="button" class="btn btn-xs btn-default"
                                    data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="submit"
                                    class="btn btn-xs btn-default confirmDeleteOrder"
                                    data-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </form>
                    `)
                } else {
                    return (``)
                }
            },
        },
    ],
    paging: true,
    lengthChange: true,
    ordering: true,
    info: true,
    autoWidth: false,
    responsive: true,
    language: {
        paginate: {
            previous: '<span class="fa fa-angle-left"></span>',
            next: '<span class="fa fa-angle-right"></span>'
        }
    }
    })
    .buttons()
    .container()
    .appendTo("#orderTable_wrapper .col-md-6:eq(0)");

    $("#auditTable")
    .DataTable({
        ajax: ["/admin/audit"],
        deferRender: true,
        columns: [
            {
                data: "id",
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: "user" },
            { data: "action" },
            { data: "url" },
            { data: "ip" },
            {
                data: "created_at",
                center: true,
                render: function (data, type, full, meta) {
                    return (new Date(data)).toLocaleString();
                }
            },
        ],
        paging: true,
        lengthChange: true,
        ordering: true,
        info: true,
        autoWidth: false,
        responsive: true,
        language: {
            paginate: {
                previous: '<span class="fa fa-angle-left"></span>',
                next: '<span class="fa fa-angle-right"></span>'
            }
        }
    })
    .buttons()
    .container()
    .appendTo("#auditTable_wrapper .col-md-6:eq(0)");
