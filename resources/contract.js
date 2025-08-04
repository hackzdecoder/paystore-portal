$(function () {
    $("#btn_terminate").click(function () {
        $("#modal_terminate_contract_details").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#btn_set_contract").click(function () {
        $("#modal_contract_details").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#save_contract_details").click(function () {
        
        $("#update_contract_details_form").val(1);

        $("#form_contract_details").validate({
            rules: {
                start_contract: {
                    required: true,
                },

                end_contract: {
                    required: true,
                },

                contract_remarks: {
                    required: true,
                },
            },

            messages: {
                start_contract: {
                    required: "Required",
                },

                end_contract: {
                    required: "Required",
                },

                contract_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to save contract details?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Documentation/SaveContractController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_contract_details").serialize(),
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

    $("#terminate_contract").click(function () {
        $("#terminate_contract_details_form").val(1);

        $("#form_terminate_contract_details").validate({
            rules: {
                terminate_contract_remarks: {
                    required: true,
                },
            },

            messages: {
                terminate_contract_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to terminate contract?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Documentation/SaveContractController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_terminate_contract_details").serialize(),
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
