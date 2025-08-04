$(function () {
  $("#update-request").prop("hidden", true);

  $("#add_request_form").click(function () {
    $("#update-request").prop("hidden", true);
    $("#save-request").prop("hidden", false);

    $("#modal_view_edit_expenses").modal({
      backdrop: "static",
      keyboard: true,
      show: true,
    });
  });

  $("#save-request").click(function () {
    $("#request_cancellation_form").val(1);

    $("#form_request_cancellation").validate({
      rules: {
        requested_by: {
          required: true,
        },

        response_id: {
          required: true,
        },

        request_id: {
          required: true,
        },

        reference_no: {
          required: true,
        },

        refund_amount: {
          required: true,
        },

        request_remarks: {
          required: true,
        },

        date_process: {
          required: true,
        },
      },
      messages: {
        requested_by: {
          required: "Required",
        },

        response_id: {
          required: "Required",
        },

        request_id: {
          required: "Required",
        },

        reference_no: {
          required: "Required",
        },

        refund_amount: {
          required: "Required",
        },

        request_remarks: {
          required: "Required",
        },

        date_process: {
          required: "Required",
        },
      },

      submitHandler: function () {
        swal({
          title: "Do you want to add request for cancellation?",
          icon: "info",
          closeOnClickOutside: false,
          buttons: true,
        }).then((willConfirmed) => {
          if (willConfirmed) {
            var get_url = "app/CreditControl/SaveRefundRequestController";

            $.ajax({
              method: "POST",
              url: get_url,
              data: $("#form_request_cancellation").serialize(),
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

  $(".view-edit-request-details").click(function () {
    var get_url = "app/CreditControl/SaveRefundRequestController";

    var request_form_id = $(this).attr("id");

    $("#save-request").prop("hidden", true);
    $("#update-request").prop("hidden", false);

    $.ajax({
      method: "POST",
      data: {
        view_details: 1,
        request_form_id: request_form_id,
      },
      url: get_url,
      dataType: "json",
      success: function (data) {
        $("#modal_view_edit_expenses").modal({
          backdrop: "static",
          keyboard: true,
          show: true,
        });

        $("#request_form_id").val(data.request_form_id);
        $("#requested_by").val(data.requested_by);
        $("#response_id").val(data.response_id);
        $("#request_id").val(data.request_id);
        $("#reference_no").val(data.reference_no);
        $("#refund_amount").val(data.refund_amount);
        $("#request_remarks").val(data.request_remarks);
        $("#date_process").val(data.date_process);

        if ($("#role").val() == 0) {
          $("#request_form_id").prop("readonly", true);
          $("#requested_by").prop("readonly", true);
          $("#response_id").prop("readonly", true);
          $("#request_id").prop("readonly", true);
          $("#reference_no").prop("readonly", true);
          $("#refund_amount").prop("readonly", true);
          $("#request_remarks").prop("readonly", true);
          $("#date_process").prop("readonly", true);
        }
      },
    });
  });

  $("#update-request").click(function () {
    $("#request_cancellation_form").val(2);

    $("#form_request_cancellation").validate({
      rules: {
        requested_by: {
          required: true,
        },

        response_id: {
          required: true,
        },

        request_id: {
          required: true,
        },

        reference_no: {
          required: true,
        },

        refund_amount: {
          required: true,
        },

        request_remarks: {
          required: true,
        },

        date_process: {
          required: true,
        },
      },
      messages: {
        requested_by: {
          required: "Required",
        },

        response_id: {
          required: "Required",
        },

        request_id: {
          required: "Required",
        },

        reference_no: {
          required: "Required",
        },

        refund_amount: {
          required: "Required",
        },

        request_remarks: {
          required: "Required",
        },

        date_process: {
          required: "Required",
        },
      },

      submitHandler: function () {
        swal({
          title: "Do you want to save data?",
          icon: "info",
          closeOnClickOutside: false,
          buttons: true,
        }).then((willConfirmed) => {
          if (willConfirmed) {
            var get_url = "app/CreditControl/SaveRefundRequestController";

            $.ajax({
              method: "POST",
              url: get_url,
              data: $("#form_request_cancellation").serialize(),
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

  $(".delete-request-details").click(function () {
    var request_form_id = $(this).attr("id");

    var user_id = $("#user_id").val();
    var role = $("#role").val();
    var name = $("#name").val();

    swal({
      title: "Do you want to delete this data?",
      text: "This will completely delete the data",
      icon: "info",
      closeOnClickOutside: false,
      buttons: true,
    }).then((willConfirmed) => {
      if (willConfirmed) {
        var get_url = "app/CreditControl/SaveRefundRequestController";

        $.ajax({
          method: "POST",
          data: {
            delete_details: 1,
            request_form_id: request_form_id,
            user_id: user_id,
            role: role,
            name: name,
          },
          url: get_url,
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
