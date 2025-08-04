$("#form-invoice").prop("hidden", true);

$("#form-tin").prop("hidden", true);

$("#type_expense").change(function () {
  if ($(this).val() == 0) {
    $("#form-invoice").prop("hidden", true);

    $("#form-tin").prop("hidden", true);
  } else if ($(this).val() == 1) {
    $("#form-invoice").prop("hidden", false);

    $("#form-tin").prop("hidden", true);
  } else if ($(this).val() == 2) {
    $("#form-invoice").prop("hidden", true);

    $("#form-tin").prop("hidden", false);
  }
});

$("#expense_quantity").on("click keyup", function () {
  if ($(this).val() == "") {
    $("#expense_total_amount").val("");
  } else {
    $("#expense_total_amount").val(
      parseFloat($("#expense_amount").val() * $(this).val()).toFixed(2)
    );
  }
});

$("#expense_amount").on("click keyup", function () {
  if ($(this).val() == "") {
    $("#expense_total_amount").val("");
  } else {
    $("#expense_total_amount").val(
      parseFloat($("#expense_quantity").val() * $(this).val()).toFixed(2)
    );
  }
});

$("#save_expenses_btn").click(function () {
  $("#update_expenses_form").val(1);

  $.validator.addMethod("type_expense", function (value, element) {
    return this.optional(element) || parseInt(value) > 0;
  });

  $("#form_update_expenses").validate({
    rules: {
      type_expense: {
        type_expense: "0",
      },

      receipt_tin_no: {
        required: true,
      },

      description: {
        required: true,
      },

      expense_quantity: {
        required: true,
      },

      expense_amount: {
        required: true,
      },

      requested_by: {
        required: true,
      },
    },
    messages: {
      type_expense: {
        type_expense: "Required",
      },

      receipt_tin_no: {
        required: "Required",
      },

      description: {
        required: "Required",
      },

      expense_quantity: {
        required: "Required",
      },

      expense_amount: {
        required: "Required",
      },

      requested_by: {
        required: "Required",
      },
    },

    submitHandler: function () {
      swal({
        title: "Do you want to add expenses?",
        icon: "info",
        closeOnClickOutside: false,
        buttons: true,
      }).then((willConfirmed) => {
        if (willConfirmed) {
          var get_url = "app/CreditControl/SaveExpensesController";

          $.ajax({
            method: "POST",
            url: get_url,
            data: $("#form_update_expenses").serialize(),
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

$(".delete-expenses").click(function () {
  $("#update_expenses_form").val(2);

  $("#receipt_no").val($(this).attr("id"));

  swal({
    title: "Do you want to delete this expenses?",
    text: "This will completely delete the data",
    icon: "info",
    closeOnClickOutside: false,
    buttons: true,
  }).then((willConfirmed) => {
    if (willConfirmed) {
      var get_url = "app/CreditControl/SaveExpensesController";

      $.ajax({
        method: "POST",
        url: get_url,
        data: $("#form_update_expenses").serialize(),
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

$(".view-expenses-details").click(function () {
  var get_url = "app/Admin/ViewExpensesController";

  var receipt_no = $(this).attr("id");

  $.ajax({
    method: "POST",
    url: get_url,
    data: {
      receipt_no: receipt_no,
    },
    dataType: "json",
    success: function (data) {
      $("#modal_view_expenses").modal({
        backdrop: "static",
        keyboard: true,
        show: true,
      });

      const type_expenses = [];

      type_expenses[1] = "Voucher";
      type_expenses[2] = "With Tax Receipt";

      $("#type_expense").val(type_expenses[data.type_expense]);

      if (data.tin_no == null) {
        $("#invcNo").prop("hidden", false);
        $("#tinNo").prop("hidden", true);
        $("#invoice_no").val(data.invoice_no);
      } else if (data.invoice_no == null) {
        $("#invcNo").prop("hidden", true);
        $("#tinNo").prop("hidden", false);
        $("#receipt_tin_no").val(data.tin_no);
      }

      $("#description").val(data.description);
      $("#expense_quantity").val(data.quantity);
      $("#expense_amount").val(data.amount);
      $("#expense_total_amount").val(data.total_amount);
      $("#requested_by").val(data.requested_by);
      $("#date_expense").val(data.date_expense);
    },
  });
});

$(".view-expenses-details").click(function () {
  var get_url = "app/CreditControl/ViewExpensesController";

  var receipt_no = $(this).attr("id");

  $.ajax({
    method: "POST",
    url: get_url,
    data: {
      receipt_no: receipt_no,
    },
    dataType: "json",
    success: function (data) {
      $("#modal_view_expenses").modal({
        backdrop: "static",
        keyboard: true,
        show: true,
      });

      const type_expenses = [];

      type_expenses[1] = "Voucher";
      type_expenses[2] = "With Tax Receipt";

      $("#type_expense_3").val(type_expenses[data.type_expense]);

      if (data.tin_no == null) {
        $("#invcNo_3").prop("hidden", false);
        $("#tinNo_3").prop("hidden", true);
        $("#invoice_no_3").val(data.invoice_no);
      } else if (data.invoice_no == null) {
        $("#invcNo_3").prop("hidden", true);
        $("#tinNo_3").prop("hidden", false);
        $("#receipt_tin_no_3").val(data.tin_no);
      }

      $("#description_3").val(data.description);
      $("#expense_quantity_3").val(data.quantity);
      $("#expense_amount_3").val(data.amount);
      $("#expense_total_amount_3").val(data.total_amount);
      $("#requested_by_3").val(data.requested_by);
      $("#date_expense_3").val(data.date_expense);
    },
  });
});
