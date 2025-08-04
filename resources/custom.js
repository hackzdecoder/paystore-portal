$(function () {
  $(
    ".show-package-descriptions .show-package-descriptions-container:nth-child(1) .show-package-descriptions-head"
  ).addClass("active");
  $(
    ".show-package-descriptions .show-package-descriptions-container:nth-child(1) .show-package-descriptions-content"
  ).slideDown();

  $(".show-package-descriptions-head").on("click", function () {
    if ($(this).hasClass("active")) {
      $(this).siblings(".show-package-descriptions-content").slideUp();
      $(this).removeClass("active");
    } else {
      $(".show-package-descriptions-content").slideUp();
      $(".show-package-descriptions-head").removeClass("active");
      $(this).siblings(".show-package-descriptions-content").slideToggle();
      $(this).toggleClass("active");
    }
  });

  $("#name_of_franchisee").prop("readOnly", true);
  $("#date_of_birth").prop("readOnly", true);
  $("#age").prop("readOnly", true);
  $("#place_of_birth").prop("readOnly", true);
  $("#nationality").prop("readOnly", true);
  $("#present_address").prop("readOnly", true);
  $("#permanent_address").prop("readOnly", true);
  $("#zip_code").prop("readOnly", true);
  $("#years_of_residency").prop("readOnly", true);
  $("#contact_no").prop("readOnly", true);
  $("#email_address").prop("readOnly", true);

  $("#date_of_birth").change(function () {
    var dob = new Date($(this).val());

    var month_diff = Date.now() - dob.getTime();

    var age_dt = new Date(month_diff);

    var year = age_dt.getUTCFullYear();

    var age = Math.abs(year - 1970);

    $("#age").val(age);
  });

  $("#client-details-form-save-btn").prop("hidden", true);
  $("#client-details-form-cancel-btn").prop("hidden", true);

  $("#client-details-form-edit-btn").click(function () {
    $("#name_of_franchisee").prop("readOnly", false);
    $("#date_of_birth").prop("readOnly", false);
    $("#place_of_birth").prop("readOnly", false);
    $("#nationality").prop("readOnly", false);
    $("#present_address").prop("readOnly", false);
    $("#permanent_address").prop("readOnly", false);
    $("#zip_code").prop("readOnly", false);
    $("#years_of_residency").prop("readOnly", false);
    $("#contact_no").prop("readOnly", false);
    $("#email_address").prop("readOnly", false);

    $("#client-details-form-save-btn").prop("hidden", false);
    $("#client-details-form-cancel-btn").prop("hidden", false);

    $(this).prop("hidden", true);
  });

  $("#print_invoice").click(function () {
    iziToast.error({
      title: "Print is not available",
      message: "Kindly contact the system administrator",
      position: "topRight",
    });
  });

  $("#cancel_payment").click(function () {
    iziToast.error({
      title: "You cannot cancel payment",
      message: "Kindly contact the system administrator",
      position: "topRight",
    });
  });

  $("#btn_approve_application").click(function () {
    $("#approval_application").val(1);

    $("#approval_title").text("Approval Application");

    $("#approval_application_remarks").prop("placeholder", "Approval Remarks");

    $(this).prop("hidden", false);
    $("#btn_disapprove").prop("hidden", true);
    $("#btn_decline").prop("hidden", true);

    $("#modal_approval_application").modal({
      backdrop: "static",
      keyboard: true,
      show: true,
    });
  });

  $("#btn_disapprove_application").click(function () {
    $("#approval_application").val(2);

    $("#approval_title").text("Disapproved Application");

    $("#approval_application_remarks").prop(
      "placeholder",
      "Disapproved Remarks"
    );

    $(this).prop("hidden", false);
    $("#btn_approve").prop("hidden", true);
    $("#btn_decline").prop("hidden", true);

    $("#modal_approval_application").modal({
      backdrop: "static",
      keyboard: true,
      show: true,
    });
  });

  $("#btn_decline_application").click(function () {
    $("#approval_application").val(3);

    $("#approval_title").text("Decline Application");

    $("#approval_application_remarks").prop("placeholder", "Decline Remarks");

    $(this).prop("hidden", false);
    $("#btn_approve").prop("hidden", true);
    $("#btn_disapprove").prop("hidden", true);

    $("#modal_approval_application").modal({
      backdrop: "static",
      keyboard: true,
      show: true,
    });
  });

  if ($("#chk_mayors_permit").prop("checked") == false) {
    $("#chk_MP_new").prop("disabled", true);
    $("#chk_MP_ex").prop("disabled", true);
  } else {
    $("#chk_MP_new").prop("disabled", false);
    $("#chk_MP_ex").prop("disabled", false);
  }

  $("#chk_mayors_permit").click(function () {
    if ($(this).prop("checked") == false) {
      $("#chk_MP_new").prop("checked", false);
      $("#chk_MP_ex").prop("checked", false);
      $("#chk_MP_new").prop("disabled", true);
      $("#chk_MP_ex").prop("disabled", true);
    } else {
      $("#chk_MP_new").prop("checked", true);
      $("#chk_MP_ex").prop("checked", true);
      $("#chk_MP_new").prop("disabled", false);
      $("#chk_MP_ex").prop("disabled", false);
    }
  });

  if ($("#chk_bir_permit").prop("checked") == false) {
    $("#chk_BP_new").prop("disabled", true);
    $("#chk_BP_ex").prop("disabled", true);
  } else {
    $("#chk_BP_new").prop("disabled", false);
    $("#chk_BP_ex").prop("disabled", false);
  }

  $("#chk_bir_permit").click(function () {
    if ($(this).prop("checked") == false) {
      $("#chk_BP_new").prop("checked", false);
      $("#chk_BP_ex").prop("checked", false);
      $("#chk_BP_new").prop("disabled", true);
      $("#chk_BP_ex").prop("disabled", true);
    } else {
      $("#chk_BP_new").prop("checked", true);
      $("#chk_BP_ex").prop("checked", true);
      $("#chk_BP_new").prop("disabled", false);
      $("#chk_BP_ex").prop("disabled", false);
    }
  });

  $("#end_contract").change(function () {
    $("#date_of_termination").val($(this).val());
  });

  $(
    "#btn_cancel, #client-details-form-cancel-btn, #cancel_add_authorize_details, #cancel_save_contract_details, #cancel-upload, #cancel-edit-profile-name"
  ).click(function () {
    swal({
      title: "Do you want to unsaved changes?",
      icon: "info",
      closeOnClickOutside: false,
      buttons: true,
    }).then((Confirmed) => {
      if (Confirmed) {
        location.reload();
      }
    });
  });
});
