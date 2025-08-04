$(function () {
    $("#btn_add_user").click(function () {
        $("#update-request").prop("hidden", true);
        $("#save-request").prop("hidden", false);

        $("#modal_add_user").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#generate-password").click(function () {
        var randomstring = Math.random().toString(36).slice(-8);

        $("#account_password").val(randomstring);
    });

    $(".show_password").click(function () {
        $(this).is(":checked")
            ? $("#password").attr("type", "text")
            : $("#password").attr("type", "password");
        $(this).is(":checked")
            ? $("#account_password").attr("type", "text")
            : $("#account_password").attr("type", "password");
        $(this).is(":checked")
            ? $("#edit_account_password").attr("type", "text")
            : $("#edit_account_password").attr("type", "password");
    });

    $("#save_user_btn").click(function () {
        $("#add_user_form").val(1);

        $("#form_add_user").validate({
            rules: {
                account_name: {
                    required: true,
                },

                account_email: {
                    required: true,
                },

                account_position: {
                    required: true,
                },

                account_password: {
                    required: true,
                },
            },

            messages: {
                account_name: {
                    required: "Required",
                },

                account_email: {
                    required: "Required",
                },

                account_position: {
                    required: "Required",
                },

                account_password: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to add user?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Admin/SaveUserController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_add_user").serialize(),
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

    $(".edit-user").click(function () {
        var get_url = "app/Admin/SaveUserController";

        var form_user_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                edit_details: 1,
                form_user_id: form_user_id,
            },
            dataType: "json",
            success: function (data) {
                $("#modal_edit_user").modal({
                    backdrop: "static",
                    keyboard: true,
                    show: true,
                });

                const role = [];
                role[0] = "Admin (Main)";
                role[1] = "Admin (Documentation)";
                role[2] = "Admin (Login Credential)";
                role[3] = "Credit & Control";

                $("#edit_account_user_id").val(data.user_id);
                $("#edit_account_name").val(data.name);
                $("#change_account_position").val(role[data.role]);
                $("#edit_account_email").val(data.email);
                $("#edit_account_password").val(data.plain);

                $("#cancel-account-position").hide();
                $("#edit_account_position").hide();

                $("#change-account-position").click(function () {
                    $("#change_account_position").hide();
                    $("#change_account_position").val("");
                    $(this).hide();
                    $("#cancel-account-position").show();
                    $("#edit_account_position").show();
                });

                $("#cancel-account-position").click(function () {
                    $("#change_account_position").show();
                    $("#change-account-position").show();
                    $("#change_account_position").val(role[data.role]);
                    $(this).hide();
                    $("#edit_account_position").hide().val("");
                });
            },
        });
    });

    $("#update_user_btn").click(function () {
        $("#update_user_form").val(1);

        $("#form_edit_user").validate({
            rules: {
                edit_account_name: {
                    required: true,
                },

                edit_account_email: {
                    required: true,
                },

                edit_account_position: {
                    required: true,
                },
            },

            messages: {
                edit_account_name: {
                    required: "Required",
                },

                edit_account_email: {
                    required: "Required",
                },

                edit_account_position: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to update user?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Admin/SaveUserController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_edit_user").serialize(),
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

    $('.enable-user').click(function () {

        swal({

            title: 'Do you want to enable this user?',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = "app/Admin/SaveUserController";

                var user_id = $(this).attr('id');
                var name = $('#name').val();
                var role = $('#role').val();

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        enable_user: 1,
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

    $('.disable-user').click(function () {

        swal({

            title: 'Do you want to disable this user?',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = "app/Admin/SaveUserController";

                var user_id = $(this).attr('id');
                var name = $('#name').val();
                var role = $('#role').val();

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        disable_user: 1,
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

    $('.suspend-user').click(function () {

        swal({

            title: 'Do you want to suspend this user?',
            text: 'Once you suspend this user, you are no longer to enable this user',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = "app/Admin/SaveUserController";

                var user_id = $(this).attr('id');
                var name = $('#name').val();
                var role = $('#role').val();

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        suspend_user: 1,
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

    $('.delete-user').click(function () {

        swal({

            title: 'Do you want to delete this user?',
            text: 'Once you delete this user, it will be completely unaccessible',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = "app/Admin/SaveUserController";

                var user_id = $(this).attr('id');
                var name = $('#name').val();
                var role = $('#role').val();

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        delete_user: 1,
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
