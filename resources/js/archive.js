import {
    ajaxWithSweetAlert,
    ajaxWithDataTable,
    csrf_token,
    generateDataAttributes,
    modal,
} from "./helpers";
$(function () {
    const customclass = {
        icon: "text-sm",
        title: "text-lg",
        confirmButton: "bg-nav-normal hover:bg-nav-hovered",
        cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
    };
    const columndefs_delAcc = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_delAcc = [
        { data: "lname" },
        { data: "email" },
        { data: "deleted_at" },
        { data: "user_type" },
        {
            data: null,
            render: function (data, type, row) {
                return `<button class="restore-account p-2 bg-nav-normal  hover:bg-nav-hovered text-white rounded-sm" data-id="${row.user_id}" data-name="${row.lname}">Restore</button>`;
            },
        },
    ];
    const columndefs_delMat = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_delMat = [
        { data: "material_name" },
        { data: "material_stocks" },
        { data: "material_unit" },
        { data: "deleted_at" },
        {
            data: null,
            render: function (data, type, row) {
                return `<button class="restore-servicereq p-2 bg-nav-normal hover:bg-nav-hovered text-white rounded-sm" data-id="${row.id}" data-name="${row.content}">Restore</button>`;
                return `
                
                <button class="restore-material p-2 bg-nav-normal  hover:bg-nav-hovered text-white rounded-sm" data-id="${row.id}" data-controlno="${row.control_no}">Restore</button>`;
            },
        },
    ];
    const columndefs_delSer = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_delSer = [
        { data: "service_name" },
        { data: "service_description" },
        { data: "deleted_at" },
        {
            data: null,
            render: function (data, type, row) {
                return `<button class="restore-service p-2 bg-nav-normal  hover:bg-nav-hovered text-white rounded-sm" data-id="${row.id}" data-name="${row.service_name}">Restore</button>`;
            },
        },
    ];
    const columndefs_delCuz = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_delCuz = [
        {
            data: "type",
            render: function (data, type, row) {
                const typeMapping = {
                    requestform: "Request Form",
                    requestremark: "Request Remark",
                };
                return typeMapping[data] || data; // Default fallback
            },
        },
        {
            data: "category",
            render: function (data, type, row) {
                const categoryMapping = {
                    location: "Location",
                    description: "Description",
                    approvedR: "Approved Remark",
                    disapprovedR: "Disapproved Remark",
                    inprogressR: "In Progress Remark",
                    completedR: "Completed Work Remark",
                    pendingR: "Pending Work Remark",
                    closedR: "Closed Work Remark",
                    majorRepairR: "Major/Repair Work Remark",
                };
                return categoryMapping[data] || data; // Default fallback
            },
        },
        { data: "content" },
        { data: "deleted_at" },
        {
            data: null,
            render: function (data, type, row) {
                return `<button class="restore-customization p-2 bg-nav-normal hover:bg-nav-hovered text-white rounded-sm" data-id="${row.id}" data-name="${row.content}">Restore</button>`;
            },
        },
    ];
    const columndefs_delSerreq = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_delSerreq = [
        { data: "control_num" },
        { data: "selected_services" },
        { data: "deleted_at" },
        { data: "created_at" },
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
                const usertype = $('#user_type').val();
                if(usertype != 'requester'){
                    return `<button class="bg-blue-600 hover:bg-blue-700 p-2 rounded-sm text-white view" ${viewdata}>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                          <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                        </svg>
                    </button>`;
                }else{
                    return `
                        <div class="flex flex-row gap-1">
                            <button class="bg-blue-600 hover:bg-blue-700 p-2 rounded-sm text-white view" ${viewdata}>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                                  <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                  <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <button class="restore-servicereq p-1 bg-nav-normal hover:bg-nav-hovered text-white rounded-sm" data-id="${row.id}" data-controlno="${row.control_num}">Restore</button>
                        </div>
                    `;
                }
            },
        },
    ];

    const types = [
        "users",
        "materials",
        "services",
        "customization",
        "servicerequest",
    ];
    const tables = [
        "#accountArchive",
        "#materialsArchive",
        "#serviceArchive",
        "#customizationArchive",
        "#servicerequestArchive",
    ];
    const columns = [
        tablecolumn_delAcc,
        tablecolumn_delMat,
        tablecolumn_delSer,
        tablecolumn_delCuz,
        tablecolumn_delSerreq,
    ];
    const columndefs = [
        columndefs_delAcc,
        columndefs_delMat,
        columndefs_delSer,
        columndefs_delCuz,
        columndefs_delSerreq,
    ];

    types.forEach((types, index) => {
        ajaxWithDataTable(
            tables[index],
            `/archive/${types}`,
            columndefs[index],
            columns[index]
        );
    });

    $("#accountArchive").on("click", ".restore-account", function (e) {
        e.preventDefault();
        var userId = $(this).data("id");
        var userName = $(this).data("name");
        var route = `/restore/${userId}/users`;
        let formData = csrf_token();

        ajaxWithSweetAlert(
            "Restore Account",
            `Are you sure you want to restore ${userName} account?`,
            "Yes, restore it",
            "Account restore!",
            formData,
            customclass,
            route,
            "PUT",
            "#accountArchive"
        );
    });
    $("#materialsArchive").on("click", ".restore-material", function (e) {
        e.preventDefault();
        var MatId = $(this).data("id");
        var Matname = $(this).data("name");
        var route = `/restore/${MatId}/materials`;
        let formData = csrf_token();

        ajaxWithSweetAlert(
            "Restore Material",
            `Are you sure you want to restore ${Matname} material?`,
            "Yes, restore it",
            "Material restore!",
            formData,
            customclass,
            route,
            "PUT",
            "#materialsArchive"
        );
    });
    $("#serviceArchive").on("click", ".restore-service", function (e) {
        e.preventDefault();
        var SerId = $(this).data("id");
        var Sername = $(this).data("name");
        var route = `/restore/${SerId}/services`;
        let formData = csrf_token();

        ajaxWithSweetAlert(
            "Restore Material",
            `Are you sure you want to restore ${Sername} material?`,
            "Yes, restore it",
            "Material restore!",
            formData,
            customclass,
            route,
            "PUT",
            "#serviceArchive"
        );
    });
    $("#customizationArchive").on(
        "click",
        ".restore-customization",
        function (e) {
            e.preventDefault();
            var CuzId = $(this).data("id");
            var route = `/restore/${CuzId}/customization`;
            let formData = csrf_token();

            ajaxWithSweetAlert(
                "Restore Customization",
                `Are you sure you want to restore this customization?`,
                "Yes, restore it",
                "Customization restore!",
                formData,
                customclass,
                route,
                "PUT",
                "#customizationArchive"
            );
        }
    );
    $("#servicerequestArchive").on(
        "click",
        ".restore-servicereq",
        function (e) {
            e.preventDefault();
            var CuzId = $(this).data("id");
            var controlNO = $(this).data("controlno");
            var route = `/restore/${CuzId}/cancelation`;
            let formData = csrf_token();

            ajaxWithSweetAlert(
                "Restore Customization",
                `Are you sure you want to restore this service request with Control Number: ${controlNO}?`,
                "Yes, restore it",
                "Request restore!",
                formData,
                customclass,
                route,
                "PUT",
                "#servicerequestArchive"
            );
        }
    );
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
    $("#servicerequestArchive").on("click", ".view", function (e) {
        e.preventDefault();
        var button = $(this);
        modal("#service-request-archive-modal", true);
        servicerequestContent(button);
    });
    $("#close-service-request-archive").on("click", function (e) {
        e.preventDefault();
        modal("#service-request-archive-modal", false);
    });
});
