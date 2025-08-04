$(function () {
    $("#transaction_equipment_quantity").prop("readonly", true);
    $("#transaction_markup").prop("readonly", true);

    $("#transaction_markup").val("");

    $("#save_item_btn").click(function () {
        $("#add_transaction_form").val(1);
        $("#form_add_transaction").validate({
            rules: {
                transaction_equipment: {
                    required: true,
                },
                transaction_equipment_quantity: {
                    required: true,
                },
                transaction_markup: {
                    required: true,
                },
            },
            messages: {
                transaction_equipment: {
                    required: "Required",
                },
                transaction_equipment_quantity: {
                    required: "Required",
                },
                transaction_markup: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add transaction?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveTransactionController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_transaction").serialize(),
                            dataType: "json",
                            success: function (response) {
                                if (response.status != 1) {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            window.location.href = "transactions";
                                        }
                                    });
                                }
                            },
                        });
                    } else {
                        swal({
                            title: "Process has been cancelled",
                            icon: "error",
                            closeOnClickOutside: false,
                        });
                    }
                });
            },
        });
    });

    $("#transaction_equipment").change(function () {
        var get_url = "app/CreditControl/SelectItemController";

        var inventory_id = $(this).val();

        $("#transaction_equipment_total_price").val("");
        $("#transaction_markup").val("");
        $("#transaction_accumulated_amount").val("");
        $("#transaction_equipment_quantity").val("");

        $("#transaction_equipment_quantity").prop("readonly", false);
        $("#transaction_markup").prop("readonly", false);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                item_details: 1,
                inventory_id: inventory_id,
            },
            dataType: "json",
            success: function (data) {
                $("#item_id").val(data.item_id);
                $("#inventory_id").val(data.inventory_id);
                $("#transaction_equipment_description").val(data.description);
                $("#transaction_equipment_available_stocks").val(data.quantity);
                $("#transaction_equipment_price").val(data.price);

                $("#transaction_equipment_quantity").keyup(function () {
                    var quantity = $(this).val();

                    var price = $("#transaction_equipment_price").val();

                    $("#transaction_equipment_total_price").val(
                        parseFloat(quantity * price).toFixed(2)
                    );

                    var markup_value = $("#transaction_markup").val();

                    var amount =
                        parseInt($("#transaction_equipment_price").val()) +
                        parseInt(markup_value);

                    $("#transaction_accumulated_amount").val(
                        parseFloat(amount * $(this).val()).toFixed(2)
                    );

                    if (
                        $(this).val() > $("#transaction_equipment_available_stocks").val()
                    ) {
                        swal({
                            title: "Quantity cannot be greater than available stocks",
                            icon: "warning",
                            closeOnClickOutside: false,
                        }).then((willConfirmed) => {
                            if (willConfirmed) {
                                $("#transaction_equipment_quantity").val("");
                                $("#transaction_equipment_total_price").val("");
                                $("#transaction_markup").val(0);
                                $("#transaction_accumulated_amount").val("");
                            }
                        });
                    }
                });

                $("#transaction_markup").keyup(function () {

                    var markup_value = $("#transaction_markup").val();

                    var amount =
                        parseInt($("#transaction_equipment_price").val()) +
                        parseInt(markup_value);

                    $("#transaction_accumulated_amount").val(
                        parseFloat(
                            amount * $("#transaction_equipment_quantity").val()
                        ).toFixed(2)
                    );
                });
            },
        });
    });

    $(".mark-as-delivered").click(function () {
        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $("#btn_update_transaction").attr("class", "btn btn-md btn-success");

        $("#btn_update_transaction").html(
            '<i class="fas fa-check"></i>' + " Mark as delivered"
        );

        $("#update_transaction_status").val(1);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#modal_set_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#transaction_id").val(data.transaction_id);
                $('#inventory_id').val(data.inventory_id);

                $("#set_transaction_equipment").text(data.item_name);
                $("#set_brand_name").text(data.brand_name);
                $("#set_description").text(data.description);
                $("#set_quantity").text(data.quantity);
                $("#set_price").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#set_markup").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_value).toFixed(2))
                );
                $("#set_total").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_total).toFixed(2))
                );
                $('#set_transaction_remarks').text(data.remarks);

                $("#client_id").val(data.client_id);
                $("#name_of_franchisee").val(data.name_of_franchisee);
                $("#availed_equipment").val(data.item_name);
                $("#availed_brand_name").val(data.brand_name);
                $('#existing_quantity').val(data.existing_quantity);
                $("#availed_quantity").val(data.quantity);
                $("#availed_price").val(data.price);
                $("#availed_markup_value").val(data.markup_value);
                $("#availed_total_costs").val(data.markup_total);

                $("#update_transaction_remarks").prop(
                    "placeholder",
                    "Set as delivered remarks"
                );
            },
        });
    });

    $(".cancel-transaction").click(function () {
        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $("#btn_update_transaction").attr("class", "btn btn-md btn-warning");

        $("#btn_update_transaction").html(
            '<i class="fas fa-exclamation-triangle"></i>' + " Cancel Transaction"
        );

        $("#update_transaction_status").val(2);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#modal_set_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#transaction_id").val(data.transaction_id);
                $('#inventory_id').val(data.inventory_id);

                $("#set_transaction_equipment").text(data.item_name);
                $("#set_brand_name").text(data.brand_name);
                $("#set_description").text(data.description);
                $("#set_quantity").text(data.quantity);
                $("#set_price").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#set_markup").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_value).toFixed(2))
                );
                $("#set_total").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_total).toFixed(2))
                );
                $('#set_transaction_remarks').text(data.remarks);

                $("#client_id").val(data.client_id);
                $("#name_of_franchisee").val(data.name_of_franchisee);
                $("#availed_equipment").val(data.item_name);
                $("#availed_brand_name").val(data.brand_name);
                $("#availed_quantity").val(data.quantity);
                $("#availed_price").val(data.price);
                $("#availed_markup_value").val(data.markup_value);
                $("#availed_total_costs").val(data.markup_total);

                $("#update_transaction_remarks").prop(
                    "placeholder",
                    "Cancel transaction remarks"
                );
            },
        });
    });

    $(".return-item").click(function () {
        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $("#btn_return_item").attr("class", "btn btn-md btn-info");

        $("#btn_return_item").html('<i class="fas fa-reply"></i>' + " Return Item");

        $("#update_return_item_status").val(3);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#modal_return_item").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#return_transaction_id").val(data.transaction_id);

                $("#return_transaction_equipment_text").text(data.item_name);
                $("#return_brand_name_text").text(data.brand_name);
                $("#return_description_text").text(data.description);
                $("#return_quantity_text").text(data.quantity);
                $("#return_price_text").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#return_markup_text").html(
                    "<strong>" + data.markup_value + "</strong>" 
                );
                $("#return_total_text").html(
                    "<strong>&#8369; </strong>" +
                    number_format(parseFloat(data.markup_total).toFixed(2))
                );
                $('#return_transaction_remarks').text(data.remarks);

                $("#return_client_id").val(data.client_id);
                $("#return_name_of_franchisee").val(data.name_of_franchisee);
                $("#return_equipment").val(data.item_name);
                $("#return_item_brand_name").val(data.brand_name);
                $("#return_price").val(data.price);
                $("#return_markup_value").val(data.markup_value);
                $("#return_total_costs").val(data.markup_total);
                $("#availed_quantity_item").val(data.quantity);

                $("#return_quantity").keyup(function () {
                    var quantity = $(this).val();
                    var price = $("#return_price").val();

                    var percentage = $("#return_markup_value").val() * 0.01;

                    var amount =
                        parseInt(price) + parseInt(percentage * price * quantity);

                    $("#return_total_costs").val(
                        parseFloat(amount * $("#return_quantity").val()).toFixed(2)
                    );

                    if ($("#return_quantity").val() > $("#availed_quantity_item").val()) {
                        swal({
                            title:
                                "Return quantity cannot be greater than availed item quantity",
                            icon: "warning",
                            closeOnClickOutside: false,
                        }).then((willConfirmed) => {
                            if (willConfirmed) {
                                $("#return_quantity").val("");
                                $("#return_price").val(data.price);
                                $("#return_markup_value").val(data.markup_value);
                                $("#return_total_costs").val(data.markup_total);
                                $("#update_return_item_remarks").val("");
                            }
                        });
                    }
                });

                $("#update_return_item_remarks").prop(
                    "placeholder",
                    "Return item remarks"
                );
            },
        });
    });

    $(".retain-item").click(function () {
        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $("#btn_update_transaction").attr("class", "btn btn-md btn-warning");

        $("#btn_update_transaction").html(
            '<i class="fas fa-redo"></i>' + " Retain Item"
        );

        $("#update_transaction_status").val(4);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#modal_set_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#transaction_id").val(data.transaction_id);
                $('#inventory_id').val(data.inventory_id);

                $("#set_transaction_equipment").text(data.item_name);
                $("#set_brand_name").text(data.brand_name);
                $("#set_description").text(data.description);
                $("#set_quantity").text(data.quantity);
                $("#set_price").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#set_markup").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_value).toFixed(2))
                );
                $("#set_total").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_total).toFixed(2))
                );
                $('#set_transaction_remarks').text(data.remarks);

                $("#client_id").val(data.client_id);
                $("#name_of_franchisee").val(data.name_of_franchisee);
                $("#availed_equipment").val(data.item_name);
                $("#availed_brand_name").val(data.brand_name);
                $('#existing_quantity').val(data.existing_quantity);
                $("#availed_quantity").val(data.quantity);
                $("#availed_price").val(data.price);
                $("#availed_markup_value").val(data.markup_value);
                $("#availed_total_costs").val(data.markup_total);

                $("#update_transaction_remarks").prop(
                    "placeholder",
                    "Retain equipment remarks"
                );
            },
        });
    });

    $(".move-damage-item").click(function () {
        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $("#btn_update_transaction").attr("class", "btn btn-md btn-danger");

        $("#btn_update_transaction").html(
            '<i class="fas fa-exclamation-triangle"></i>' + " Move to damage/ defect items"
        );

        $("#update_transaction_status").val(5);

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#modal_set_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#transaction_id").val(data.transaction_id);
                $('#inventory_id').val(data.inventory_id);

                $("#set_transaction_equipment").text(data.item_name);
                $("#set_brand_name").text(data.brand_name);
                $("#set_description").text(data.description);
                $("#set_quantity").text(data.quantity);
                $("#set_price").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#set_markup").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_value).toFixed(2))
                );
                $("#set_total").html(
                    "<strong>&#8369;</strong>" +
                    number_format(parseFloat(data.markup_total).toFixed(2))
                );
                $('#set_transaction_remarks').text(data.remarks);

                $("#client_id").val(data.client_id);
                $("#name_of_franchisee").val(data.name_of_franchisee);
                $("#availed_equipment").val(data.item_name);
                $("#availed_brand_name").val(data.brand_name);
                $("#availed_quantity").val(data.quantity);
                $("#availed_price").val(data.price);
                $("#availed_markup_value").val(data.markup_value);
                $("#availed_total_costs").val(data.markup_total);

                $("#update_transaction_remarks").prop(
                    "placeholder",
                    "Damage / defect equipment remarks"
                );
            },
        });
    });

    $("#btn_update_transaction").click(function () {
        $("#form_save_transaction").validate({
            rules: {
                return_quantity: {
                    required: true,
                },
                update_transaction_remarks: {
                    required: true,
                },
            },
            messages: {
                return_quantity: {
                    required: "Required",
                },
                update_transaction_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {

                if ($('#update_transaction_status').val() == 1) {

                    var questionaire = "Do you want to set as delivered this transaction?";

                } else if ($('#update_transaction_status').val() == 2) {

                    var questionaire = "Do you want to cancel this transaction?";

                } else if ($('#update_transaction_status').val() == 4) {

                    var questionaire = "Do you want to retain equipment on this transaction?";

                } else if ($('#update_transaction_status').val() == 5) {

                    var questionaire = "Do you want to move this equipment to damage / defect transaction?";

                }

                swal({
                    title: questionaire,
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveTransactionController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_save_transaction").serialize(),
                            dataType: "json",
                            success: function (response) {
                                if (response.status != 1) {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            location.reload();
                                        }
                                    });
                                }
                            },
                        });
                    } else {
                        swal({
                            title: "Process has been cancelled",
                            icon: "error",
                            closeOnClickOutside: false,
                        });
                    }
                });
            },
        });
    });

    $("#btn_return_item").click(function () {
        $("#form_return_item").validate({
            rules: {
                return_quantity : {
                    required: true,
                },
                update_return_item_remarks: {
                    required: true,
                },
            },
            messages: {
                return_quantity : {
                    required: "Required",
                },
                update_return_item_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to return equipment on this transaction?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveTransactionController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_return_item").serialize(),
                            dataType: "json",
                            success: function (response) {
                                if (response.status != 1) {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            location.reload();
                                        }
                                    });
                                } else {
                                    swal({
                                        title: response.title,
                                        icon: response.icon,
                                        closeOnClickOutside: false,
                                    }).then((Confirmed) => {
                                        if (Confirmed) {
                                            location.reload();
                                        }
                                    });
                                }
                            },
                        });
                    } else {
                        swal({
                            title: "Process has been cancelled",
                            icon: "error",
                            closeOnClickOutside: false,
                        });
                    }
                });
            },
        });
    });

    $(".view-transaction").click(function () {

        var get_url = "app/CreditControl/SetTransactionController";

        var transaction_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#view_transaction_equipment").text(data.item_name);
                $("#view_brand_name").text(data.brand_name);
                $("#view_description").text(data.description);
                $("#view_quantity").text(data.quantity);
                $('#view_price').html('<strong>&#8369;</strong> ' + number_format(data.price));
                $("#view_markup_value").html('<strong>'+data.markup_value+'</strong>' + '%');
                $('#view_total_costs').html('<strong>&#8369;</strong> ' + number_format(data.markup_total));
                $("#view_transaction_remarks").text(data.remarks);

                $("#modal_view_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });
            },
        });
    });

    $(".view-transaction-details").click(function () {
        
        var get_url = "app/Admin/ViewTransactionController";

        var transaction_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                transaction_form: 1,
                transaction_id: transaction_id,
            },
            dataType: "json",
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#view_transaction_equipment").text(data.item_name);
                $("#view_brand_name").text(data.brand_name);
                $("#view_description").text(data.description);
                $("#view_quantity").text(data.quantity);
                $('#view_price').html('<strong>&#8369;</strong> ' + number_format(data.price));
                $("#view_markup_value").html('<strong>'+data.markup_value+'</strong>' + '%');
                $('#view_total_costs').html('<strong>&#8369;</strong> ' + number_format(data.markup_total));
                $("#view_transaction_remarks").text(data.remarks);

                $("#modal_view_transaction").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });
            },
        });
    });
});
