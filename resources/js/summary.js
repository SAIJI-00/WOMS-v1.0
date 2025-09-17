import { ajaxWithDataTable, modal } from "./helpers";
$(function () {
    const columndefsSummary = [
        {
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnSummary = [
        { data: "control_num" },
        { data: "assignedon" },
        { data: "department" },
        { data: "personnel_name" },
        { data: "selected_services" },
        { data: "assessment_date" },
        {
            data: null,
            render: function (row) {
                switch (row.status) {
                    case "inprogresswork":
                        return `In Progress Work`;
                        break;
                    case "completedwork":
                        return `Completed Work`;
                        break;
                    case "closedwork":
                        return `Closed Work`;
                        break;
                    case "majorwork":
                        return `Major/Repair Work`;
                        break;
                    case "pendingwork":
                        return `Pending Work`;
                        break;
                    default:`Unknown`
                        break;
                }
            },
        },
        { data: "complete_date" },
    ];
    ajaxWithDataTable(
        "#report-table",
        "/summary/report",
        columndefsSummary,
        tablecolumnSummary
    );

    $("#filter-summary-button").on("click", function () {
        modal("#summary-modal", true);
    });
    $("#close-summary-report").on("click", function () {
        modal("#summary-modal", false);
    });

    $("#filterClear").on("click", function () {
        $('input, select:not([name="report-table_length"])').val("");
    });

    $("#summarystatus").on("change", function () {
        const status = $(this).val();
        if (status === "complete") {
            $(".summarycwStatus").removeClass("hidden");
        } else {
            $(".summarycwStatus").addClass("hidden");
        }
    });

    $("#filterBTN").on("click", function () {
        const monthFilter = $("#month-filter").val();
        const departmentFilter = $("#departselection").val();
        const personnelFilter = $("#assigned-personnel").val();
        const serviceTypeFilter = $("#available-services").val();
        const assessmentMonthFilter = $("#monthAAC").val();
        const workStatusFilter = $("#summarystatus").val();
        const completedStatusFilter = $("#monthCD").val();

        const table = $("#report-table");

        // Redraw the DataTable with new filters
        table
            .DataTable()
            .ajax.url(
                "/summary/report?" +
                    $.param({
                        month: monthFilter,
                        department: departmentFilter,
                        personnel: personnelFilter,
                        serviceType: serviceTypeFilter,
                        assessmentMonth: assessmentMonthFilter,
                        workStatus: workStatusFilter,
                        completedStatus: completedStatusFilter,
                    })
            )
            .load();
    });

    // Clear filter button click event
    $("#filterClear").on("click", function () {
        // Clear all filter inputs
        $('input, select:not([name="report-table_length"])').val("");
    });

    // Show Completed Status only when Work Status is "Completed work"
    $("#summarystatus").on("change", function () {
        const selectedStatus = $(this).val();
        if (selectedStatus === "completedwork") {
            $(".summarycwStatus").removeClass("hidden");
        } else {
            $(".summarycwStatus").addClass("hidden");
            $("#summarycwStatus").val("");
        }
    });
});
