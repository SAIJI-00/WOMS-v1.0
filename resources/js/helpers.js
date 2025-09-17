export function ajaxWithSweetAlert(
    _1title,
    _1text,
    _1cBTNtxt,
    _2title,
    formData,
    customclass,
    route,
    type,
    table
) {
    Swal.fire({
        title: _1title,
        text: _1text,
        icon: "warning",
        customClass: customclass,
        showCancelButton: true,
        confirmButtonText: _1cBTNtxt,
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
                    Swal.showLoading(); // Display the loader
                },
            });

            $.ajax({
                url: route,
                type: type,
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            toast: true,
                            position: "top-end",
                            icon: "success",
                            title: _2title,
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                            customClass: {
                                title: "text-sm",
                            },
                        });
                        $(table).DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "Something went wrong.",
                            icon: "error",
                            customClass: {
                                confirmButton: "bg-nav-normal hover:bg-nav-hovered",
                            },
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.close(); // Close the loader
                    console.error(xhr.responseText);
                    Swal.fire({
                        title: "Error",
                        text: "Failed to process the request.",
                        icon: "error",
                        customClass: {
                            confirmButton: "bg-nav-normal hover:bg-nav-hovered",
                        },
                    });
                },
            });
        }
    });
}

export function _ajax(
    url,
    formData,
    customClass = "",
    onSuccess = null,
    onError = null,
    table,
    type = "POST"
) {
    $.ajax({
        url: url, // Replace with your endpoint
        type: type,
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

export function ajaxWithDataTable(table, url, columndefs, tablecolumn) {
    if ($.fn.DataTable.isDataTable(table)) {
        $(table).DataTable().destroy();
    }
    $(table)
        .DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: url,
                type: "GET",
            },
            columnDefs: columndefs,
            columns: tablecolumn,
            dom: "Blfrtip",
            buttons: [
                {
                    extend: "print",
                    title: "Custom Print Title",
                    className:
                        "px-4 py-2 hover:bg-nav-hovered bg-nav-normal rounded-md text-white uppercase",
                    messageTop:
                        "This is a custom message for the printed document.",
                    customize: function (win) {
                        if (win.document.body) {
                            $(win.document.body)
                                .css("font-size", "10pt")
                                .prepend(
                                    '<p style="text-align:center; font-weight:bold;">Custom Header for Print</p>'
                                );
                        }
                    },
                },
                {
                    extend: "excelHtml5",
                    title: "Custom Excel Title",
                    className:
                        "px-4 py-2 hover:bg-nav-hovered bg-nav-normal rounded-md text-white uppercase",
                    customize: function (xlsx) {
                        if (
                            xlsx &&
                            xlsx.xl &&
                            xlsx.xl.worksheets["sheet1.xml"]
                        ) {
                            var sheet = xlsx.xl.worksheets["sheet1.xml"];
                            $('row c[r^="A"]', sheet).attr("s", "2");
                        }
                    },
                },
                {
                    extend: "pdfHtml5",
                    title: "Custom PDF Title",
                    className:
                        "px-4 py-2 hover:bg-nav-hovered bg-nav-normal rounded-md text-white uppercase",
                    messageTop:
                        "This is a custom message for the PDF document.",
                    customize: function (doc) {
                        if (doc && doc.styles) {
                            doc.styles.title = {
                                color: "red",
                                fontSize: "20",
                                alignment: "center",
                            };
                        }
                        if (doc && doc.content) {
                            doc.content.splice(0, 0, {
                                text: "Custom PDF Header",
                                style: "header",
                            });
                        }
                    },
                },
                {
                    text: `
                    <div class="flex flex-row gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        Refresh Table
                    </div>
                    `,
                    className:
                        "px-4 py-2 ml-2 hover:bg-gray-400 bg-gray-300 rounded-md text-gray-800 h-full",
                    action: function (e, dt, node, config) {
                        dt.ajax.reload();
                    },
                },
            ],
            lengthMenu: [10, 25, 50, 100],
            pageLength: 10,
            destroy: true,
        })
        .columns.adjust()
        .responsive.recalc();
}

export function generateDataAttributes(data) {
    return Object.entries(data)
        .map(([key, value]) => `data-${key}="${value}"`)
        .join(" ");
}

export function modal(modal, action) {
    if (action) {
        $(modal).removeClass("hidden");
        $("body").addClass("overflow-hidden");
    } else {
        $(modal).addClass("hidden");
        $("body").removeClass("overflow-hidden");
    }
}

export function csrf_token() {
    return $('meta[name="csrf-token"]').attr("content");
}

export function validationAlert(title, text) {
    Swal.fire({
        title: `Field ${title} is Empty`,
        text: `Please fill or select the field ${text}`,
        icon: "warning",
        showCloseButton: true,
        customClass: {
            confirmButton:
                "bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded",
        },
    });
    return;
}

