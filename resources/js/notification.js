import { modal, csrf_token, redirecturl, clearneedtable } from "./helpers";

$(function () {
    redirecturl();
    // Fetch Notification
    function offseen(a, b, c, d, mat, per, docimg, signedtab) {
        if(signedtab){
            $(".redirect0tooltip").removeClass("hidden");
        }else{
            $(".redirect0tooltip").addClass("hidden");
        }

        if (a || b || c || d || mat || per || docimg) {
            if (a == 1) {
                $(".nof-servicereq").removeClass("hidden");
            }
            if (b == 1) {
                $(".nof-adminAs").removeClass("hidden");
            }
            if (c == 1) {
                $(".nof-personnelAs").removeClass("hidden");
            }
            if (d == 1) {
                $(".nof-account").removeClass("hidden");
            } //material accordron
            if (mat == 1) {
                $(".nof-materialsAccord").removeClass("hidden");
            } //personnel accordron
            if (per == 1) {
                $(".nof-personnelAccord").removeClass("hidden");
            } //documentation image accordron
            if (docimg == 1) {
                $(".nof-documentationAccord").removeClass("hidden");
            }
        } else {
            $(
                ".nof-servicereq, .nof-adminAs, .nof-personnelAs, .nof-account, .nof-materialsAccord, .nof-personnelAccord, .nof-documentationAccord"
            ).addClass("hidden");
        }
    }

    function fetchnotifdetails(userid, araid, praid, reqid) {
        $.ajax({
            url: "/notif/fetch/details",
            method: "GET",
            data: {
                userid: userid,
                araid: araid,
                praid: praid,
                reqid: reqid,
            },
            beforeSend: function () {
                Swal.fire({
                    title: "Fetching Data...",
                    text: "Please wait while fetching the data...",
                    icon: "info",
                    customClass: {
                        icon: "text-sm",
                        title: "text-lg",
                        confirmButton: "bg-nav-normal hover:bg-nav-hovered",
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
                populateModal(response[0]);
                modal("#notificationModal", true);
                Swal.close();
            },
            error: function (xhr) {
                console.log(xhr);
                swal.fire("Error", "Failed to fetch details.", "error");
            },
        });
    }

    function toggeleNeedandWithdraw(toggle) {
        if (toggle) {
            // need table appear
            $("#ipw-withdrawnmaterials-notif").addClass("hidden");
            $(".need-materials-pending").removeClass("hidden");
        } else {
            // withdraw table appear
            $(".need-materials-pending").addClass("hidden");
            $("#ipw-withdrawnmaterials-notif").removeClass("hidden");
        }
    }

    function fetchImages(pra_id) {
        $.ajax({
            url: `/images/${pra_id}`,
            type: "GET",
            beforeSend: function () {
                $("#imageGallery-before-notif").html(
                    `<div class="text-center w-full col-span-3">Loading images...</div>`
                );
                $("#imageGallery-after-notif").html(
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

                const isEditableBefore = $("#imageGallery-before-notif").hasClass(
                    "editable-before"
                );
                const isEditableAfter = $("#imageGallery-after-notif").hasClass(
                    "editable-after"
                );

                if (imagesBefore.length >= 4) {
                    $("#workphase option[value='before']").attr(
                        "disabled",
                        true
                    );
                }
                if (imagesAfter.length >= 4) {
                    $("#workphase option[value='after']").attr(
                        "disabled",
                        true
                    );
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

                $("#imageGallery-before-notif").html(galleryBeforeHtml);
                $("#imageGallery-after-notif").html(galleryAfterHtml);
                $("#workphase").val("");
            },
            error: function (xhr, status, error) {
                console.error("Error fetching images:", error);
                $("#imageGallery-before-notif, #imageGallery-after-notif").html(
                    `<div class="text-center w-full col-span-3">Failed to load images.</div>`
                );
            },
        });
    }

    function fetchneeds(ara_id, need_type, table) {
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

    function withdrawtable(table, pra_id) {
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
                    targets: [2],
                    orderable: false,
                    searchable: false,
                },
            ],
            columns: [
                { data: "material_name" },
                { data: "material_deducted_stocks" },
                { data: "material_deducted_unit" },
            ],
            destroy: true,
        });
    }

    function specificMarkRead(id, a, url) {
        $.ajax({
            url: `/notifications/${id}/read`,
            type: "POST",
            data: {
                _token: csrf_token(),
            },
            beforeSend: function () {
                Swal.fire({
                    title: "Redirecting...",
                    text: "Please wait while the redirecting.",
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
                if (a != "New Completed Work" || a != "New GSU Evaluated Request") {
                    localStorage.setItem("tabdata", a);
                }
                window.location.href = url;
            },
        });
    }

    const populateModal = (data) => {
        var row = {
            // Request Information
            control_num: data.control_num,
            requested_at: data.requeston,
            name: data.name,
            mobilenum: data.num,
            department: data.department,
            date_need: data.date_need,
            time_need: data.time_need,
            selected_services: data.selected_services,
            description: data.description,
            location: data.location,

            // Admin Assessment
            admindateassess: data.assignedon,
            personnelname: data.personnel_name,
            prioritylevel: data.priority_level,
            complexitylevel: data.work_complexity,
            adRemark: data.aremarks,

            // Personnel Assessment
            personneldateassess: data.assessment_date,
            startDate: data.start_date,
            endDate: data.end_date,
            perRemarks: data.premarks,

            // Additional fields you might need
            requester_signature: data.requester_signature,
            personnel_signature: data.personnel_signature,
            status: data.status,

            //User Details
            usercreated_at: data.usercreated_at,
            username: data.username,
            userdepartment: data.userdepartment,
            usermobilenum: data.usernum,
            useremail: data.useremail,
        };
        // console.table(row);
        $.each(row, function (key, value) {
            $(`.${key}`).text(value || "N/A");
        });
    };

    $(".notif-button").on("click", function (e) {
        e.preventDefault();
        var id = $(this).data("id");
        var userid = $(this).data("userid") || "N/A";
        var araid = $(this).data("araid") || "N/A";
        var praid = $(this).data("praid") || "N/A";
        var reqid = $(this).data("reqid") || "N/A";
        var title = $(this).data("title");
        $("#redirectbutton").attr("data-id", $(this).data("id"));
        $("#redirectbutton").attr("data-url", $(this).data("url"));
        $("#redirectbutton").attr("data-title", $(this).data("title"));
        if (
            userid === "N/A" &&
            araid === "N/A" &&
            praid === "N/A" &&
            reqid === "N/A"
        ) {
            swal.fire({
                title: "Warning!",
                text: "No IDs found.",
                icon: "warning",
                confirmButtonText: "Okay",
                customClass: {
                    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
                },
            });

            return;
        }
        $('.adminoicbtn').addClass('hidden');
        offseen(0, 0, 0, 0, 0, 0, 0, false);
        fetchnotifdetails(userid, araid, praid, reqid);
        switch (title) {
            case "New Assigned Work":
            case "New GSU Evaluated Request":
                offseen(1, 1, 0, 0, 0, 0, 0, false);
                break;
            case "New Completed Work": //def
                toggeleNeedandWithdraw(false);
                withdrawtable("#ipw-withdrawnmaterials-notif", praid);
                fetchImages(praid);
                offseen(1, 1, 1, 0, 1, 0, 1, true);
                break;
            case "Disapproved Request": //def
                offseen(1, 1, 0, 0, 0, 0, 0, false);
                break;
            case "Cancelled Service Request":
                offseen(1, 0, 0, 0, 0, 0, 0, false);
                break;
            case "New Service Request": //def
                $('.adminoicbtn').removeClass('hidden');
                offseen(1, 0, 0, 0, 0, 0, 0, false);
                break;
            case "New Requester Account":
            case "New Staff Account":
            case "New Personnel Account":
                offseen(0, 0, 0, 1, 0, 0, 0, false);
                break;
            case "New Pending Work":
                toggeleNeedandWithdraw(true);
                fetchneeds(praid, "materials", "#neeedmaterials-notif");
                fetchneeds(
                    praid,
                    "skilledpersonnels",
                    "#neeedskilledpersonnel-notif"
                );
                offseen(1, 1, 1, 0, 1, 1, 0, false);
                break;
            case "New In Progress Work":
                offseen(1, 1, 1, 0, 0, 0, 0, false);
                break;
            case "New Closed Work":
            case "New Major/Repair Work":
                offseen(1, 1, 1, 0, 0, 0, 0, true);
                break;
            default:
                offseen(0, 0, 0, 0, 0, 0, 0, false);
                swal.fire({
                    title: "Error!",
                    text: "Invalid notification!",
                    icon: "error",
                    confirmButtonText: "Okay",
                });
                break;
        }
    });

    $("#close-notif-modal").on("click", function (e) {
        e.preventDefault();
        var id = $(this).data("id");
        modal("#notificationModal", false);
    });
    $("#redirectbutton").on("click", function (e) {
        e.preventDefault();
        const a = $(this).data("title");
        const id = $(this).data("id");
        const url = $(this).data("url");
        specificMarkRead(id, a, url);
    });
    $("#redirect0button").on("click", function (e) {
        e.preventDefault();
        const url = $(this).data("url");
        localStorage.setItem("tabdata", 'Sign Tab');
        window.location.href = url;
    });
});
