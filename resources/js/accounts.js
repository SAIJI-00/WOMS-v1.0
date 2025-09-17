import {
    ajaxWithSweetAlert,
    generateDataAttributes,
    modal,
    csrf_token,
} from "./helpers";
$(function () {
    const customclass = {
        icon: "text-sm",
        title: "text-lg",
        confirmButton: "bg-nav-normal hover:bg-nav-hovered",
        cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
    };

    function ajaxWithDataTablePen(table, url) {
        if ($.fn.DataTable.isDataTable(table)) {
            $(table).DataTable().destroy();
        }
        $(table).DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: url,
                type: "GET",
            },
            columnDefs: [
                {
                    targets: [5],
                    orderable: false,
                    searchable: false,
                },
            ],
            columns: [
                { data: "name" },
                { data: "email" },
                { data: "created_at" },
                { data: "user_type" },
                {
                    data: "status",
                    render: function (data) {
                        if (data === "pending") {
                            return `<span class="bg-red-200 text-red-600">Deactivated</span>`;
                        } else if (data === "accept") {
                            return `<span class="bg-green-200 text-green-600">Activated</span>`;
                        }
                    },
                },
                {
                    data: null,
                    render: function (data, type, row) {
                        // Use the helper function to generate data-* attributes
                        const viewdata = generateDataAttributes({
                            name: row.name,
                            email: row.email,
                            department: row.department,
                            mobilenum: row.num,
                        });
                        return `
                        <div class="flex flex-row gap-2">
                            <button class="view-details-account p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-sm" ${viewdata}>View</button>
                            <button class="activate-account p-2 bg-nav-normal hover:bg-nav-hovered text-white rounded-sm" data-id="${row.user_id}" data-name="${row.name}">Activate</button>
                            <button class="decline-account p-2 bg-red-600 hover:bg-red-700 text-white rounded-sm" data-id="${row.user_id}" data-name="${row.name}">Decline</button>
                        </div>`;
                    },
                },
            ],
        });
    }

    function ajaxWithDataTableAcpt(table, url, oic) {
        if ($.fn.DataTable.isDataTable(table)) {
            $(table).DataTable().destroy();
        }

        let defs, col;

        const oicfunc = (data) => {
            const status = data
                ? `<span class="bg-green-200 text-green-600 text-xs p-3 rounded-md">Active</span>`
                : `<span class="bg-gray-200 text-gray-600 text-xs p-3 rounded-md">Inactive</span>`;
            return `<div class="flex justify-center items-center">${status}</div>`;
        };

        if (oic) {
            defs = [
                {
                    targets: [3],
                    orderable: false,
                    searchable: false,
                },
            ];
            col = [
                { data: "name" },
                {
                    data: "oic_admin",
                    render: (data) => oicfunc(data),
                },
                {
                    data: "oic_gsuhead",
                    render: (data) => oicfunc(data),
                },
                {
                    data: null,
                    render: (data, type, row) => {
                        const viewdata = generateDataAttributes({
                            name: row.name,
                            email: row.email,
                            department: row.department,
                            mobilenum: row.num,
                        });
                        return `
                            <div class="flex flex-row gap-2 w-full">
                                <select id="oictype" class="w-40 text-sm">
                                    <option value="" Selected disabled >OIC Type</option>
                                    <option value="admin">Admin</option>
                                    <option value="gsu">GSU</option>
                                    <option value="both">Both</option>
                                </select>
                                <button id="enable" class="text-nowrap p-2 bg-green-600 hover:bg-green-700 text-white rounded-md" data-name="${row.lname}" data-id="${row.id}">Enable</button>
                                <button id="disable" class="text-nowrap p-2 bg-red-600 hover:bg-red-700 text-white rounded-md" data-name="${row.lname}" data-id="${row.id}">Disable</button>
                            </div>
                        `;
                    },
                },
            ];
        } else {
            defs = [
                {
                    targets: [5],
                    orderable: false,
                    searchable: false,
                },
            ];
            col = [
                { data: "name" },
                { data: "email" },
                { data: "created_at" },
                { data: "user_type" },
                {
                    data: "status",
                    render: (data) => {
                        if (data === "pending") {
                            return `<span class="bg-red-200 text-red-600">Deactivated</span>`;
                        } else if (data === "accept") {
                            return `<span class="bg-green-200 text-green-600">Activated</span>`;
                        }
                        return data;
                    },
                },
                {
                    data: null,
                    render: (data, type, row) => {
                        const viewdata = generateDataAttributes({
                            name: row.name,
                            email: row.email,
                            department: row.department,
                            mobilenum: row.num,
                        });
                        return `
                            <div class="flex flex-row gap-2">
                                <button class="view-details-account p-2 bg-blue-600 hover:bg-blue-700 text-white rounded-sm" ${viewdata}>View</button>
                                <button class="decactivate-account p-2 bg-red-600 hover:bg-red-700 text-white rounded-sm" data-id="${row.user_id}" data-name="${row.name}">Deactivate</button>
                            </div>
                        `;
                    },
                },
            ];
        }

        $(table).DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: url,
                type: "GET",
            },
            columnDefs: defs,
            columns: col,
        });
    }

    // Define an array of user types and their corresponding table IDs
    const userTypes = ["requester", "personnel", "staff"];
    const tableIdsPending = [
        "#requesterAccTblePen",
        "#personnelAccTblePen",
        "#staffAccTblePen",
    ];
    const tableIdsAccept = [
        "#requesterAccTbleAcpt",
        "#personnelAccTbleAcpt",
        "#staffAccTbleAcpt",
    ];
    const oic = $("#oic").val();
    // Loop through the userTypes and tableIds arrays
    userTypes.forEach((userType, index) => {
        ajaxWithDataTableAcpt(
            tableIdsAccept[index],
            `/fetch-data/${userType}/activeacc`,
            oic
        );
    });

    userTypes.forEach((userType, index) => {
        ajaxWithDataTablePen(
            tableIdsPending[index],
            `/fetch-data/${userType}/pendingacc`
        );
    });

    //OIC FUNCTION
    $("#staffAccTbleAcpt").on("click", "#enable", function () {
        const oicdata = $("#oictype").val();
        if (!oicdata) {
            Swal.fire({
                title: "Warning!",
                text: "Please Select OIC Type.",
                icon: "warning",
                customClass: {
                    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
                },
            });
            return;
        }
        const userId = $(this).data("id");
        const name = $(this).data("name");
        const formData = new FormData();
        formData.append("_token", csrf_token());
        formData.append("_method", "POST");
        formData.append("oicdata", oicdata);
        formData.append("userId", userId);
        ajaxWithSweetAlert(
            "Enable Office In Charge",
            `Are you sure you want to authorize this ${name}'s to act on your behalf with your name and signature?`,
            "Yes, Enable",
            "Successfully Enable!",
            formData,
            customclass,
            `/oic/update/enable`,
            "POST",
            "#staffAccTbleAcpt"
        );
    });
    $("#staffAccTbleAcpt").on("click", "#disable", function () {
        const oicdata = $("#oictype").val();
        if (!oicdata) {
            Swal.fire({
                title: "Warning!",
                text: "Please Select OIC Type.",
                icon: "warning",
                customClass: {
                    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
                },
            });
            return;
        }
        const userId = $(this).data("id");
        const name = $(this).data("name");
        const formData = new FormData();
        formData.append("_token", csrf_token());
        formData.append("_method", "POST");
        formData.append("oicdata", oicdata);
        formData.append("userId", userId);
        ajaxWithSweetAlert(
            "Disable Office In Charge",
            `Are you sure you want to disable ${name}'s authorization?`,
            "Yes, Disable",
            "Successfully Disable!",
            formData,
            customclass,
            `/oic/update/disable`,
            "POST",
            "#staffAccTbleAcpt"
        );
    });
    const available_tables =
        "#requesterAccTblePen, #personnelAccTblePen, #staffAccTblePen, #requesterAccTbleAcpt, #personnelAccTbleAcpt, #staffAccTbleAcpt";
    //Activate account button
    $("#requesterAccTblePen, #personnelAccTblePen, #staffAccTblePen").on(
        "click",
        ".activate-account",
        function (e) {
            e.preventDefault();
            var userId = $(this).data("id");
            var userName = $(this).data("name");
            const formData = new FormData();
            formData.append("_token", csrf_token());
            formData.append("_method", "POST");
            formData.append("status", "accept");

            ajaxWithSweetAlert(
                "Activate Account",
                `Are you sure you want to activate ${userName} account?`,
                "Yes, activate it",
                "Account activated!",
                formData,
                customclass,
                `/submit-data/${userId}`,
                "POST",
                available_tables
            );
        }
    );
    // Deactivate account button
    $("#requesterAccTbleAcpt, #personnelAccTbleAcpt, #staffAccTbleAcpt").on(
        "click",
        ".decactivate-account",
        function (e) {
            e.preventDefault();
            var userId = $(this).data("id");
            var userName = $(this).data("name");
            const formData = new FormData();
            formData.append("_token", csrf_token());
            formData.append("_method", "POST");
            formData.append("status", "pending");

            // View the content
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }

            ajaxWithSweetAlert(
                "Deactivate Account",
                `Are you sure you want to deactivate ${userName} account?`,
                "Yes, deactivate it",
                "Account deactivated",
                formData,
                customclass,
                `/submit-data/${userId}`,
                "POST",
                available_tables
            );
        }
    );
    // Declined account button
    $("#requesterAccTblePen, #personnelAccTblePen, #staffAccTblePen").on(
        "click",
        ".decline-account",
        function (e) {
            e.preventDefault();
            var userId = $(this).data("id");
            var userName = $(this).data("name");

            var route = window.LaravelData.routes.dataDelete
                .replace(":id", userId)
                .replace(":type", "users");

            let formData = {
                _token: window.LaravelData.csrfToken,
            };

            ajaxWithSweetAlert(
                "Decline Account",
                `Are you sure you want to decline ${userName} account?`,
                "Yes, decline it",
                "Account declined!",
                formData,
                customclass,
                route,
                "DELETE",
                available_tables
            );
        }
    );
    // View account details
    $(
        "#requesterAccTblePen, #personnelAccTblePen, #staffAccTblePen, #requesterAccTbleAcpt, #personnelAccTbleAcpt, #staffAccTbleAcpt"
    ).on("click", ".view-details-account", function (e) {
        e.preventDefault();
        var name = $(this).data("name");
        var email = $(this).data("email");
        var department = $(this).data("department");
        var mobilenum = $(this).data("mobilenum");
        $(".name").text(name);
        $(".email").text(email);
        $(".department").text(department);
        $(".mobilenum").text(mobilenum);
        modal("#accountdetailsModal", true);
    });
    $("#accountdetailsModalClose, #closeModal").on("click", function (e) {
        e.preventDefault();
        modal("#accountdetailsModal", false);
    });

    $("#add-newaccount-button").on("click", function () {
        modal("#add-newaccount-form-modal", true);
    });
    $("#close-newaccount-form").on("click", function () {
        modal("#add-newaccount-form-modal", false);
        $("input, select").val("");
    });

    $("#userForm").on("submit", function (e) {
        e.preventDefault(); // Prevent default form submission

        let formData = new FormData(this); // Create FormData object
        const fileInput = formData.get("e_signature");
        console.log(fileInput);

        if (fileInput) {
            let reader = new FileReader();

            reader.onload = function (e) {
                let img = new Image();
                img.src = e.target.result;

                img.onload = function () {
                    let canvas = document.createElement("canvas");
                    let ctx = canvas.getContext("2d");

                    canvas.width = img.width;
                    canvas.height = img.height;
                    ctx.drawImage(img, 0, 0);

                    let imageData = ctx.getImageData(
                        0,
                        0,
                        canvas.width,
                        canvas.height
                    );
                    let pixels = imageData.data;

                    let isTransparent = false;
                    for (let i = 3; i < pixels.length; i += 4) {
                        if (pixels[i] === 0) {
                            isTransparent = true;
                            break;
                        }
                    }

                    if (isTransparent) {
                        $.ajax({
                            url: "/create-user", // Replace with your actual route
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            beforeSend: function () {
                                Swal.fire({
                                    title: "Processing...",
                                    text: "Please wait while the request is being processed.",
                                    icon: "info",
                                    customClass: {
                                        icon: "text-sm",
                                        title: "text-lg",
                                        confirmButton:
                                            "bg-nav-normal hover:bg-nav-hovered",
                                        cancelButton:
                                            "bg-gray-200 hover:bg-gray-400 text-gray-800",
                                    },
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    showConfirmButton: false,
                                    willOpen: () => {
                                        Swal.showLoading();
                                    },
                                });
                            },
                            success: function (response) {
                                Swal.fire({
                                    title: "Success!",
                                    text: "User has been created successfully.",
                                    icon: "success",
                                    customClass: {
                                        confirmButton:
                                            "bg-green-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                }).then(() => {
                                    $("#userForm")[0].reset(); // Reset the form
                                });
                            },
                            error: function (xhr) {
                                if (xhr.status === 422) {
                                    // Laravel validation error
                                    let errors = xhr.responseJSON.errors;
                                    let errorMessages = "";
                                    $.each(errors, function (key, messages) {
                                        errorMessages += `<p><strong>${messages[0]}</strong></p>`;
                                        // Show image validation error separately with an alert
                                        if (key === "e_signature") {
                                            Swal.fire({
                                                title: "Image Error",
                                                text: messages[0],
                                                icon: "error",
                                            });
                                        }
                                    });
                                    // Show general validation errors
                                    Swal.fire({
                                        title: "Validation Errors",
                                        html: errorMessages,
                                        icon: "error",
                                    });
                                }
                            },
                        });
                    } else {
                        $("#result").text(
                            "The image does not contain transparency."
                        );
                    }
                };
            };

            // Read the file to trigger the `onload` event
            reader.readAsDataURL(fileInput);
        } else {
            $("#result").text("No file selected.");
        }

        return false;
    });
});