export function parseDate(dateString) {
    var months = {
        Jan: 0,
        Feb: 1,
        Mar: 2,
        Apr: 3,
        May: 4,
        Jun: 5,
        Jul: 6,
        Aug: 7,
        Sep: 8,
        Oct: 9,
        Nov: 10,
        Dec: 11,
    };
    var parts = dateString.split(" ");
    var month = months[parts[0]];
    var day = parseInt(parts[1]);
    var year = parseInt(parts[2]);

    // Create a Date object
    var date = new Date(year, month, day);

    // Add one day
    date.setDate(date.getDate() + 1);

    // Format as "YYYY-MM-DD"
    return date.toISOString().split("T")[0];
}

export function withdrawtable(table, pra_id) {
    if ($.fn.DataTable.isDataTable(table)) {
        $(table).DataTable().destroy();
    }
    $(table).DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/materials/withdrawn/data",
            type: "GET",
            data: {
                pra_id: pra_id,
            },
        },
        columnDefs: [
            {
                targets: [3],
                orderable: false,
                searchable: false,
            },
        ],
        columns: [
            { data: "material_name" },
            { data: "material_deducted_stocks" },
            { data: "material_deducted_unit" },
            {
                data: null,
                render: function (row) {
                    return `<button class="delete-withdraw" type="button" data-id="${row.id}" data-material-id="${row.material_id}">Delete</button>`;
                },
            },
        ],
        destroy: true,
    });
}

export function fetchImages(pra_id) {
    $.ajax({
        url: `/images/${pra_id}`,
        type: "GET",
        beforeSend: function () {
            $("#imageGallery-before").html(
                `<div class="text-center w-full col-span-3">Loading images...</div>`
            );
            $("#imageGallery-after").html(
                `<div class="text-center w-full col-span-3">Loading images...</div>`
            );
            Swal.fire({
                title: "Image Processing...",
                text: "Please wait while the images are being processed.",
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
            const imagesBefore = response.images_before;
            const imagesAfter = response.images_after;

            let galleryBeforeHtml = "";
            let galleryAfterHtml = "";

            const isEditableBefore = $("#imageGallery-before").hasClass(
                "editable-before"
            );
            const isEditableAfter = $("#imageGallery-after").hasClass(
                "editable-after"
            );

            if (imagesBefore.length >= 4) {
                $("#workphase option[value='before']").attr("disabled", true);
            }
            if (imagesAfter.length >= 4) {
                $("#workphase option[value='after']").attr("disabled", true);
            }

            // Handle "before" images
            if (Array.isArray(imagesBefore) && imagesBefore.length > 0) {
                imagesBefore.forEach((image) => {
                    galleryBeforeHtml += `
                        <div class="p-2 relative group">
                            <img src="${
                                image.image_path
                            }" alt="Before Image" class="w-full h-auto rounded-md shadow-md">
                            ${
                                isEditableBefore
                                    ? `
                            <button type="button" class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity delete-image" data-id="${image.id}">
                                Delete
                            </button>`
                                    : ""
                            }
                        </div>
                    `;
                });
            } else {
                galleryBeforeHtml = `<div class="text-center w-full col-span-3">No before images found.</div>`;
            }

            // Handle "after" images
            if (Array.isArray(imagesAfter) && imagesAfter.length > 0) {
                imagesAfter.forEach((image) => {
                    galleryAfterHtml += `
                        <div class="p-2 relative group">
                            <img src="${
                                image.image_path
                            }" alt="After Image" class="w-full h-auto rounded-md shadow-md">
                            ${
                                isEditableAfter
                                    ? `
                            <button type="button" class="absolute top-2 right-2 bg-red-600 text-white px-2 py-1 rounded-md opacity-0 group-hover:opacity-100 transition-opacity delete-image" data-id="${image.id}">
                                Delete
                            </button>`
                                    : ""
                            }
                        </div>
                    `;
                });
            } else {
                galleryAfterHtml = `<div class="text-center w-full col-span-3">No after images found.</div>`;
            }

            $("#imageGallery-before").html(galleryBeforeHtml);
            $("#imageGallery-after").html(galleryAfterHtml);
            $("#workphase").val("");
        },
        error: function (xhr, status, error) {
            console.error("Error fetching images:", error);
            $("#imageGallery-before, #imageGallery-after").html(
                `<div class="text-center w-full col-span-3">Failed to load images.</div>`
            );
        },
    });
}

export function clearneedtable(table) {
    $(table).empty();
    $(table).append(
        `<tr><td colspan="4" class="text-center"><span class="w-full">Fetching data...</span></td></tr>`
    );
}

export function fetchneeds(ara_id, need_type, table) {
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
        url: "/pendingneeds/data", // The correct URL for the route
        type: "GET",
        data: {
            ara_id: ara_id,
            need_type: need_type, // Passing ara_id in the data object
        },
        beforeSend: function () {
            clearneedtable(table);
        },
        success: function (response) {
            var tableBody = $(table);
            tableBody.empty(); // Clear the existing table rows

            if (response.length === 0) {
                tableBody.append(
                    '<tr><td colspan="4" class="text-center"><span class="w-full">No data existing</span></td></tr>'
                );
            } else {
                // If data exists, append the rows
                response.forEach(function (item) {
                    if (
                        table === "#neeedmaterials" ||
                        table === "#neeedskilledpersonnel"
                    ) {
                        var row = `
                        <tr>
                            <td>${item.description}</td>
                            <td>${item.quantity}</td>
                            <td>${item.unit}</td>
                            <td>
                                <button type="button" class="delete-btn" data-id="${item.id}">Delete</button>
                            </td>
                        </tr>
                    `;
                    } else {
                        var row = `
                        <tr>
                            <td>${item.description}</td>
                            <td>${item.quantity}</td>
                            <td>${item.unit}</td>
                        </tr>
                    `;
                    }

                    tableBody.append(row); // Append the new row to the table body
                });
            }
            Swal.close();
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText); // Handle errors if any
        },
    });
}

