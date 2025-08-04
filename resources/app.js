$(function () {
    $(".gallery .gallery-item").each(function () {
        var me = $(this);

        me.attr("href", me.data("image"));
        me.attr("title", me.data("title"));

        if (me.parent().hasClass("gallery-fw")) {
            me.css({
                height: me.parent().data("item-height"),
            });
            me.find("div").css({
                lineHeight: me.parent().data("item-height") + "px",
            });
        }
        me.css({
            backgroundImage: 'url("' + me.data("image") + '")',
        });
    });

    if (jQuery().Chocolat) {
        $(".gallery").Chocolat({
            className: "gallery",
            imageSelector: ".gallery-item",
        });
    }

    $("#gross_sales_view").click(function () {
        $("#modal_gross_sales_details").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#expenses_lists_view").click(function () {
        $("#modal_expenses_details").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#net_lists_view").click(function () {
        $("#modal_net_sales_details").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#btn_confirm_payment").click(function () {
        $("#confirm_payment").val(1);

        var get_url = "app/Admin/ConfirmPaymentController";

        swal({
            title: "Do you want to confirm this payment transaction?",
            icon: "info",
            closeOnClickOutside: false,
            buttons: true,
        }).then((willConfirmed) => {
            if (willConfirmed) {
                $.ajax({
                    method: "POST",
                    url: get_url,
                    data: $("#form_payment_details").serialize(),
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
    });

    $("#btn_approve").click(function () {
        $("#approval_application").val(1);

        $("#form_approval_application").validate({
            rules: {
                approval_application_remarks: {
                    required: true,
                },
            },

            messages: {
                approval_application_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to approve this application?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Admin/ApprovalApplicationController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_approval_application").serialize(),
                            dataType: "json",
                            cache: false,
                            success: function (response) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    closeOnClickOutside: false,
                                }).then((Confirmed) => {
                                    if (Confirmed) {
                                        location.reload();
                                    }
                                });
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

    $("#btn_disapprove").click(function () {
        $("#approval_application").val(2);

        $("#form_approval_application").validate({
            rules: {
                approval_application_remarks: {
                    required: true,
                },
            },

            messages: {
                approval_application_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to disapprove this application?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Admin/ApprovalApplicationController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_approval_application").serialize(),
                            dataType: "json",
                            cache: false,
                            success: function (response) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    closeOnClickOutside: false,
                                }).then((Confirmed) => {
                                    if (Confirmed) {
                                        location.reload();
                                    }
                                });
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

    $("#btn_decline").click(function () {
        $("#approval_application").val(3);

        $("#form_approval_application").validate({
            rules: {
                approval_application_remarks: {
                    required: true,
                },
            },

            messages: {
                approval_application_remarks: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to decline this application?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Admin/ApprovalApplicationController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#form_approval_application").serialize(),
                            dataType: "json",
                            cache: false,
                            success: function (response) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    closeOnClickOutside: false,
                                }).then((Confirmed) => {
                                    if (Confirmed) {
                                        location.reload();
                                    }
                                });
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

    $(".view-package").click(function () {
        var get_url = "app/Admin/PackageController";

        var package_category_id = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                form_package: 1,
                package_category_id: package_category_id,
            },
            dataType: "json",
            cache: false,
            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#package-img").html(
                    '<img src="public/img/accounts/' +
                    data.package_image +
                    '" class="img-fluid"/>'
                );

                function modal() {
                    $("#modal_package_details").modal({
                        backdrop: "static",
                        keyboard: true,
                        show: true,
                    });
                }

                if (
                    data.package_name == "ATM WITHDRAWAL" ||
                    data.package_name == "CREDIT SWIPER"
                ) {
                    $("#txt_offers").html("Service Offers");
                    $("#txt_package_inclusions").html("Package Inclusions");
                    $("#txt_advantages").html("Advantages");

                    $("#service_offer_lists").html(data);
                } else {
                    $("#txt_offers").html("Service Offers");
                    $("#txt_package_inclusions").html("Package Inclusions");
                    $("#txt_advantages").html("Upgrades");
                }

                function package_type() {
                    switch (data.package_type) {
                        case "LT":
                            var package_type = "LIFE TIME";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        case "3Y":
                            var package_type = "3 YEARS";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        case "5Y":
                            var package_type = "5 YEARS";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        default:
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });
                    }
                }

                package_type();

                function package_lists() {
                    var pckg_desc = data.service_offers;

                    pckg_desc = pckg_desc.replace(/(.+),$/, "$1");

                    var package_description = pckg_desc.split(",");

                    let lists = "";

                    package_description.forEach(package_desc);

                    $("#lists_package_description").html(lists);

                    function package_desc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                package_lists();

                function inclusion_lists() {
                    var inclusions = data.package_inclusions;

                    inclusions = inclusions.replace(/(.+),$/, "$1");

                    var package_inclusions = inclusions.split(",");

                    let lists = "";

                    package_inclusions.forEach(package_inc);

                    $("#lists_package_inclusions").html(lists);

                    function package_inc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                inclusion_lists();

                function renewal_upgrade_descriptions() {
                    var renewal_upgrade_descriptions =
                        data.renewal_upgrade_descriptions.split("|");

                    let lists = "";

                    renewal_upgrade_descriptions.forEach(renewal_upgrade_desc);

                    $("#renewal_upgrade").html(lists);

                    function renewal_upgrade_desc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                renewal_upgrade_descriptions();

                $("#txt_package_price").html(
                    "<strong>Price : &#8369 " +
                    number_format(parseFloat(data.package_price).toFixed(2)) +
                    "</strong>"
                );

                $("#package_avail").val(data.category_id);

                $("#btn_checkout").attr("disabled", false);
            },
        });
    });

    function check_requirements() {
        if ($("#chk_vicinity_map").prop("checked") == false) {
            $("#chk_vicinity_map").val(0);
        } else {
            $("#chk_vicinity_map").val(1);
        }

        if ($("#chk_picture_business").prop("checked") == false) {
            $("#chk_picture_business").val(0);
        } else {
            $("#chk_picture_business").val(1);
        }

        if ($("#chk_valid_ids").prop("checked") == false) {
            $("#chk_valid_ids").val(0);
        } else {
            $("#chk_valid_ids").val(1);
        }

        if ($("#chk_dti").prop("checked") == false) {
            $("#chk_dti").val(0);
        } else {
            $("#chk_dti").val(1);
        }

        if ($("#chk_mayors_permit").prop("checked") == false) {
            $("#chk_mayors_permit").val(0);
        } else {
            $("#chk_mayors_permit").val(1);
        }

        if ($("#chk_MP_ex").prop("checked") == false) {
            $("#chk_MP_ex").val(0);
        } else {
            $("#chk_MP_ex").val(1);
        }

        if ($("#chk_MP_new").prop("checked") == false) {
            $("#chk_MP_new").val(0);
        } else {
            $("#chk_MP_new").val(1);
        }

        if ($("#chk_bir_permit").prop("checked") == false) {
            $("#chk_bir_permit").val(0);
        } else {
            $("#chk_bir_permit").val(1);
        }

        if ($("#chk_BP_ex").prop("checked") == false) {
            $("#chk_BP_ex").val(0);
        } else {
            $("#chk_BP_ex").val(1);
        }

        if ($("#chk_BP_new").prop("checked") == false) {
            $("#chk_BP_new").val(0);
        } else {
            $("#chk_BP_new").val(1);
        }

        if ($("#chk_brgy_clearance").prop("checked") == false) {
            $("#chk_brgy_clearance").val(0);
        } else {
            $("#chk_brgy_clearance").val(1);
        }

        if ($("#chk_active_bank_account").prop("checked") == false) {
            $("#chk_active_bank_account").val(0);
        } else {
            $("#chk_active_bank_account").val(1);
        }
    }

    $("#btn_save_requirements").click(function () {
        $("#requirements_form").val(1);

        $("#requirements_details_form").validate({
            rules: {
                owner_name: {
                    required: true,
                },

                company_name: {
                    required: true,
                },

                company_email: {
                    required: true,
                },

                office_address: {
                    required: true,
                },

                requirements_remarks: {
                    required: true,
                },

                "requirements[]": {
                    required: true,
                    maxlength: 10,
                },
            },

            messages: {
                owner_name: {
                    required: "Required",
                },

                company_name: {
                    required: "Required",
                },

                company_email: {
                    required: "Required",
                },

                office_address: {
                    required: "Required",
                },

                requirements_remarks: {
                    required: "Required",
                },

                "requirements[]": {
                    required: "You must check at least 1 box",
                    maxlength: "Check no more than {0} boxes",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to save requirements?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/Documentation/SaveRequirementsController";

                        check_requirements();

                        var user_id = $("#user_id").val();
                        var role = $("#role").val();
                        var name = $("#name").val();
                        var client_id = $("#client_id").val();
                        var requirements_form = $("#requirements_form").val();
                        var name_of_franchisee = $("#name_of_franchisee").val();
                        var owner_name = $("#owner_name").val();
                        var company_name = $("#company_name").val();
                        var company_email = $("#company_email").val();
                        var office_address = $("#office_address").val();
                        var requirements_remarks = $("#requirements_remarks").val();
                        var chk_vicinity_map = $("#chk_vicinity_map").val();
                        var chk_brgy_clearance = $("#chk_brgy_clearance").val();
                        var chk_dti = $("#chk_dti").val();
                        var chk_valid_ids = $("#chk_valid_ids").val();
                        var chk_picture_business = $("#chk_picture_business").val();
                        var chk_mayors_permit = $("#chk_mayors_permit").val();
                        var chk_MP_ex = $("#chk_MP_ex").val();
                        var chk_MP_new = $("#chk_MP_new").val();
                        var chk_bir_permit = $("#chk_bir_permit").val();
                        var chk_BP_ex = $("#chk_BP_ex").val();
                        var chk_BP_new = $("#chk_BP_new").val();
                        var chk_active_bank_account = $("#chk_active_bank_account").val();

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: {
                                user_id: user_id,
                                role: role,
                                name: name,
                                client_id: client_id,
                                requirements_form: requirements_form,
                                name_of_franchisee: name_of_franchisee,
                                owner_name: owner_name,
                                company_name: company_name,
                                company_email: company_email,
                                office_address: office_address,
                                requirements_remarks: requirements_remarks,
                                chk_vicinity_map: chk_vicinity_map,
                                chk_brgy_clearance: chk_brgy_clearance,
                                chk_dti: chk_dti,
                                chk_valid_ids: chk_valid_ids,
                                chk_picture_business: chk_picture_business,
                                chk_mayors_permit: chk_mayors_permit,
                                chk_MP_ex: chk_MP_ex,
                                chk_MP_new: chk_MP_new,
                                chk_bir_permit: chk_bir_permit,
                                chk_BP_ex: chk_BP_ex,
                                chk_BP_new: chk_BP_new,
                                chk_active_bank_account: chk_active_bank_account,
                            },
                            dataType: "json",
                            success: function (response) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    closeOnClickOutside: false,
                                }).then((Confirmed) => {
                                    if (Confirmed) {
                                        location.reload();
                                    }
                                });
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
