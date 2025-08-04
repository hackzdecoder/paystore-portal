$(function () {
    $("#item_quantity").keyup(function () {
        var quantity = $(this).val();

        var price = $("#item_price").val();

        $("#item_total_price").val(parseFloat(quantity * price).toFixed(2));

        if ($(this).val() == "0") {
            $(this).val(1);
        }
    });

    $("#item_price").keyup(function () {
        var quantity = $("#item_quantity").val();

        var price = $(this).val();

        $("#item_total_price").val(parseFloat(quantity * price).toFixed(2));
    });

    $("#edit_item_quantity").keyup(function () {
        var quantity = $(this).val();

        var price = $("#edit_item_price").val();

        $("#edit_item_total_price").val(parseFloat(quantity * price).toFixed(2));

        if ($(this).val() == "0") {
            $(this).val(1);
        }
    });

    $("#edit_item_price").keyup(function () {
        var quantity = $("#edit_item_quantity").val();

        var price = $(this).val();

        $("#edit_item_total_price").val(parseFloat(quantity * price).toFixed(2));
    });

    $("#add_stock_item_quantity").keyup(function () {
        var quantity = $(this).val();

        var price = $("#add_stock_item_price").val();

        $("#add_stock_item_total_price").val(
            parseFloat(quantity * price).toFixed(2)
        );

        if ($(this).val() == "0") {
            $(this).val(1);
        }
    });

    $("#add_stock_item_price").keyup(function () {
        var quantity = $("#add_stock_item_quantity").val();

        var price = $(this).val();

        $("#add_stock_item_total_price").val(
            parseFloat(quantity * price).toFixed(2)
        );
    });

    $("#save_inventory_btn").click(function () {
        $("#add_inventory_form").val(1);

        $("#form_add_inventory").validate({
            rules: {
                equipment: {
                    required: true,
                },

                brand_name: {
                    required: true,
                },

                item_description: {
                    required: true,
                },

                item_quantity: {
                    required: true,
                },

                item_price: {
                    required: true,
                },

                item_total_price: {
                    required: true,
                },
            },
            messages: {
                equipment: {
                    required: "Required",
                },

                brand_name: {
                    required: "Required",
                },

                item_description: {
                    required: "Required",
                },

                item_quantity: {
                    required: "Required",
                },

                item_price: {
                    required: "Required",
                },

                item_total_price: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add inventory?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveInventoryController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_inventory").serialize(),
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

    $(".edit-inventory").click(function () {
        var get_url = "app/CreditControl/ViewInventoryController";

        var inventory_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                inventory_details: 1,
                inventory_id: inventory_id,
            },
            dataType: "json",
            success: function (data) {
                $("#modal_edit_inventory").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#edit_inventory_id").val(data.inventory_id);
                $("#supplier_id").val(data.supplier_id);
                $("#supplier_name").val(data.supplier_name);
                $("#equipment_id").val(data.item_id);
                $("#equipment_name").val(data.item_name);
                $("#edit_brand_name").val(data.brand_name);
                $("#edit_item_description").val(data.description);
                $("#edit_item_price").val(data.price);
                $("#edit_item_quantity").val(data.quantity);
                $("#edit_item_total_price").val(data.total_price);
                $("#edit_item_remarks").val(data.remarks);
                $("#edit_inventory_date").val(data.date);

                // Change Supplier Details

                $("#edit_supplier_name_id").attr("hidden", true);
                $("#supplier_name").attr("hidden", false);

                $("#change_supplier_details").attr("hidden", false);
                $("#cancel_supplier_details").attr("hidden", true);

                $("#change_supplier_details").click(function () {
                    $("#cancel_supplier_details").attr("hidden", false);
                    $("#supplier_name").attr("hidden", true);
                    $(this).attr("hidden", true);

                    $("#edit_supplier_name_id").attr("hidden", false);
                    $("#supplier_id").val("");
                });

                $("#cancel_supplier_details").click(function () {
                    $("#change_supplier_details").attr("hidden", false);
                    $("#supplier_name").attr("hidden", false);
                    $(this).attr("hidden", true);

                    $("#edit_supplier_name_id").attr("hidden", true);
                    $("#edit_supplier_name_id").val("");
                    $("#supplier_id").val(data.supplier_id);
                });

                // Change Equipment Details

                $("#edit_equipment_id").attr("hidden", true);
                $("#equipment_name").attr("hidden", false);

                $("#change_equipment_details").attr("hidden", false);
                $("#cancel_equipment_details").attr("hidden", true);

                $("#change_equipment_details").click(function () {
                    $("#cancel_equipment_details").attr("hidden", false);
                    $("#equipment_name").attr("hidden", true);
                    $(this).attr("hidden", true);

                    $("#edit_equipment_id").attr("hidden", false);
                    $("#equipment_id").val("");
                });

                $("#cancel_equipment_details").click(function () {
                    $("#change_equipment_details").attr("hidden", false);
                    $("#equipment_name").attr("hidden", false);
                    $(this).attr("hidden", true);

                    $("#edit_equipment_id").attr("hidden", true);
                    $("#edit_equipment_id").val("");
                    $("#equipment_id").val(data.item_id);
                });
            },
        });
    });

    $("#update_inventory_btn").click(function () {
        $("#update_inventory_form").val(1);
        $("#form_edit_inventory").validate({
            rules: {
                edit_supplier_name_id: {
                    required: true,
                },

                edit_equipment_id: {
                    required: true,
                },

                edit_brand_name: {
                    required: true,
                },

                edit_item_description: {
                    required: true,
                },

                edit_item_quantity: {
                    required: true,
                },

                edit_item_price: {
                    required: true,
                },

                edit_item_total_price: {
                    required: true,
                },
            },
            messages: {
                edit_supplier_name_id: {
                    required: "Required",
                },

                edit_equipment_id: {
                    required: "Required",
                },

                edit_brand_name: {
                    required: "Required",
                },

                edit_item_description: {
                    required: "Required",
                },

                edit_item_quantity: {
                    required: "Required",
                },

                edit_item_price: {
                    required: "Required",
                },

                edit_item_total_price: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to update inventory?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveInventoryController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_edit_inventory").serialize(),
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

    $(".add-stock").click(function () {
        var get_url = "app/CreditControl/ViewInventoryController";

        var add_stock_details = 2;
        var add_stock_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                add_stock_details: add_stock_details,
                add_stock_id: add_stock_id,
            },
            dataType: "json",
            success: function (data) {
                $("#modal_add_stock").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                $("#add_stock_supplier_name_txt").text(data.supplier_name);
                $("#add_stock_item_name_txt").text(data.item_name);
                $("#add_stock_brand_name_txt").text(data.brand_name);
                $("#add_stock_description_txt").text(data.description);

                $("#add_stock_item_id").val(data.item_id);
                $("#add_stock_inventory_id").val(data.inventory_id);
                $("#add_stock_brand_name").val(data.brand_name);
                $("#add_stock_item_price").val(parseFloat(data.price).toFixed(2));
                $("#add_stock_existing_quantity").val(data.quantity);
                $("#add_stock_existing_total_price").val(
                    parseFloat(data.total_price).toFixed(2)
                );
                $("#add_stock_item_quantity").val(1);
                $("#add_stock_item_total_price").val(
                    parseFloat(
                        $("#add_stock_item_quantity").val() *
                        $("#add_stock_item_price").val()
                    ).toFixed(2)
                );
                $("#add_stock_description").val(data.description);
            },
        });
    });

    $("#add_stock_btn").click(function () {
        $("#add_stock_form").val(1);
        $("#form_add_stock").validate({
            rules: {
                add_stock_item_quantity: {
                    required: true,
                },
            },
            messages: {
                add_stock_item_quantity: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add stock in this inventory?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveInventoryController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_stock").serialize(),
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

    $(".view-inventory").click(function () {
        var get_url = "app/Admin/ViewInventoryController";

        var inventory_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                inventory_id: inventory_id,
            },
            dataType: "json",
            success: function (data) {
                $("#modal_edit_inventory").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#edit_inventory_id").val(data.inventory_id);
                $("#edit_supplier_name").val(data.supplier_name);
                $("#edit_equipment").val(data.item_name);
                $("#edit_brand_name").val(data.brand_name);
                $("#edit_item_description").val(data.description);
                $("#edit_item_price").val(
                    number_format(parseFloat(data.price).toFixed(2))
                );
                $("#edit_item_quantity").val(data.quantity);
                $("#edit_item_total_price").val(
                    number_format(parseFloat(data.total_price).toFixed(2))
                );
                $("#edit_item_remarks").val(data.remarks);
                $("#edit_inventory_date").val(data.date);
            },
        });
    });

    $(".delete-inventory").click(function () {
        var inventory_id = $(this).attr("id");

        var user_id = $("#user_id").val();
        var role = $("#role").val();
        var name = $("#name").val();

        swal({
            title: "Do you want to delete this inventory?",
            text: "This will completely delete the data",
            icon: "info",
            closeOnClickOutside: false,
            buttons: true,
        }).then((willConfirmed) => {
            if (willConfirmed) {
                var get_url = "app/CreditControl/SaveInventoryController";

                $.ajax({
                    method: "POST",
                    url: get_url,
                    data: {
                        delete_inventory_details: 1,
                        inventory_id: inventory_id,
                        user_id: user_id,
                        role: role,
                        name: name,
                    },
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
    });

    $("#btn_add_item").click(function () {
        $("#add_item_form").val(1);

        $("#form_add_item").validate({
            rules: {
                add_item_name: {
                    required: true,
                },
            },
            messages: {
                add_item_name: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add this item?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/CreditControl/SaveInventoryController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_item").serialize(),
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

    $(".delete-item").click(function () {
        var item_id = $(this).attr("id");

        var user_id = $("#user_id").val();
        var role = $("#role").val();
        var name = $("#name").val();

        swal({
            title: "Do you want to delete this item?",
            text: "This will completely delete the data",
            icon: "info",
            closeOnClickOutside: false,
            buttons: true,
        }).then((willConfirmed) => {
            if (willConfirmed) {
                var get_url = "app/CreditControl/SaveInventoryController";

                $.ajax({
                    method: "POST",
                    url: get_url,
                    data: {
                        delete_item_details: 1,
                        item_id: item_id,
                        user_id: user_id,
                        role: role,
                        name: name,
                    },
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
    });
});