export function fetchsignaturebyid(personnel_id, requester_id) {
    $.ajax({
        url: `signature/${personnel_id}/${requester_id}`, // The correct URL for the route
        type: "GET",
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
            if (response.success) {
                // Check if admin_signature has at least one entry
                if (response.admin_signature.length > 0) {
                    $("#index1").val(response.admin_signature[0].e_signature);
                }
                if (response.gsu_signature.length > 0) {
                    $("#index2").val(response.gsu_signature[0].e_signature);
                }
                if (response.personnel_signature.length > 0) {
                    $("#index3").val(
                        response.personnel_signature[0].e_signature
                    );
                }
                if (response.requester_signature.length > 0) {
                    $("#index4").val(
                        response.requester_signature[0].e_signature
                    );
                }
            } else {
                console.log("Error: Unexpected response format");
            }
        },
        error: function (xhr, status, error) {
            console.log(xhr.responseText); // Handle errors if any
        },
    });
}

export function redirecturl() {
    let selectedRequester = localStorage.getItem("tabdata"); // Retrieve stored value
    console.log(selectedRequester);
    if (selectedRequester) {
        let tabId;

        switch (selectedRequester) {
            //defualt Requester account, Assigned Request, Disapproved Request, and Service Request
            case "New Staff Account":
                tabId = "#segment-item-2";
                break;
            case "New Personnel Account":
                tabId = "#segment-item-3";
                break;
            case "Sign Tab":
            case "New In Progress Work":
                tabId = "#segment-item-2";
                break;
            case "New Pending Work":
                tabId = "#segment-item-3";
                break;
            case "New Closed Work":
                tabId = "#segment-item-4";
                break;
            case "New Major/Repair Work":
                tabId = "#segment-item-5";
                break;
            case "Cancelled Service Request":
                tabId = "#segment-item-6";
                break;
            // default:
            //     Swal.fire({
            //         title: "Error!",
            //         text: "Invalid notification!",
            //         icon: "error",
            //         confirmButtonText: "Okay",
            //         customClass: {
            //             confirmButton: "bg-nav-normal hover:bg-nav-hovered",
            //         }
            //     });
            //     break;
        }

        // Trigger tab selection
        $(tabId).trigger("click");

        // Remove stored value to avoid persistent selection
        localStorage.removeItem("tabdata");
    }
}

export function cancellationfunc(id, table, controlnum) {
    Swal.fire({
        title: "Are you sure?",
        text: `To cancel this service request with Control Number: ${controlnum}!`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, cancel it!",
        cancelButtonText: "No, keep it",
        customClass: {
            confirmButton: "bg-nav-normal hover:bg-nav-hovered",
            cancelButton: "bg-gray-400 hover:bg-gray-500",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            // Ajax
            $.ajax({
                url: `/delete/${id}/cancelation`,
                type: "DELETE",
                data: {
                    _token: csrf_token(),
                },
                beforeSend: function () {
                    Swal.fire({
                        title: "Processing...",
                        text: "Please wait while the cancellation is processing.",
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
                    if (response.success) {
                        Swal.fire({
                            title: "Cancelled!",
                            text: "Your request has been cancelled.",
                            icon: "success",
                            showCloseButton: true,
                        });
                        // Reload the DataTable or perform any other action
                        $(table).DataTable().ajax.reload();
                    } else {
                        Swal.fire({
                            title: "Error",
                            text: "Something went wrong.",
                            icon: "error",
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                    Swal.fire({
                        title: "Error",
                        text: "Failed to process the request.",
                        icon: "error",
                    });
                },
            });
        }
    });
}
