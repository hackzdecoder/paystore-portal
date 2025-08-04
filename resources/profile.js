$(function () {
    $("#cancel-edit-profile-name").prop("hidden", true);
    $("#save-profile-name").prop("hidden", true);

    $("#edit-profile-name").click(function () {
        $("#profile_form").val(1);

        $(this).prop("hidden", true);
        $("#profile_name").prop("readonly", false);
        $("#save-profile-name").prop("hidden", true);
        $("#save-profile-name").prop("hidden", false);
        $("#name").prop("readonly", false);
        $("#cancel-edit-profile-name").prop("hidden", false);
    });

    $("#upload-profile-picture").prop("hidden", true);
    $("#save-profile").prop("hidden", true);
    $("#cancel-upload").prop("hidden", true);

    $("#edit-profile").click(function () {
        $("#profile_form").val(2);

        $(this).prop("hidden", true);
        $("#save-profile").prop("hidden", false);
        $("#cancel-upload").prop("hidden", false);

        $("#user-profile").prop("hidden", true);
        $("#upload-profile-picture").prop("hidden", false);
    });
    $("#save-profile-name").click(function () {
        $("#update-profile-form").validate({
            rules: {
                profile_name: {
                    required: true,
                },
            },

            messages: {
                profile_name: {
                    required: "Required",
                },
            },

            submitHandler: function () {
                swal({
                    title: "Do you want to save changes?",
                    icon: "info",
                    closeOnClickOutside: false,
                    buttons: true,
                }).then((willConfirmed) => {
                    if (willConfirmed) {
                        var get_url = "app/SaveProfileController";

                        $.ajax({
                            method: "POST",
                            url: get_url,
                            data: $("#update-profile-form").serialize(),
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

Dropzone.autoDiscover = false;

var dropzone = new Dropzone("#mydropzone", {
    url: "app/ImageController",
    autoProcessQueue: false,
    addRemoveLinks: true,
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
    maxFiles: 1,
    maxfilesexceeded: function(file) {
        this.removeAllFiles();
        this.addFile(file);
    },

    init: function () {
        Dropzone = this;

        this.on("addedfile", function (file) {
            var preview = document.getElementsByClassName("dz-preview");

            preview = preview[preview.length - 1];

            var ImgfileName = $("#filename").val(file.name);
        });

        var update_profile = document.querySelector("#save-profile");

        update_profile.addEventListener("click", function () {
            $("#update-profile-form").validate({
                submitHandler: function () {
                    var files = Dropzone.files.length;

                    if (files == 0) {
                        swal({
                            text: "Please upload image",
                            icon: "info",
                            confirmButtonText: "Close",
                            closeOnClickOutside: false,
                        });
                    } else {
                        swal({
                            title: "Do you want to save changes?",
                            icon: "info",
                            closeOnClickOutside: false,
                            buttons: true,
                        }).then((willConfirmed) => {
                            if (willConfirmed) {
                                
                                dropzone.processQueue();

                                var get_url = "app/SaveProfileController";

                                $.ajax({
                                    method: "POST",
                                    url: get_url,
                                    data: $("#update-profile-form").serialize(),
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
                    }
                },
            });
        });

        this.on("sending", function (data, xhr, formData) {
            formData.append("_token", $("[name=_token]").val());
            formData.append("user_id", $("#user_id").val());
            formData.append("profile_form", $("#profile_form").val());
        });

        this.on("error", function (file, response) {
            swal({
                title: "You can only upload 1 file",
                icon: "info",
                confirmButtonText: "Close",
                closeOnClickOutside: false,
            });
        });
    },
});
