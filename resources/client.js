$(function () {

    $("#deactivate_account_btn").click(function () {

        $("#activation_account_form").val(0);

        $("#activation_btn").attr("class", "btn btn-md btn-warning");

        $("#activation_btn").html(
            '<i class="fas fa-exclamation-triangle"></i>' + " Deactivate"
        );

        $("#activation_remarks").prop(
            "placeholder",
            "Deactivate Remarks"
        );

        $("#modal_activation_account").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#activate_account_btn").click(function () {

        $("#activation_account_form").val(1);

        $("#activation_btn").attr("class", "btn btn-md btn-success");

        $("#activation_btn").html(
            '<i class="fas fa-check"></i>' + " Activate"
        );

        $("#activation_remarks").prop(
            "placeholder",
            "Activation Remarks"
        );

        $("#modal_activation_account").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#client-details-form-save-btn").click(function () {
        $("#client_form").val(1);

        $.validator.addMethod("primary_id", function (value, element) {
            return this.optional(element) || parseInt(value) > 0;
        });

        $.validator.addMethod("secondary_id", function (value, element) {
            return this.optional(element) || parseInt(value) > 0;
        });

        $("#client_details_form").validate({
            errorPlacement: function (error, element) {
                element.after(error);
            },

            rules: {
                name_of_franchisee: {
                    required: true,
                },

                date_of_birth: {
                    required: true,
                },

                place_of_birth: {
                    required: true,
                },

                nationality: {
                    required: true,
                },

                present_address: {
                    required: true,
                },

                permanent_address: {
                    required: true,
                },

                zip_code: {
                    required: true,
                },

                years_of_residency: {
                    required: true,
                },

                contact_no: {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },

                primary_id: {
                    primary_id: "0",
                },

                secondary_id: {
                    secondary_id: "0",
                },

                email_address: {
                    required: true,
                },
            },

            messages: {
                name_of_franchisee: {
                    required: "Required",
                },

                date_of_birth: {
                    required: "Required",
                },

                place_of_birth: {
                    required: "Required",
                },

                nationality: {
                    required: "Required",
                },

                present_address: {
                    required: "Required",
                },

                permanent_address: {
                    required: "Required",
                },

                zip_code: {
                    required: "Required",
                },

                years_of_residency: {
                    required: "Required",
                },

                contact_no: {
                    required: "Required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },

                primary_id: {
                    primary_id: "Required",
                },

                secondary_id: {
                    secondary_id: "Required",
                },

                email_address: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to save client details?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Documentation/SaveClientDetailsController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#client_details_form").serialize(),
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

    $(".delete-client").click(function () {
        swal({
            title: "Do you want to delete completely this client data?",
            text: "This will completely delete the data, you cannot revert unsaved changes",
            icon: "info",
            closeOnClickOutside: false,
            buttons: true,
        }).then((willConfirmed) => {
            if (willConfirmed) {
                var get_url = "app/Admin/SaveClientDetailsController";

                var client_id = $(this).attr("id");
                var user_id = $(this).data("user-id");
                var role = $(this).data("role");
                var name = $(this).data("name");

                $.ajax({
                    method: "POST",
                    url: get_url,
                    data: {
                        delete_client_details: 1,
                        client_id: client_id,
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

    $("#activation_btn").click(function () {        

        $("#form_activation_account").validate({
            rules: {
                activation_remarks: {
                    required: true,
                },
            },

            messages: {
                activation_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to deactivate this account?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/LoginCredentials/SaveAccountController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_activation_account").serialize(),
                            dataType: "json",
                            cache: false,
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
});
