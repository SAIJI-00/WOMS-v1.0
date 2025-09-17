import {
    fetchImages,
    ajaxWithDataTable,
    generateDataAttributes,
    csrf_token,
    modal,
    validationAlert,
    parseDate,
    withdrawtable,
    fetchneeds,
    clearneedtable,
    cancellationfunc,
} from "./helpers";

function fetchwithdrawMaterials(pra_id) {}
$(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    const fetchdata = $("#fetchdata").val() ?? 0;
    function _ajax(
        url,
        formData,
        customClass = "",
        onSuccess = null,
        onError = null,
        table
    ) {
        Swal.fire({
            title: "Submit Form",
            text: "Are you sure to submit this form?",
            icon: "warning",
            customClass: customclass,
            showCancelButton: true,
            confirmButtonText: "Yes, Submit it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url, // Replace with your endpoint
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while the request is being processed.",
                            icon: "info",
                            customClass: customClass,
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            },
                        });
                    },
                    success: function (response) {
                        $(table).DataTable().ajax.reload();
                        Swal.fire({
                            title: "Success",
                            text: "Your request has been processed successfully.",
                            icon: "success",
                            showCloseButton: true,
                            customClass: {
                                confirmButton:
                                    "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                            },
                        });
                        // Invoke the success callback if provided
                        if (onSuccess && typeof onSuccess === "function") {
                            onSuccess(response);
                        }
                    },
                    error: function (xhr, status, error) {
                        const errorMessage =
                            xhr.responseText ||
                            "An error occurred while processing your request.";
                        Swal.fire({
                            title: "Error",
                            text: errorMessage,
                            icon: "error",
                            showCloseButton: true,
                        });

                        // Invoke the error callback if provided
                        if (onError && typeof onError === "function") {
                            onError(xhr, status, error);
                        }
                    },
                });
            }
        });
    }

    const validatealert = (title, text) => {
        Swal.fire({
            title: `${title} field is empty`,
            text: `Please input ${text} to apply this status`,
            icon: "warning",
            customClass: {
                confirmButton:
                    "bg-red-600 text-white font-medium py-2 px-4 rounded",
            },
        });
    };
    const customclass = {
        icon: "text-sm",
        title: "text-lg",
        confirmButton: "bg-nav-normal hover:bg-nav-hovered",
        cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
    };
    const columndefspending = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];
    const user_id = $("#adid").val();
    const tablecolumnpending = [
        { data: "control_num" },
        { data: "created_at" },
        {
            data: "name",
        },
        { data: "selected_services" },
        {
            data: null,
            render: function (data, type, row) {
                let buttons;
                if (user_id === "2") {
                    const viewdata1 = generateDataAttributes({
                        service_request_id: row.id,
                        control_num: row.control_num,
                        requeston: row.created_at,
                        name: row.name,
                        num: row.num,
                        department: row.department,
                        date_need: row.date_need,
                        time_need: row.time_need,
                        selected_services: row.selected_services,
                        description: row.description,
                        location: row.location,
                    });
                    buttons = `
                    <div class="flex flex-row gap-2 w-full justify-center items-center">
                        <button id="approved" ${viewdata1} class="bg-green-600 hover:bg-green-700 p-2 rounded-md" title="This is button for request approval form">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-white">
                              <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 0 1 .208 1.04l-9 13.5a.75.75 0 0 1-1.154.114l-6-6a.75.75 0 0 1 1.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button id="disapproved" ${viewdata1} class="bg-red-600 hover:bg-red-700 p-2 rounded-md" title="This is button for request disapproval form">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-white">
                              <path fill-rule="evenodd" d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                        `;
                } else if (user_id === "1") {
                    const viewdata2 = generateDataAttributes({
                        service_request_id: row.id,
                        control_num: row.control_num,
                        requeston: row.created_at,
                        name: row.name,
                        num: row.num,
                        department: row.department,
                        date_need: row.date_need,
                        time_need: row.time_need,
                        selected_services: row.selected_services,
                        description: row.description,
                        location: row.location,
                        status: row.status,
                        //admin assessment
                        personnel_id: row.personnel_id,
                        priority_level: row.priority_level,
                        work_complexity: row.work_complexity,
                        aremarks: row.aremarks,
                    });

                    buttons = `
                        <div class="flex flex-row gap-2 w-full justify-center items-center">
                            <button id="gsuAssessment" ${viewdata2} class="bg-green-600 hover:bg-green-700 p-2 rounded-md" title="Submit to assigned personnel">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5 text-white">
                                  <path fill-rule="evenodd" d="M19.916 4.626a.75.75 0 0 1 .208 1.04l-9 13.5a.75.75 0 0 1-1.154.114l-6-6a.75.75 0 0 1 1.06-1.06l5.353 5.353 8.493-12.74a.75.75 0 0 1 1.04-.207Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                        `;
                }
                return buttons;
            },
        },
    ];
    const servicerequestContent = (button) => {
        var row = {
            control_num: button.data("control_num"),
            requested_at: button.data("requeston"),
            name: button.data("name"),
            mobilenum: button.data("num"),
            department: button.data("department"),
            date_need: button.data("date_need"),
            time_need: button.data("time_need"),
            selected_services: button.data("selected_services"),
            description: button.data("description"),
            location: button.data("location"),
            //admin assessment
            admindateassess: button.data("assignedon"),
            personnelname: button.data("personnel_name"),
            prioritylevel: button.data("priority_level"),
            complexitylevel: button.data("work_complexity"),
            adRemark: button.data("aremarks"),
            //personnel assessment
            personneldateassess: button.data("assessmenton"),
            startDate: button.data("start_date"),
            endDate: button.data("end_date"),
            perRemarks: button.data("premarks"),
        };
        // console.table(row);
        $.each(row, function (key, value) {
            $(`.${key}`).text(value || "N/A");
        });
    };
    if (user_id === "2") {
        ajaxWithDataTable(
            "#pendingRequests",
            `/servicereq/data/admin/pending/${fetchdata}`,
            columndefspending,
            tablecolumnpending
        );
    } else if (user_id === "1") {
        ajaxWithDataTable(
            "#approvedAdminRequests",
            `/servicereq/data/admin/approved/${fetchdata}`,
            columndefspending,
            tablecolumnpending
        );
        ajaxWithDataTable(
            "#disapprovedAdminRequests",
            `/servicereq/data/admin/disapproved/${fetchdata}`,
            columndefspending,
            tablecolumnpending
        );
    }

    $("#pendingRequests").on("click", "#approved", function () {
        var button = $(this);
        var id = $(this).data("service_request_id");
        $(".service_request_id").val(id);
        $(".exetype").val("create");
        servicerequestContent(button);
        $(".approved").removeClass("hidden");
        $(".disapproved").addClass("hidden");
        modal("#pending-request-modal", true);
    });
    $("#approvedAdminRequests").on("click", "#gsuAssessment", function () {
        var button = $(this);
        var id = $(this).data("service_request_id");

        $("#pleveldropdown").val(button.data("priority_level"));
        $("#wcomplexitydropdown").val(button.data("work_complexity"));
        $("#approvedTextarea").val(button.data("aremarks"));
        $("#assigned-personnel").val(button.data("personnel_id"));

        $(".service_request_id").val(id);
        $(".exetype").val("update");

        servicerequestContent(button);
        $(".approved").removeClass("hidden");
        $(".disapproved").addClass("hidden");
        modal("#pending-request-modal", true);
    });
    $("#modalForm-approved").on("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        // for (const [key, value] of formData.entries()) {
        //     console.log(`${key}: ${value}`);
        // }
        if (!$("#assigned-personnel").val()) {
            validatealert("Assigned Personnel", "assigned personnel");
            return;
        } else if (!$("#pleveldropdown").val()) {
            validatealert("Priority Level", "priority level");
            return;
        } else if (!$("#wcomplexitydropdown").val()) {
            validatealert("Work Complexity", "work complexity");
            return;
        } else if (!$("#approvedTextarea").val()) {
            validatealert("Remarks", "remarks");
            return;
        }

        _ajax(
            "/admin-request-assessment",
            formData,
            customclass,
            function (response) {
                // console.log("Success! Data received:", response);
                modal("#pending-request-modal", false);
                $("textarea, select").val("");
                // $(".charCount").text("0");
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText);
            },
            "#pendingRequests, #approvedAdminRequests"
        );
    });
    $("#pendingRequests").on("click", "#disapproved", function () {
        var button = $(this);
        var id = $(this).data("service_request_id");
        $(".service_request_id").val(id);
        $(".exetype").val("create");
        servicerequestContent(button);
        $(".disapproved").removeClass("hidden");
        $(".approved").addClass("hidden");
        modal("#pending-request-modal", true);
    });
    $("#disapprovedAdminRequests").on("click", "#gsuAssessment", function () {
        var button = $(this);
        var id = $(this).data("service_request_id");

        $("#disapprovedTextarea").val(button.data("aremarks"));

        $(".service_request_id").val(id);
        $(".exetype").val("update");
        servicerequestContent(button);
        $(".disapproved").removeClass("hidden");
        $(".approved").addClass("hidden");
        modal("#pending-request-modal", true);
    });
    $("#modalForm-disapproved").on("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        // for (const [key, value] of formData.entries()) {
        //     console.log(`${key}: ${value}`);
        // }
        if (!$("#disapprovedTextarea").val()) {
            validatealert("Remarks", "remarks");
            return;
        }

        _ajax(
            "/admin-request-assessment",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                modal("#pending-request-modal", false);
                $("textarea, select").val("");
                // $(".charCount").text("0");
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText);
            },
            "#pendingRequests, #disapprovedAdminRequests"
        );
    });
    $("#closeapproved, #closedisapproved").on("click", function () {
        modal("#pending-request-modal", false);
        $(
            "textarea, select:not([name='approvedAdminRequests_length'], [name='disapprovedAdminRequests_length'], [name='pendingRequests_length'])"
        ).val("");
        // $(".charCount").text("0");
    });

    const columndefspending_requester = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnpending_requester = [
        { data: "control_num" },
        { data: "created_at" },
        {
            data: "name",
        },
        { data: "selected_services" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    service_request_id: row.id,
                    control_num: row.control_num,
                    requeston: row.created_at,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                });
                var user = $("#user_type").val();
                if(user === "staff") {
                    return `
                    <div class="flex flex-row gap-1">
                        <button class="bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white" id="view" ${viewdata}>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                    `;
                }else{
                    return `
                        <div class="flex flex-row gap-1">
                            <button class="bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white" id="view" ${viewdata}>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                                  <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                  <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <button class="cancel-req-btn bg-red-600 hover:bg-red-700 p-2 rounded-md flex flex-row gap-1 text-white text-sm" data-id="${row.id}" data-controlnum="${row.control_num}" title="Cancel Request">
                                CANCEL
                            </button>
                        </div>
                    `;
                }
            },
        },
    ];

    $("#pendingRequests-requester").on("click", ".cancel-req-btn", function () {
        var srID = $(this).data("id");
        var controlnum = $(this).data("controlnum");
        cancellationfunc(srID, "#pendingRequests-requester", controlnum);
    });

    const requester_id = $("#user_id").val();
    ajaxWithDataTable(
        "#pendingRequests-requester",
        `/servicereq/data/requester/${requester_id}`,
        columndefspending_requester,
        tablecolumnpending_requester
    );
    ajaxWithDataTable(
        "#pendingRequests-staff",
        `/servicereq/data/staff/pending/${fetchdata}`,
        columndefspending_requester,
        tablecolumnpending_requester
    );

    $("#pendingRequests-requester, #pendingRequests-staff").on(
        "click",
        "#view",
        function (e) {
            e.preventDefault();
            var button = $(this);
            $(".rs-modal-container").removeClass("h-[41rem]");
            modal("#pending-request-requester-modal", true);
            servicerequestContent(button);
        }
    );

    $("#pendingRequests-requester").on("click", "#resubmit", function () {
        var button = $(this);
        const preselectedData = button.data("selected_services");
        const selectedOptions = preselectedData
            .split("/ ")
            .map((item) => item.trim());

        const $selectEl = $("#service_details"); // Your select element
        const select = window.HSSelect.getInstance($selectEl[0]);

        // Find matching values in the dropdown options
        const matchingValues = $selectEl
            .find("option")
            .filter(function () {
                return selectedOptions.includes($(this).text());
            })
            .map(function () {
                return $(this).val();
            })
            .get();

        // Set the matching values as selected
        select.setValue(matchingValues);

        // Find any unmatched options and place them in the textarea #other_service
        const unmatchedOptions = selectedOptions.filter(function (option) {
            return !$selectEl.find("option").is(function () {
                return $(this).text() === option;
            });
        });

        const $otherServiceTextArea = $("#other_service");
        if (unmatchedOptions.length > 0) {
            // Join the unmatched options and display them in the textarea
            $otherServiceTextArea.val(unmatchedOptions.join(", "));
        } else {
            // Clear the textarea if no unmatched options
            $otherServiceTextArea.val("");
        }

        $("#description").val(button.data("description"));
        $("#location").val(button.data("location"));
        $(".request-request-service").removeClass("hidden");
        $(".service-request-details").addClass("hidden");
        modal("#pending-request-requester-modal", true);
    });

    $("#close-pending-request-requester").on("click", function () {
        modal("#pending-request-requester-modal", false);
        $(".request-request-service").addClass("hidden");
        $(".service-request-details").removeClass("hidden");
        $(".rs-modal-container").addClass("h-[41rem]");
    });
    const columndefsassignedrequest = [
        {
            targets: [5],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnassignedrequest = [
        { data: "control_num" },
        { data: "assignedOn" },
        { data: "selected_services" },
        { data: "priority_level" },
        { data: "work_complexity" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    requeston: row.requeston,
                    requester_id: row.requester_id,
                    control_num: row.control_num,
                    created_at: row.created_at,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    assignedon: row.assignedOn,
                    personnel_name: row.personnel_name,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                });
                return `
                    <div class="flex flex-wrap gap-2">
                        <select id="workstatus">
                            <option value="" Selected disabled >Select Status</option>
                            <option value="inprogresswork">In Progress Work</option>
                            <option value="pendingwork">Pending Work</option>
                            <option value="closedwork">Closed Work</option>
                            <option value="majorwork">Major/Repair Work</option>
                        </select>
                        <button id="applyStatus" class="text-nowrap p-2 bg-green-600 hover:bg-green-700 text-white uppercase" data-id="${row.id}" ${viewdata}>Apply Status</button>
                    </div>
                    `;
            },
        },
    ];

    ajaxWithDataTable(
        "#assignedrequest",
        "/assignedrequest/data",
        columndefsassignedrequest,
        tablecolumnassignedrequest
    );

    const closeandclear = () => {
        modal("#task-request-modal", false);
        $("input, select:not(#workstatus), textarea").val("");
        $(
            ".closedwork, .inprogresswork, .majorwork, .pendingwork, .eval-inprogresswork"
        ).addClass("hidden");
    };

    $("#assignedrequest").on("click", "#applyStatus", function () {
        const id = $(this).data("id");
        const requester_id = $(this).data("requester_id");
        const row = $(this).closest("tr");
        const select = row.find("#workstatus").val();
        const button = $(this);
        servicerequestContent(button);
        if (!select) {
            Swal.fire({
                title: "Select field is empty",
                text: "Please select a approriete status to apply",
                icon: "warning",
                showCloseButton: true,
                customClass: {
                    confirmButton:
                        "bg-green-600 text-white font-medium py-2 px-4 rounded",
                },
            });
        } else {
            $("#ipw-ara_id, #cw-ara_id, #pw-ara_id, #mw-ara_id").val(id);
            $(
                "#pw-requester_id, #cw-requester_id, #ipw-requester_id, #mw-requester_id, #eval-requester_id"
            ).val(requester_id);
            if (select === "pendingwork") {
                fetchneeds(id, "materials", "#neeedmaterials");
                fetchneeds(id, "skilledpersonnels", "#neeedskilledpersonnel");
            }
            $("." + select).removeClass("hidden");
            modal("#task-request-modal", true);
        }
    });
    //delete need row
    $("#neeedmaterials, #neeedskilledpersonnel").on(
        "click",
        ".delete-btn",
        function () {
            var id = $(this).data("id");
            var ara_id = $("#pw-ara_id").val();
            Swal.fire({
                title: "Delete Needs",
                text: "Are you sure to remove this row?",
                icon: "warning",
                customClass: customclass,
                showCancelButton: true,
                confirmButtonText: "Yes, Delete it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show a loader while processing the AJAX request
                    Swal.fire({
                        title: "Processing...",
                        text: "Please wait while the request is being processed.",
                        icon: "info",
                        customClass: customclass,
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        },
                    });
                    $.ajax({
                        url: "/fetchneed/delete",
                        type: "DELETE",
                        data: {
                            id: id,
                        },
                        beforeSend: function () {
                            clearneedtable(
                                "#neeedmaterials, #neeedskilledpersonnel"
                            );
                        },
                        success: function (response) {
                            Swal.close();
                            // console.log(response);
                            if (response.success) {
                                Swal.fire({
                                    toast: true,
                                    position: "top-end",
                                    icon: "success",
                                    title: "Delete Successfull",
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true,
                                    customClass: {
                                        title: "text-sm",
                                    },
                                });
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: "Something went wrong.",
                                    icon: "error",
                                    customClass: {
                                        confirmButton:
                                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                });
                            }
                            fetchneeds(ara_id, "materials", "#neeedmaterials");
                            fetchneeds(
                                ara_id,
                                "skilledpersonnels",
                                "#neeedskilledpersonnel"
                            );
                        },
                        error: function (xhr, status, error) {
                            Swal.close(); // Close the loader
                            console.error(xhr.responseText);
                            Swal.fire({
                                title: "Error",
                                text: "Failed to process the request.",
                                icon: "error",
                                customClass: {
                                    confirmButton:
                                        "bg-green-600 text-white font-medium py-2 px-4 rounded",
                                },
                            });
                        },
                    });
                }
            });
        }
    );
    //handle in progress work assessment
    $("#ipw-modalForm").on("submit", function (e) {
        e.preventDefault();
        if (!$("#ipwTextarea").val()) {
            $("#ipwTextarea").val("No Remarks");
        }
        var today = new Date();
        var dateString = today.toISOString().split("T")[0];
        var formData = new FormData(this);
        formData.append("status", "inprogresswork");
        formData.append("start_date", dateString);
        // for (const [key, value] of formData.entries()) {
        //     console.log(`${key}: ${value}`);
        // }
        _ajax(
            "/personnel-request-assessment",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                $("#workinprogress").DataTable().ajax.reload();
                closeandclear();
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText); // Log the error
            },
            "#assignedrequest, #pendingwork"
        );
    });
    //handle closed work assessment
    $("#cw-modalForm").on("submit", function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append("status", "closedwork");
        if (!$("#cwTextarea").val()) {
            validatealert("Remark", "remark");
            return;
        }
        _ajax(
            "/personnel-request-assessment",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                closeandclear();
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText); // Log the error
            },
            "#assignedrequest"
        );
    });
    //handle major work assessment
    $("#mw-modalForm").on("submit", function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append("status", "majorwork");
        if (!$("#mwTextarea").val()) {
            validatealert("Remark", "remark");
            return;
        }
        _ajax(
            "/personnel-request-assessment",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                closeandclear();
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText); // Log the error
            },
            "#assignedrequest"
        );
    });

    const executependingwork = (formData, customclass) => {
        _ajax(
            "/personnel-request-assessment",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                $("#pendingwork").DataTable().ajax.reload();
                closeandclear();
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
            },
            "#assignedrequest"
        );
    };
    //handle pending work assessment
    $("#pw-modalForm").on("submit", function (e) {
        e.preventDefault();
        const noDataRowMaterials = $("#neeedmaterials tr")
            .find("td[colspan='4']")
            .text()
            .trim();
        const noDataRowPersonnel = $("#neeedskilledpersonnel tr")
            .find("td[colspan='4']")
            .text()
            .trim();
        var formData = new FormData(this);
        formData.append("status", "pendingwork");
        if (!$(".pw-startdate").val()) {
            validatealert("Target start date", "target start date");
            return;
        } else if (!$(".pw-enddate").val()) {
            validatealert("Target end date", "target end date");
            return;
        } else if (!$("#pwTextarea").val()) {
            validatealert("Remarks", "remarks");
            return;
        }
        if (
            noDataRowMaterials === "No data existing" ||
            noDataRowPersonnel === "No data existing"
        ) {
            Swal.fire({
                title: "Materials or Skilled Personnel Needs",
                text: "Are you sure to sumbit this without putting a material or personnel needs?",
                icon: "warning",
                customClass: customclass,
                showCancelButton: true,
                confirmButtonText: "Yes, Submit it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    executependingwork(formData, customclass);
                }
            });
        } else {
            // alert("test");
            executependingwork(formData, customclass);
        }
    });

    $("#needsBtn").on("click", function () {
        var ara_id = $("#pw-ara_id").val();
        var need_type = $("#need_type");
        var description = $("#description");
        var quantity = $("#quantity");
        var unit = $("#unit");

        // Frontend validation
        if (!need_type.val()) {
            validationAlert("Need Type", "need type");
            return; // Stop execution if invalid
        }
        if (!description.val()) {
            validationAlert("Description", "description");
            return; // Stop execution if invalid
        }
        if (!quantity.val()) {
            validationAlert("Quantity", "quantity");
            return; // Stop execution if invalid
        }

        // AJAX request
        $.ajax({
            url: "/pending-materials-need",
            type: "POST",
            data: {
                ara_id: ara_id,
                need_type: need_type.val(),
                description: description.val(),
                quantity: quantity.val(),
                unit: unit.val(),
            },
            beforeSend: function () {
                Swal.fire({
                    title: "Processing...",
                    text: "Please wait while the request is being processed.",
                    icon: "info",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    },
                });
            },
            success: function (response) {
                fetchneeds(ara_id, "materials", "#neeedmaterials");
                fetchneeds(
                    ara_id,
                    "skilledpersonnels",
                    "#neeedskilledpersonnel"
                );
                need_type.val("");
                description.val("");
                quantity.val("");
                unit.val("");
                Swal.fire({
                    toast: true,
                    position: "top-end",
                    icon: "success",
                    title: "Need added successfully",
                    showConfirmButton: false,
                    timer: 2000,
                });
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Failed to add the need. Please try again.",
                    customClass: {
                        confirmButton:
                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                    },
                });
            },
        });
    });

    $(
        "#ipwcloseassignedrequest, #cwcloseassignedrequest, #mwcloseassignedrequest, #pwcloseassignedrequest, #evalipcloseassignedrequest, #evalpwcloseassignedrequest"
    ).on("click", function () {
        closeandclear();
    });

    const columndefsworkinprogress = [
        {
            targets: [5],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnworkinprogress = [
        { data: "control_num" },
        { data: "assessment_date" },
        { data: "selected_services" },
        { data: "start_date" },
        { data: "end_date" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    requester_id: row.requester_id,
                    control_num: row.control_num,
                    requeston: row.requeston,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    ara_id: row.id,
                    personnel_id: row.personnel_id,
                    personnel_name: row.personnel_name,
                    assignedon: row.assignedOn,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                    //personnel assessment
                    pra_id: row.pra_id,
                    start_date: row.start_date,
                    end_date: row.end_date,
                    premarks: row.premarks,
                    assessmenton: row.assessment_date,
                });
                return `<button class="evaluate-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white" ${viewdata}>Evaluate</button>`;
            },
        },
    ];

    ajaxWithDataTable(
        "#workinprogress",
        "/workinprogress/data/inprogresswork",
        columndefsworkinprogress,
        tablecolumnworkinprogress
    );

    $("#workinprogress").on("click", ".evaluate-btn", function () {
        var button = $(this);
        var ara_id = button.data("ara_id");
        var pra_id = button.data("pra_id");
        var requester_id = button.data("requester_id");
        var personnel_id = button.data("personnel_id");
        $("#eval-ipw-ara_id").val(ara_id);
        $("#eval-ipw-pra_id").val(pra_id);
        $("#eval-requester_id").val(requester_id);
        $("#eval-personnel_id").val(personnel_id);
        const workphase = $("#workphase").val();
        const beforeImages = $("#imageGallery-before img").length;
        const afterImages = $("#imageGallery-after img").length;

        if (beforeImages !== 2) {
            $("#workphase option[value='before']").removeClass("hidden");
        } else {
            $("#workphase option[value='before']").addClass("hidden");
        }

        if (afterImages !== 2) {
            $("#workphase option[value='after']").removeClass("hidden");
        } else {
            $("#workphase option[value='after']").addClass("hidden");
        }

        withdrawtable("#ipw-withdrawnmaterials", pra_id);
        fetchImages(pra_id);
        $(".eval-inprogresswork").removeClass("hidden");
        modal("#task-request-modal", true);
        servicerequestContent(button);
    });
    const columndefspendingwork = [
        {
            targets: [5],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnpendingwork = [
        { data: "control_num" },
        { data: "assessment_date" },
        { data: "selected_services" },
        { data: "start_date" },
        { data: "end_date" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    control_num: row.control_num,
                    requeston: row.requestOn,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    ara_id: row.id,
                    assignedon: row.assignedOn,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                    //personnel assessment
                    start_date: row.start_date,
                    end_date: row.end_date,
                    premarks: row.premarks,
                    assessmenton: row.assessment_date,
                });
                return `
                <div class="flex flex-col gap-2">
                    <button class="start-working-btn bg-nav-normal hover:bg-nav-hovered text-white p-2 rounded-md" ${viewdata}>View</button>
                </div>`;
            },
        },
    ];

    ajaxWithDataTable(
        "#pendingwork",
        "/workinprogress/data/pendingwork",
        columndefspendingwork,
        tablecolumnpendingwork
    );

    $("#pendingwork").on("click", ".start-working-btn", function () {
        var button = $(this);
        var id = button.data("ara_id");
        $("#startpending").val("1");
        var startDateRaw = button.data("start_date"); // e.g., "Dec 20 2024"
        var endDateRaw = button.data("end_date"); // e.g., "Dec 25 2024"
        // Parse the date strings
        var startDate = parseDate(startDateRaw);
        var endDate = parseDate(endDateRaw);
        // Set the values for the date inputs
        $(".ipw-startdate").val(startDate);
        $(".ipw-enddate").val(endDate);
        $("#ipw-ara_id").val(id);
        //Show modal and update content
        $(".inprogresswork").removeClass("hidden");
        modal("#task-request-modal", true);
        servicerequestContent(button);
    });

    const columndefsipwmaterials = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];

    const tablecolumnipwmaterials = [
        { data: "material_name" },
        { data: "material_stocks" },
        { data: "material_unit" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    ipwid: row.id,
                    ipwmname: row.material_name,
                    ipwmstocks: row.material_stocks,
                    ipwmunit: row.material_unit,
                });
                return `<button class="withdraw-stock bg-green-600 hover:bg-green-700 p-1 text-white rounded-md" type="button" ${viewdata}>Add</button>`;
            },
        },
    ];

    ajaxWithDataTable(
        "#ipw-materials",
        "/ipwmaterials/data",
        columndefsipwmaterials,
        tablecolumnipwmaterials
    );

    $("#ipw-materials").on("click", ".withdraw-stock", function () {
        const materialId = $(this).data("ipwid");
        const unit = $(this).data("ipwmunit");
        const pra_id = $("#eval-ipw-pra_id").val();

        Swal.fire({
            title: "Enter quantity to withdraw and unit:",
            html: `
            <input type="number" id="withdraw-quantity" class="swal2-input" placeholder="Quantity">
            <input type="text" id="withdraw-unit" class="swal2-input" placeholder="Unit" value="${unit}">
        `,
            showCancelButton: true,
            confirmButtonText: "Save",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton:
                    "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded ml-2",
            },
            preConfirm: () => {
                const quantity =
                    document.getElementById("withdraw-quantity").value;
                const unitInput =
                    document.getElementById("withdraw-unit").value;

                if (!quantity) {
                    Swal.showValidationMessage("You need to enter a quantity!");
                    return false;
                }
                if (!unitInput) {
                    Swal.showValidationMessage("You need to enter a unit!");
                    return false;
                }

                return {
                    quantity,
                    unit: unitInput,
                };
            },
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Processing...",
                    text: "Please wait while the request is being processed.",
                    icon: "info",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    },
                });

                $.ajax({
                    url: "/materials/withdraw",
                    type: "POST",
                    data: {
                        _token: csrf_token(),
                        pra_id: pra_id,
                        id: materialId,
                        quantity: result.value.quantity,
                        unit: result.value.unit,
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#ipw-materials, #ipw-withdrawnmaterials")
                                .DataTable()
                                .ajax.reload();
                            Swal.fire({
                                title: "Success",
                                text: "Stock deducted successfully!",
                                icon: "success",
                                customClass: {
                                    confirmButton:
                                        "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                                },
                            });
                        } else {
                            Swal.fire(
                                "Error",
                                "Failed to deduct stock.",
                                "error"
                            );
                        }
                    },
                    error: function (error, xhr, status) {
                        Swal.fire("Error", "An error occurred.", "error");
                        console.log(error + " " + xhr + " " + status);
                    },
                });
            }
        });
    });

    function completeform(pra_id, complete_remarks, sr_id, personnel_id) {
        var today = new Date();
        var end_date = today.toISOString().split("T")[0];
        Swal.fire({
            title: "Confirmation!",
            text: "Are you sure to submit the form?",
            icon: "warning",
            customClass: customclass,
            showCancelButton: true,
            confirmButtonText: "Yes, Submit it",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/personnel-request-assessment/markcomplete", // Backend route
                    method: "POST",
                    data: {
                        pra_id: pra_id,
                        complete_remarks: complete_remarks,
                        sr_id: sr_id,
                        personnel_id: personnel_id,
                        end_date: end_date,
                    },
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while the request is being processed.",
                            icon: "info",
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            showConfirmButton: false,
                            willOpen: () => {
                                Swal.showLoading();
                            },
                        });
                    },
                    success: function (response) {
                        Swal.close();
                        Swal.fire({
                            title: "Submitted!",
                            text: "Your submission has been processed.",
                            icon: "success",
                            customClass: {
                                confirmButton:
                                    "bg-green-600 text-white font-medium py-2 px-4 rounded",
                            },
                        });
                        // Reload or update the DataTable if necessary
                        $("#workinprogress").DataTable().ajax.reload();
                        closeandclear();
                    },
                    error: function (xhr, status, error) {
                        console.error("Error details:", error);
                        Swal.fire({
                            title: "Error",
                            text: "An error occurred while submitting the data.",
                            icon: "error",
                            customClass: {
                                confirmButton:
                                    "bg-red-600 text-white font-medium py-2 px-4 rounded",
                            },
                        });
                    },
                });
            }
        });
    }

    $("#eval-ipw-modalForm").on("submit", function (e) {
        e.preventDefault();
        const beforeImages = $("#imageGallery-before img").length;
        const afterImages = $("#imageGallery-after img").length;
        const remarks = $("#eval-ipwTextarea").val();
        const sr_id = $("#eval-requester_id").val();
        const personnel_id = $("#eval-personnel_id").val();
        const tableRows = $("#ipw-withdrawnmaterials tbody tr");
        const hasEmptyCell = tableRows.find("td.dt-empty").length > 0;
        const pra_id = $("#eval-ipw-pra_id").val();

        if (beforeImages !== 2) {
            Swal.fire({
                title: `Image Container`,
                text: `"Before" gallery must contain exactly 2 images. Current count: ${beforeImages}`,
                icon: "warning",
                showCloseButton: true,
                customClass: {
                    confirmButton:
                        "bg-red-600 text-white font-medium py-2 px-4 rounded",
                },
            });
            $("#workphase option[value='before']").removeClass("hidden");
            return;
        }else{
            $("#workphase option[value='before']").addClass("hidden");
        }

        if (afterImages !== 2) {
            Swal.fire({
                title: `Image Container`,
                text: `"After" gallery must contain exactly 2 images. Current count: ${afterImages}`,
                icon: "warning",
                showCloseButton: true,
                customClass: {
                    confirmButton:
                        "bg-red-600 text-white font-medium py-2 px-4 rounded",
                },
            });
            $("#workphase option[value='after']").removeClass("hidden");
            return;
        }else{
            $("#workphase option[value='before']").addClass("hidden");
        }

        if (!remarks) {
            validationAlert("Remarks", "remarks");
            return;
        }

        if (hasEmptyCell) {
            Swal.fire({
                title: "No Materials Withdrawn",
                text: "The table indicates no materials have been withdrawn. Are you sure you want to submit?",
                icon: "warning",
                customClass: customclass,
                showCancelButton: true,
                confirmButtonText: "Yes, submit",
                cancelButtonText: "Cancel",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with the submission
                    completeform(pra_id, remarks, sr_id, personnel_id);
                }
            });
        } else {
            // No empty cells; proceed with the submission
            completeform(pra_id, remarks, sr_id, personnel_id);
            // Add your form submission logic here
        }
    });
});
