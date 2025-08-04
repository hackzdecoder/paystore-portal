$(function () {
  $("#client-lists-0").dataTable({
    order: [[4, "desc"]],
    searcheable: false,
  });

  $("#availed-package-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#client-payment-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#proof-payment-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#authorize-personnel-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#authorize-personnel-id-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#supplier-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#activity-logs-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#user-lists-0").dataTable({
    order: [[0, "asc"]],
    searcheable: false,
    pageLength : 5,
  });

  $("#renew-account-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
    ],
  });

  $("#upgrade-account-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6],
        },
      },
    ],
  });

  $("#sales-report-0").dataTable({
    order: [[5, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
    ],
  });

  $("#expenses-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
    ],
  });

  $("#request-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5],
        },
      },
    ],
  });

  $("#inventory-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#transaction-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#search-client-lists").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#item-lists").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#gross-sales-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#net-sales-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#dashboard-expenses-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#on-going-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#delivered-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#cancelled-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#returned-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#damaged-items-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#transact-items-lists-0").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4, 5, 6, 7],
        },
      },
    ],
  });

  $("#transact-items-lists-1").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });
  

  // Custom Table

  $("#custom-table").dataTable({
    order: [[0, "desc"]],
    searcheable: false,
  });

  $("#custom-table").dataTable({
    order: [["desc"]],
    searcheable: false,
    dom: "lBfrtip",
    buttons: [
      {
        extend: "copyHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4],
        },
      },
      {
        extend: "csvHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4],
        },
      },
      {
        extend: "excelHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4],
        },
      },
      {
        extend: "pdfHtml5",
        exportOptions: {
          columns: [1, 2, 3, 4],
        },
      },
      {
        extend: "print",
        exportOptions: {
          columns: [1, 2, 3, 4],
        },
      },
    ],
  });
});
