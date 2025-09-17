import { ajaxWithDataTable } from "./helpers";
$(function () {
    var chart, chart1, chart2; // Declare chart variable outside of the AJAX function

    // Default to current year, for example, 2025
    var currentYear = new Date().getFullYear();
    var startDate = currentYear + "-01-01"; // January 1st of the current year
    var endDate = currentYear + "-12-31"; // December 31st of the current year
    var timeLine = "month"; // Default time line is month

    // Set the default values in the form
    $("#startDateChart").val(startDate);
    $("#endDateChart").val(endDate);
    $("#timeLineChart").val(timeLine);

    // Function to fetch and render chart
    function fetchAssessmentAdmin(startDate, endDate, timeLine) {
        $.ajax({
            url: "/assessment/admin", // Replace with your actual endpoint
            method: "GET",
            data: {
                startDate: startDate,
                endDate: endDate,
                timeLine: timeLine,
            },
            success: function (response) {
                $(".service-request-count").text("00");
                $(".service-request-pending").text(response.pending_count);
                $(".service-request-approved").text(response.approved_count);
                $(".service-request-disapproved").text(
                    response.disapproved_count
                );
                const chartOptions = {
                    chart: {
                        height: 300,
                        maxWidth: "100%",
                        type: "line",
                        fontFamily: "Inter, sans-serif",
                        dropShadow: { enabled: false },
                        toolbar: { show: false },
                    },
                    tooltip: { enabled: true, x: { show: false } },
                    dataLabels: { enabled: false },
                    stroke: { width: 6 },
                    grid: {
                        show: true,
                        strokeDashArray: 4,
                        padding: { left: 2, right: 2, top: -26 },
                    },
                    series: [
                        {
                            name: "Approved",
                            data: response.approved,
                            color: "#1c64f2",
                        },
                        {
                            name: "Disapproved",
                            data: response.disapproved,
                            color: "#FDBA8C",
                        },
                    ],
                    legend: { show: true },
                    title: {
                        text: "Service Request Status",
                        align: "center",
                        style: {
                            fontSize: "16px",
                            fontWeight: "thin",
                            color: "#4b5563",
                            marginBottom: "10px",
                        },
                    },
                    stroke: { curve: "smooth" },
                    xaxis: {
                        categories: response.time_units,
                        labels: {
                            show: true,
                            style: {
                                fontFamily: "Inter, sans-serif",
                                cssClass:
                                    "text-xs font-normal fill-gray-500 pl-2",
                            },
                        },
                        title: {
                            text: "Date Request Assessment",
                            style: { fontWeight: "bold" },
                        },
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                    },
                    yaxis: { show: false },
                };

                // Destroy the existing chart if it exists
                if (chart) {
                    chart.destroy();
                }

                // Create a new chart instance
                chart = new ApexCharts(
                    document.querySelector("#chartContainer"),
                    chartOptions
                );
                chart.render();
            },
            error: function (error) {
                console.log("Error fetching data", error);
            },
        });
    }

    // Function to fetch and render chart
    function fetchAssessmentPersonnel(startDate, endDate, timeLine) {
        $.ajax({
            url: "/assessment/personnel", // Replace with your actual endpoint
            method: "GET",
            data: {
                startDate: startDate,
                endDate: endDate,
                timeLine: timeLine,
            },
            success: function (response) {
                $(".personnel-assessment-count").text("00");
                $(".personnel-assessment-inprogess").text(
                    response.inprogresswork_count == 0
                        ? "00"
                        : response.inprogresswork_count
                );
                $(".personnel-assessment-pending").text(
                    response.pendingwork_count == 0
                        ? "00"
                        : response.pendingwork_count
                );
                $(".personnel-assessment-close").text(
                    response.closedwork_count == 0
                        ? "00"
                        : response.closedwork_count
                );
                $(".personnel-assessment-major").text(
                    response.majorwork_count == 0
                        ? "00"
                        : response.majorwork_count
                );
                const chartOptions = {
                    chart: {
                        height: 300,
                        maxWidth: "100%",
                        type: "bar",
                        fontFamily: "Inter, sans-serif",
                        dropShadow: { enabled: false },
                        toolbar: { show: false },
                    },
                    tooltip: { enabled: true, x: { show: false } },
                    dataLabels: { enabled: false },
                    stroke: { width: 6 },
                    grid: {
                        show: true,
                        strokeDashArray: 4,
                        padding: { left: 2, right: 2, top: -26 },
                    },
                    series: [
                        {
                            name: "Closed Work",
                            data: response.closedwork,
                            color: "#dc2626",
                        },
                        {
                            name: "Major/Repair Work",
                            data: response.majorwork,
                            color: "#9a3412",
                        },
                    ],
                    legend: { show: true },
                    title: {
                        text: "Personnel Assessment Static Status",
                        align: "center",
                        style: {
                            fontSize: "16px",
                            fontWeight: "thin",
                            color: "#4b5563",
                            marginBottom: "10px",
                        },
                    },
                    stroke: { curve: "smooth" },
                    xaxis: {
                        categories: response.time_units,
                        labels: {
                            show: true,
                            style: {
                                fontFamily: "Inter, sans-serif",
                                cssClass:
                                    "text-xs font-normal fill-gray-500 pl-2",
                            },
                        },
                        title: {
                            text: "Date Request Assessment",
                            style: { fontWeight: "bold" },
                        },
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                    },
                    yaxis: { show: false },
                };

                // Destroy the existing chart if it exists
                if (chart2) {
                    chart2.destroy();
                }

                // Create a new chart instance
                chart2 = new ApexCharts(
                    document.querySelector("#chartContainer3"),
                    chartOptions
                );
                chart2.render();
            },
            error: function (error) {
                console.log("Error fetching data", error);
            },
        });
    }

    // Initial chart load
    fetchAssessmentAdmin(startDate, endDate, timeLine);
    fetchAssessmentPersonnel(startDate, endDate, timeLine);

    // Handle form submit to update chart
    $("#filterForm").submit(function (e) {
        e.preventDefault();

        // Get the selected filter values
        startDate = $("#startDateChart").val();
        endDate = $("#endDateChart").val();
        timeLine = $("#timeLineChart").val();

        // Ensure dates are within the same year
        var startYear = new Date(startDate).getFullYear();
        var endYear = new Date(endDate).getFullYear();

        fetchAssessmentAdmin(startDate, endDate, timeLine);
    });

    $.ajax({
        url: "/complete-counts-status", // URL defined in the route
        method: "GET",
        dataType: "json",
        success: function (data) {
            $(".e").text(data.counts.early);
            $(".o").text(data.counts.ontime);
            $(".l").text(data.counts.late);
            $(".t").text(data.counts.totals);
            var chartOptions = {
                chart: {
                    type: "pie", // Change chart type to 'pie'
                    height: 250,
                },
                stroke: {
                    colors: ["white"],
                    lineCap: "",
                },
                series: data.series[0].data, // Use the data array for pie chart
                labels: data.categories, // Pie chart labels
                title: {
                    text: "Work Completion Status",
                    style: {
                        fontSize: "16px",
                        fontWeight: "thin",
                        color: "#4b5563",
                        marginBottom: "10px",
                    },
                },
                colors: ["#1E90FF", "#28A745", "#FF6347"], // Colors for Early, On Time, Late
                dataLabels: {
                    enabled: true, // Show data labels
                    formatter: function (val) {
                        return val + "%"; // Add percentage symbol
                    },
                },
                legend: {
                    position: "bottom",
                },
            };

            if (chart1) {
                chart1.destroy();
            }

            // Create a new chart instance
            chart1 = new ApexCharts(
                document.querySelector("#chartContainer1"),
                chartOptions
            );
            chart1.render();
        },
        error: function (error) {
            console.error("Error fetching chart data:", error);
        },
    });

    $.ajax({
        url: "/account-count",
        method: "GET",
        dataType: "json",
        success: function (response) {

            // Loop through the response and append counts to each container
            response.user_types.forEach((userType, index) => {
                const acceptContainer = `.${userType}-accept`;
                const pendingContainer = `.${userType}-pending`;
                $(acceptContainer).text(
                    response.accept[index] == 0
                        ? "00"
                        : response.accept[index]);
                $(pendingContainer).text(
                    response.pending[index] == 0
                        ? "00"
                        : response.pending[index]);
            });
        },
        error: function (xhr, status, error) {
            console.error("Error fetching data:", error);
        },
    });

    $.ajax({
        url: "/evaluation/counts",
        method: "GET",
        dataType: "json",
        success: function (response) {

            $('.evaluated-request').text(response.evaluated_count == 0
                ? "00"
                : response.evaluated_count);
            $('.unevaluated-request').text(response.unevaluated_count == 0
                ? "00"
                : response.unevaluated_count);
        },
        error: function (xhr, status, error) {
            console.error("Error fetching data:", error);
        },
    });

    const columndefservicecount = [
        {
            targets: 0, // The index of the new rank column
            orderable: false, // Make the rank column non-orderable
            searchable: false, // Make the rank column non-searchable
        },
    ];

    const tablecolumnservicecount = [
        { data: "service_name" },
        { data: "count" },
    ];

    ajaxWithDataTable(
        "#service-count-table",
        "/selected-services",
        columndefservicecount,
        tablecolumnservicecount
    );
});
