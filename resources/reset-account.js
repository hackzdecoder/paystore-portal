$(function () {
    $("#verify-account-form").validate({
        rules: {
            verify_email: {
                required: true,
            },
        },

        messages: {
            verify_email: {
                required: "Required",
            },
        },

        submitHandler: function () {
            swal({
                title: "Do you want to proceed verification?",
                icon: "info",
                closeOnClickOutside: false,
                buttons: true,
            }).then((willConfirmed) => {
                if (willConfirmed) {
                    var get_url = "resources/mailer";

                    $.ajax({
                        method: "POST",
                        url: get_url,
                        data: $("#verify-account-form").serialize(),
                        dataType: "json",
                        cache: false,

                        beforeSend: function () {
                            $("#submit-loader").show();
                            $("#submit_email_verification").attr("disabled", true);
                        },
                        success: function (response) {
                            if (response.status != 1) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            } else {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            }
                        },
                        complete: function () {
                            $("#submit-loader").hide();
                            $("#submit_email_verification").attr("disabled", false);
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

    $("#reset_accoun_btn").click(function () {

        $('#reset_email_form').val(1);
        
        $("#reset-account-form").validate({
            rules: {
                reset_email: {
                    required: true,
                },

                new_password: {
                    required: true,
                },

                retype_password: {
                    required: true,
                    equalTo: '[name="new_password"]',
                },
            },

            messages: {
                reset_email: {
                    required: "Required",
                },

                new_password: {
                    required: "Required",
                },

                retype_password: {
                    required: "Required",
                    equalTo: "Password does not match",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to reset your account?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/SaveResetAccount";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#reset-account-form").serialize(),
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
});
