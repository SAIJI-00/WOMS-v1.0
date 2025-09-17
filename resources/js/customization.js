import {
    ajaxWithSweetAlert,
    ajaxWithDataTable,
    generateDataAttributes,
    csrf_token,
    modal,
    _ajax,
} from "./helpers";
const customclass = {
    icon: "text-sm",
    title: "text-lg",
    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
    cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
};
$(document).ready(function () {
    $("#category-select").change(function () {
        var selectedCategory = $(this).val();

        if (selectedCategory) {
            $.ajax({
                url: "/fetch-remarks", // The route to fetch remarks based on category
                type: "GET",
                data: { category: selectedCategory },
                success: function (response) {
                    $("#remarks-container").html(response.remarks);
                },
                error: function () {
                    $("#remarks-container").html(
                        '<p class="text-red-500">Error fetching remarks.</p>'
                    );
                },
            });
        }
    });
});

function closeclearcustomization() {
    modal(
        "#customized-request-form-modal, #customized-remark-modal, #add-service-form-modal",
        false
    );
    $("#edit-custom-form").removeClass("hidden");
    $(".add-custom, .add-service-form").addClass("hidden");
    $("textarea, select, input[name='service_name'], #service_id").val("");
}
$(function () {
    $(
        "#close-customized-request-form, #close-customized-remark, #close-service-form"
    ).on("click", function () {
        closeclearcustomization();
    });

    const columndefs = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn = [
        { data: "service_name" },
        { data: "service_description" },
        { data: "created_at", className: "text-nowrap" },
        {
            data: null,
            render: function (row) {
                const editdata = generateDataAttributes({
                    service_name: row.service_name,
                    service_description: row.service_description,
                });
                return `
                <div class="flex flex-row gap-2">
                    <button class="edit-service bg-orange-500 text-white p-2 rounded-md" data-id="${row.id}" ${editdata} title="edit service">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                          <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                        </svg>
                    </button>
                    <button class="remove-service bg-red-600 text-white p-2 rounded-md" data-id="${row.id}" data-name="${row.service_name}" title="delete service">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                `;
            },
        },
    ];
    const customclass = {
        icon: "text-sm",
        title: "text-lg",
        confirmButton: "bg-nav-normal hover:bg-nav-hovered",
        cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
    };

    ajaxWithDataTable(
        "#serviceTable",
        "/service/data",
        columndefs,
        tablecolumn
    );

    $("#add-addservice-button").on("click", function () {
        $(".label-service").text("Add Service");
        modal("#add-service-form-modal", true);
        // $("#edit-custom-form").addClass("hidden");
        $(".add-service-form").removeClass("hidden");
    });

    $("#serviceTable").on("click", ".edit-service", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("service_name");
        const description = $(this).data("service_description");
        $("#service_id").val(id);
        $("#service_name").val(name);
        $("#service_description").val(description);
        $(".label-service").text("Edit Service");
        modal("#add-service-form-modal", true);
        // $("#edit-custom-form").addClass("hidden");
        $(".add-service-form").removeClass("hidden");
        // ajaxWithSweetAlert(
        //     "Edit Service",
        //     "Update service details",
        //     "Update",
        //     "Service Updated!",
        //     formData,
        //     customclass,
        //     `/edit/${id}/services`,
        //     "PUT"
        // );
    });

    $("#add-service-form").on("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(this);
        if ($("#service_id").val() === "") {
            Swal.fire({
                title: "Add Service?",
                text: "Are you sure to add this service?",
                icon: "warning",
                showCancelButton: true,
                customClass: customclass,
                confirmButtonText: "Yes, Add it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    _ajax(
                        "/custom/addservice",
                        formData,
                        customclass,
                        function (response) {
                            console.log("Success! Data received:", response);
                            closeclearcustomization();
                        },
                        function (xhr, status, error) {
                            if (xhr.status === 422) {
                                const errors = JSON.parse(
                                    xhr.responseText
                                ).errors;
                                let errorMessage = "Validation Error:\n";
                                for (const key in errors) {
                                    errorMessage += `${errors[key].join(
                                        "\n"
                                    )}\n`;
                                }
                                Swal.fire({
                                    title: "Validation Error",
                                    text: errorMessage,
                                    icon: "error",
                                    showCloseButton: true,
                                    customClass: {
                                        confirmButton:
                                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                });
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: "An unexpected error occurred.",
                                    icon: "error",
                                    showCloseButton: true,
                                    customClass: {
                                        confirmButton:
                                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                });
                            }
                            console.error("Error details:", error);
                        },
                        "#serviceTable"
                    );
                }
            });
        } else {
            Swal.fire({
                title: "Update Service?",
                text: "Are you sure to update this service?",
                icon: "warning",
                showCancelButton: true,
                customClass: customclass,
                confirmButtonText: "Yes, Update it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    _ajax(
                        "/custom/updateservice",
                        formData,
                        customclass,
                        function (response) {
                            console.log("Success! Data received:", response);
                            closeclearcustomization();
                        },
                        function (xhr, status, error) {
                            if (xhr.status === 422) {
                                const errors = JSON.parse(
                                    xhr.responseText
                                ).errors;
                                let errorMessage = "Validation Error:\n";
                                for (const key in errors) {
                                    errorMessage += `${errors[key].join(
                                        "\n"
                                    )}\n`;
                                }
                                Swal.fire({
                                    title: "Validation Error",
                                    text: errorMessage,
                                    icon: "error",
                                    showCloseButton: true,
                                    customClass: {
                                        confirmButton:
                                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                });
                            } else {
                                Swal.fire({
                                    title: "Error",
                                    text: "An unexpected error occurred.",
                                    icon: "error",
                                    showCloseButton: true,
                                    customClass: {
                                        confirmButton:
                                            "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                    },
                                });
                            }
                            console.error("Error details:", error);
                        },
                        "#serviceTable"
                    );
                }
            });
        }
    });

    $("#serviceTable").on("click", ".remove-service", function (e) {
        e.preventDefault();
        const id = $(this).data("id");
        const name = $(this).data("name");
        let formData = {
            _token: csrf_token(),
        };
        ajaxWithSweetAlert(
            "Remove Service",
            `Are you sure you want to remove ${name}?`,
            "Yes, remove it",
            "Account Removed!",
            formData,
            customclass,
            `/delete/${id}/services`,
            "DELETE"
        );
    });

    const customcolumndefs = [
        {
            targets: [2],
            orderable: false,
            searchable: false,
        },
    ];
    const customtablecolumn = [
        { data: "created_at" },
        { data: "content" },
        {
            data: null,
            render: function (row) {
                return `
                <div class="flex flex-row gap-2">
                    <button class="edit-custom bg-orange-500 text-white p-2 rounded-md" data-id="${row.id}" data-content="${row.content}" title="edit custom">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                          <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                        </svg>
                    </button>
                    <button class="remove-custom bg-red-600 text-white p-2 rounded-md" data-id="${row.id}" title="delete custom">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
                `;
            },
        },
    ];
    const customizetables = [
        {
            selector: "#customizationtable-description",
            url: "/customization/data/description",
        },
        {
            selector: "#customizationtable-location",
            url: "/customization/data/location",
        },
        {
            selector: "#customizationtable-approved",
            url: "/customization/data/approvedR",
        },
        {
            selector: "#customizationtable-disapproved",
            url: "/customization/data/disapprovedR",
        },
        {
            selector: "#customizationtable-ipw",
            url: "/customization/data/inprogressR",
        },
        {
            selector: "#customizationtable-clw",
            url: "/customization/data/completedworkR",
        },
        {
            selector: "#customizationtable-pw",
            url: "/customization/data/pendingworkR",
        },
        {
            selector: "#customizationtable-cw",
            url: "/customization/data/closedworkR",
        },
        {
            selector: "#customizationtable-mw",
            url: "/customization/data/majorworkR",
        },
    ];

    customizetables.forEach((tableConfig) => {
        // Initialize DataTable
        ajaxWithDataTable(
            tableConfig.selector,
            tableConfig.url,
            customcolumndefs,
            customtablecolumn
        );

        // Bind shown.bs.tab event for column adjustment
        const tableSelector = tableConfig.selector;
        $(tableSelector)
            .closest(".tab-pane")
            .on("shown.bs.tab", function () {
                $(tableSelector).DataTable().columns.adjust();
            });
    });

    $(document).on("click", ".remove-custom", function () {
        const button = $(this); // The clicked button
        const id = button.data("id"); // Get the ID from the data attribute

        // Find the closest table and get its ID
        const table = button.closest("table");
        const tableId = table.attr("id");
        const dataTable = $(`#${tableId}`).DataTable(); // Initialize the DataTable instance

        // Show confirmation dialog
        Swal.fire({
            title: "Are you sure?",
            text: "This action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, remove it!",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton:
                    "bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded ml-2",
            },
            buttonsStyling: false,
        }).then((result) => {
            if (result.isConfirmed) {
                // AJAX request to delete the entry
                $.ajax({
                    url: `/delete/${id}/customization`, // Replace with your backend delete URL
                    method: "DELETE",
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while we process your request.",
                            icon: "info",
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            didOpen: () => {
                                Swal.showLoading(); // Show loading animation
                            },
                        });
                    },
                    success: function (response) {
                        if (response.success) {
                            // Remove the row from the DataTable
                            const row = button.closest("tr");
                            dataTable.row(row).remove().draw();

                            // Show success message
                            Swal.fire({
                                title: "Deleted!",
                                text: "The item has been removed successfully.",
                                icon: "success",
                                customClass: {
                                    confirmButton:
                                        "bg-green-600 text-white font-medium py-2 px-4 rounded",
                                },
                            });
                        } else {
                            // Show error message
                            Swal.fire({
                                title: "Error!",
                                text:
                                    response.message ||
                                    "Failed to remove the item. Please try again.",
                                icon: "error",
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error removing item:", error);

                        // Show error message
                        Swal.fire({
                            title: "Error!",
                            text: "An error occurred. Please try again later.",
                            icon: "error",
                        });
                    },
                });
            }
        });
    });

    $(document).on("click", ".edit-custom", function () {
        const button = $(this); // The clicked button
        const id = button.data("id");
        const current_remarks = button.data("content"); // Get the ID from the data attribute
        $("#custom_id").val(id);
        $("#remarks").val(current_remarks);

        // Find the closest table and store its ID
        const table = button.closest("table");
        const tableId = table.attr("id");
        button.data("tableId", tableId); // Store the table ID for later use

        modal("#customized-request-form-modal, #customized-remark-modal", true);
    });

    $("#edit-custom-form").on("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        // Get the table ID dynamically from the stored button data
        const tableId = $(".edit-custom").data("tableId");
        const dataTable = $(`#${tableId}`).DataTable(); // Initialize the DataTable instance

        Swal.fire({
            title: "Update this row",
            text: "Are you sure to update this customization?",
            icon: "warning",
            showCancelButton: true,
            customClass: customclass,
            confirmButtonText: "Yes, Update it!",
        }).then((result) => {
            if (result.isConfirmed) {
                _ajax(
                    "/custom/update",
                    formData,
                    customclass,
                    function (response) {
                        console.log("Success! Data received:", response);

                        // Reload the dynamically determined DataTable
                        dataTable.ajax.reload(null, false); // Reload without resetting pagination
                        closeclearcustomization();
                    },
                    function (xhr, status, error) {
                        if (xhr.status === 422) {
                            const errors = JSON.parse(xhr.responseText).errors;
                            let errorMessage = "Validation Error:\n";
                            for (const key in errors) {
                                errorMessage += `${errors[key].join("\n")}\n`;
                            }
                            Swal.fire({
                                title: "Validation Error",
                                text: errorMessage,
                                icon: "error",
                                showCloseButton: true,
                                customClass: {
                                    confirmButton:
                                        "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                },
                            });
                        } else {
                            Swal.fire({
                                title: "Error",
                                text: "An unexpected error occurred.",
                                icon: "error",
                                showCloseButton: true,
                                customClass: {
                                    confirmButton:
                                        "bg-red-600 text-white font-medium py-2 px-4 rounded",
                                },
                            });
                        }
                        console.error("Error details:", error);
                    },
                    `#${tableId}` // Dynamically pass the table ID to the _ajax function
                );
            }
        });
    });

    $("#add-custom-button").on("click", function () {
        modal("#customized-request-form-modal, #customized-remark-modal", true);
        $("#edit-custom-form").addClass("hidden");
        $(".add-custom").removeClass("hidden");
    });

    $("#add-custom-form").on("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        let isValid = true; // Flag to track validation status
        let errorMessage = ""; // Message to display if validation fails

        const categoryValue = $("#type-select").val();
        if (!categoryValue) {
            isValid = false;
            errorMessage = "Please select a category.";
        }
        // Iterate through form data for validation
        for (const [key, value] of formData.entries()) {
            console.log(`${key}: ${value}`);

            if (key === "content" && (!value || value.trim() === "")) {
                isValid = false;
                errorMessage = "Please provide content in the remarks.";
                break;
            }

            if (key === "content" && value.length > 115) {
                isValid = false;
                errorMessage = "Remarks must not exceed 115 characters.";
                break;
            }
        }

        if (!isValid) {
            // Show validation error using Swal.fire
            Swal.fire({
                icon: "error",
                title: "Validation Error",
                text: errorMessage,
                confirmButtonColor: "#3A8B6A", // Custom color
            });
            return;
        }
        let table;
        switch (categoryValue) {
            case "location":
                table = "#customizationtable-location";
                break;
            case "description":
                table = "#customizationtable-description";
                break;
            case "approvedR":
                table = "#customizationtable-approved";
                break;
            case "disapprovedR":
                table = "#customizationtable-disapproved";
                break;
            case "inprogressR":
                table = "#customizationtable-ipw";
                break;
            case "completedworkR":
                table = "#customizationtable-clw";
                break;
            case "pendingworkR":
                table = "#customizationtable-pw";
                break;
            case "closedworkR":
                table = "#customizationtable-cw";
                break;
            case "majorworkR":
                table = "#customizationtable-mw";
                break;
            default:
                alert("inavlid");
                break;
        }
        _ajax(
            "/customization/create",
            formData,
            customclass,
            function (response) {
                console.log("Success! Data received:", response);
                closeclearcustomization();
            },
            function (xhr, status, error) {
                console.error("Error details:", error);
                $("#errorLog").text(xhr.responseText); // Log the error
            },
            table
        );
    });
});
