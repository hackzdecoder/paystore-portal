$(function () {

    $("#btn_add_supplier").click(function () {
        $('#add_supplier_form').val(1);
        $("#form_add_supplier").validate({
            rules: {
                supplier_name: {
                    required: true,
                },

                supplier_company: {
                    required: true,
                },

                supplier_address: {
                    required: true,
                },

                supplier_email: {
                    required: true,
                },

                supplier_contact_no: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
            },

            messages: {
                supplier_name: {
                    required: "Required",
                },

                supplier_company: {
                    required: "Required",
                },

                supplier_address: {
                    required: "Required",
                },

                supplier_email: {
                    required: "Required",
                },

                supplier_contact_no: {
                    required: "Required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add supplier?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {

                        var get_url = "app/CreditControl/SaveSupplierController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_supplier").serialize(),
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

    $(".edit-supplier").click(function () {

        var get_url = "app/CreditControl/ViewSupplierController";

        var supplier_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                edit_view_supplier: 1,
                supplier_id: supplier_id,
            },
            dataType: "json",
            success: function (data) {
                $("#edit_supplier_form_id").val(data.supplier_id);
                $("#edit_view_supplier_name").val(data.supplier_name);
                $("#edit_view_supplier_company").val(data.supplier_company);
                $("#edit_view_supplier_address").val(data.supplier_address);
                $("#edit_view_supplier_email").val(data.supplier_email);
                $("#edit_view_supplier_contact_no").val(data.supplier_contact_no);
            },
        });
    });

    $("#btn_update_supplier").click(function () {
        $('#update_supplier_form').val(1);
        $("#form_edit_supplier").validate({
            rules: {
                edit_view_supplier_name: {
                    required: true,
                },

                edit_view_supplier_company: {
                    required: true,
                },

                edit_view_supplier_address: {
                    required: true,
                },

                edit_view_supplier_email: {
                    required: true,
                },

                edit_view_supplier_contact_no: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
            },

            messages: {
                edit_view_supplier_name: {
                    required: "Required",
                },

                edit_view_supplier_company: {
                    required: "Required",
                },

                edit_view_supplier_address: {
                    required: "Required",
                },

                edit_view_supplier_email: {
                    required: "Required",
                },

                edit_view_supplier_contact_no: {
                    required: "Required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to update supplier?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {

                        var get_url = "app/CreditControl/SaveSupplierController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_edit_supplier").serialize(),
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

    $(".delete-supplier").click(function () {

        swal({

            title: 'Do you want to delete this supplier details?',
            text: 'Once you delete this supplier, it will be no longer accessible',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = "app/CreditControl/SaveSupplierController";

                var supplier_id = $(this).attr('id');

                var user_id = $("#user_id").val();
                var name = $('#name').val();
                var role = $('#role').val();

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        delete_supplier: 1,
                        supplier_id: supplier_id,
                        user_id: user_id,
                        name: name,
                        role: role,
                    },
                    dataType: 'json',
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

                    title: 'Process has been cancelled',
                    icon: 'error',
                    closeOnClickOutside: false,

                });

            }

        });

    });
});
