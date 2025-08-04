$(function () {

    $('#add_authorize_personnel').click(function () {

        $('#modal_authorize_personnel_details').modal({

            backdrop: 'static',
            keyboard: true,
            show: true,

        });

    });

    $('#authorize_personnel_form_save_btn').click(function () {

        $('#update_authorize_personnel_form').val(1);

        $('#form_edit_authorize_personnel_details').validate({

            rules : {
    
                personnel_name : {
                    required : true,
                },
                
                position : {
                    required : true,
                },

                personnel_contact_no : {
                    required: true,
                    minlength: 11,
                    maxlength: 11,
                },
    
            },
    
            messages : {
    
                personnel_name : {
                    required : "Required",
                },
    
                position : {
                    required : "Required",
                },

                personnel_contact_no : {
                    required: "Required",
                    minlength: "11 digits is required",
                    maxlength: "11 digits is required",
                },
    
            },

            submitHandler: function () {

                swal({

                    title: 'Do you want to save authorize personnel details?',
                    icon: 'info',
                    closeOnClickOutside: false,
                    buttons: true,

                }).then((willConfirmed) => {

                    if (willConfirmed) {

                        var get_url = 'app/Documentation/SaveRequirementsController';

                        $.ajax({

                            method: 'POST',
                            url: get_url,
                            data: $('#form_edit_authorize_personnel_details').serialize(),
                            dataType: 'json',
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

                            title: 'Process has been cancelled',
                            icon: 'error',
                            closeOnClickOutside: false,

                        });

                    }

                });

            },

        });

    });

    $('.delete-authorize-personnel').click(function () {
       
        var client_ARID = $(this).attr('id');
        var user_id = $('#user_id').val();
        var role = $('#role').val();
        var name = $('#name').val();
        var name_of_franchisee = $('#name_of_franchisee').val();        

        var update_authorize_personnel_form = 2;

        swal({

            title: 'Do you want to delete authorize personnel details?',
            text: 'This will completely delete all the data',
            icon: 'info',
            closeOnClickOutside: false,
            buttons: true,

        }).then((willConfirmed) => {

            if (willConfirmed) {

                var get_url = 'app/Documentation/SaveRequirementsController';

                $.ajax({

                    method: 'POST',
                    url: get_url,
                    data: {
                        update_authorize_personnel_form : update_authorize_personnel_form,
                        client_ARID : client_ARID,
                        user_id: user_id,
                        role: role,
                        name: name,
                        name_of_franchisee: name_of_franchisee,                        
                    },
                    dataType: 'json',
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

                    title: 'Process has been cancelled',
                    icon: 'error',
                    closeOnClickOutside: false,

                });

            }

        });

    });

});

Dropzone.autoDiscover = false;

var dropzone = new Dropzone("#mydropzone", {

    url: 'app/ImageController',
    paramName: "file",
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
    parallelUploads: 2,
    autoProcessQueue: false,
    addRemoveLinks: true,

    init: function () {

        Dropzone = this;

        this.on("addedfile", function (file) {

            var preview = document.getElementsByClassName('dz-preview');

            preview = preview[preview.length - 1];

        });

        $('#save_authorize_personnel').click(function () {

            $('#add_authorize_personnel_form').val(1);

            $('#form_authorize_personnel_details').validate({

                rules : {
        
                    personnel_name : {
                        required : true,
                    },
                    
                    position : {
                        required : true,
                    },

                    personnel_contact_no : {
                        required: true,
                        minlength: 11,
                        maxlength: 11,
                    },
        
                },
        
                messages : {
        
                    personnel_name : {
                        required : "Required",
                    },
        
                    position : {
                        required : "Required",
                    },

                    personnel_contact_no : {
                        required: "Required",
                        minlength: "11 digits is required",
                        maxlength: "11 digits is required",
                    },
        
                },

                submitHandler: function () {

                    var files = Dropzone.files.length;

                    if (files == 0) {

                        swal({

                            title: 'Please upload Image',
                            icon: "info",
                            text: 'please check the required file upload',
                            closeOnClickOutside: false,

                        });

                    } else {

                        swal({

                            title: 'Do you want to save authorize personnel details?',
                            icon: 'info',
                            closeOnClickOutside: false,
                            buttons: true,

                        }).then((willConfirmed) => {

                            if (willConfirmed) {

                                dropzone.processQueue();

                                var get_url = 'app/Documentation/SaveRequirementsController';

                                $.ajax({

                                    method: 'POST',
                                    url: get_url,
                                    data: $('#form_authorize_personnel_details').serialize(),
                                    dataType: 'json',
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

                                    title: 'Process has been cancelled',
                                    icon: 'error',
                                    closeOnClickOutside: false,

                                });

                            }

                        });

                    }

                },

            });

        });

        this.on("sending", function (data, xhr, formData) {

            formData.append("_token", $('[name=_token]').val());
            formData.append("client_id", $('#client_id').val());
            formData.append("client_ARID", $('#client_ARID').val());
            formData.append("add_authorize_personnel_form", $('#add_authorize_personnel_form').val());

        });

        this.on("error", function (file, response) {

            swal({
                text: 'An error occurred while uploading. Please try again. ',
                icon: "info",
                confirmButtonText: 'Close',
                closeOnClickOutside: false,
            });

        });

    }

});