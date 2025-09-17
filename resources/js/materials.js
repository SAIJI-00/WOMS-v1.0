import {
    ajaxWithDataTable,
    generateDataAttributes,
    csrf_token,
    validationAlert,
    modal,
} from "./helpers";

const columndefs = [
    {
        targets: [4],
        orderable: false,
        searchable: false,
    },
];

const tablecolumn = [
    { data: "material_name" },
    {
        data: "material_stocks",
        render: function (data, type, row) {
            let bgColor = "";
            if (data == 0) {
                bgColor = "bg-red-800 text-white";
            } else if (data <= 5) {
                bgColor = "bg-red-600 text-white";
            } else if (data <= 10) {
                bgColor = "bg-red-400";
            }

            return `<span class="px-3 py-1 rounded ${bgColor}">${data}</span>`;
        },
    },
    { data: "material_unit" },
    { data: "created_at" },
    {
        data: null,
        render: function (data, type, row) {
            const viewdata = generateDataAttributes({
                material_id: row.id,
                material_name: row.material_name,
                material_stocks: row.material_stocks,
                material_unit: row.material_unit,
                created_at: row.created_at,
            });
            return `
                <button class="bg-blue-600 hover:bg-blue-700 rounded-md p-2 text-white add-stock" data-id="${row.id}">Add</button>
                <button class="bg-orange-500 hover:bg-orange-600 rounded-md p-2 text-white edit-material" ${viewdata}>Edit</button>
                <button class="bg-red-600 hover:bg-red-700 rounded-md p-2 text-white delete-material" ${viewdata}>Delete</button>
            `;
        },
    },
];
const columndefspersonnel = [
    {
        orderable: false,
        searchable: false,
    },
];

const tablecolumnpersonnel = [
    { data: "material_name" },
    { data: "material_stocks" },
    { data: "material_unit" },
    { data: "created_at" },
];
const customclass = {
    icon: "text-sm",
    title: "text-lg",
    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
    cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
};

const withdraw_coldefs = [
    {
        orderable: false,
        searchable: false,
    },
];
const withdraw_column = [
    { data: "personnel_name" },
    { data: "material_name" },
    { data: "stocks_deducted" },
    { data: "material_unit" },
    { data: "withdraw_at" },
];
$(function () {
    ajaxWithDataTable(
        "#availableMaterialTable",
        "/materials/data",
        columndefs,
        tablecolumn
    );
    ajaxWithDataTable(
        "#WithdrawnMaterialsTable",
        "/materials/withdrawn/table",
        withdraw_coldefs,
        withdraw_column
    );

    ajaxWithDataTable(
        "#availableMaterialTable-personnel",
        "/materials/data",
        columndefspersonnel,
        tablecolumnpersonnel
    );
    $("#materialmodaltrigger").on("click", function () {
        $("#modal-title").text("Add New Material");
        modal("#add-material-modal", true);
        $("#material-edit-modalForm").addClass("hidden");
        $("#material-modalForm").removeClass("hidden");
    });

    $("#close-material-modal").on("click", function () {
        $("#material-modal").addClass("hidden");
    });

    $("#material-modalForm").on("submit", function (e) {
        e.preventDefault();
        const materialName = $("#material-modalForm #material_name").val();
        const materialStocks = $("#material-modalForm #material_stocks").val();
        const materialUnit = $("#material-modalForm #material_unit").val();

        if (!materialName) {
            validationAlert("Material Name", "material name");
            return;
        }

        if (!materialStocks) {
            validationAlert("Stocks", "stocks");
            return;
        }

        if (!materialUnit) {
            validationAlert("Unit", "unit");
            return;
        }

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
            url: "/materials/create",
            type: "POST",
            data: {
                _token: csrf_token(),
                material_name: materialName,
                material_stocks: materialStocks,
                material_unit: materialUnit,
            },
            success: function (response) {
                Swal.close();
                if (response.success) {
                    $("#availableMaterialTable").DataTable().ajax.reload();
                    modal("#add-material-modal", false);
                    Swal.fire(
                        "Success",
                        "Material added successfully!",
                        "success"
                    );
                } else {
                    Swal.fire("Error", "Failed to add material.", "error");
                }
            },
        });
    });

    $("#availableMaterialTable").on("click", ".add-stock", function () {
        const materialId = $(this).data("id");
        Swal.fire({
            title: "Enter quantity to add:",
            input: "number",
            showCancelButton: true,
            confirmButtonText: "Save",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton:
                    "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded ml-2",
            },
            buttonsStyling: false,
            inputValidator: (value) => {
                if (!value) {
                    return "You need to enter a quantity!";
                }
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
                    url: "/materials/add-stock",
                    type: "POST",
                    data: {
                        _token: csrf_token(),
                        id: materialId,
                        quantity: result.value,
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#availableMaterialTable")
                                .DataTable()
                                .ajax.reload();
                            Swal.fire({
                                title: "Success",
                                text: "Stock added successfully!",
                                icon: "success",
                                customClass: {
                                    confirmButton:
                                        "bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded",
                                },
                            });
                        } else {
                            Swal.fire("Error", "Failed to add stock.", "error");
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "An error occurred.", "error");
                    },
                });
            }
        });
    });

    $("#availableMaterialTable").on("click", ".deduct-stock", function () {
        const materialId = $(this).data("id");
        Swal.fire({
            title: "Enter quantity to deduct:",
            input: "number",
            showCancelButton: true,
            confirmButtonText: "Save",
            cancelButtonText: "Cancel",
            customClass: {
                confirmButton:
                    "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded ml-2",
            },
            buttonsStyling: false,
            inputValidator: (value) => {
                if (!value) {
                    return "You need to enter a quantity!";
                }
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
                    url: "/materials/deduct-stock",
                    type: "POST",
                    data: {
                        _token: csrf_token(),
                        id: materialId,
                        quantity: result.value,
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#availableMaterialTable")
                                .DataTable()
                                .ajax.reload();
                            Swal.fire({
                                title: "Success",
                                text: "Stock deducted successfully!",
                                icon: "success",
                                customClass: {
                                    confirmButton:
                                        "bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded",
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
                    error: function () {
                        Swal.fire("Error", "An error occurred.", "error");
                    },
                });
            }
        });
    });

    $("#availableMaterialTable").on("click", ".delete-material", function () {
        const materialId = $(this).data("material_id");
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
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
                    url: `/materials/delete/${materialId}/materials`,
                    type: "DELETE",
                    data: {
                        _token: csrf_token(),
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#availableMaterialTable")
                                .DataTable()
                                .ajax.reload();
                            Swal.fire(
                                "Deleted!",
                                "Material has been deleted.",
                                "success"
                            );
                        } else {
                            Swal.fire(
                                "Error",
                                "Failed to delete material.",
                                "error"
                            );
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "An error occurred.", "error");
                    },
                });
            }
        });
    });

    $("#availableMaterialTable").on("click", ".restore-material", function () {
        const materialId = $(this).data("material_id");
        Swal.fire({
            title: "Are you sure?",
            text: "You want to restore this material!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, restore it!",
            confirmButtonColor: "#28a745",
            cancelButtonText: "Cancel",
            cancelButtonColor: "#6c757d",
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
                    url: `/materials/restore/${materialId}`,
                    type: "PUT",
                    data: {
                        _token: csrf_token(),
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#availableMaterialTable")
                                .DataTable()
                                .ajax.reload();
                            Swal.fire(
                                "Restored!",
                                "Material has been restored.",
                                "success"
                            );
                        } else {
                            Swal.fire(
                                "Error",
                                "Failed to restore material.",
                                "error"
                            );
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "An error occurred.", "error");
                    },
                });
            }
        });
    });

    $("#availableMaterialTable").on("click", ".edit-material", function () {
        const button = $(this);
        $(".material_id").val(button.data("material_id"));
        $(".material_name").val(button.data("material_name"));
        $(".material_stocks").val(button.data("material_stocks"));
        $(".material_unit").val(button.data("material_unit"));

        $("#modal-title").text("Edit Material");
        $("#material-edit-modalForm").removeClass("hidden");
        $("#material-modalForm").addClass("hidden");
        modal("#add-material-modal", true);
    });

    $("#material-edit-modalForm").on("submit", function (e) {
        e.preventDefault();
        const materialName = $("#material-edit-modalForm #material_name").val();
        const materialStocks = $(
            "#material-edit-modalForm #material_stocks"
        ).val();
        const materialUnit = $("#material-edit-modalForm #material_unit").val();
        const materialId = $(".material_id").val();
        alert(materialId);
        Swal.fire({
            title: "Update Materials",
            text: "Are you sure to update this row?",
            icon: "warning",
            customClass: customclass,
            showCancelButton: true,
            confirmButtonText: "Yes, Update it!",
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
                    url: `/materials/update/${materialId}`,
                    type: "PUT",
                    data: {
                        _token: csrf_token(),
                        material_name: materialName,
                        material_stocks: materialStocks,
                        material_unit: materialUnit,
                    },
                    success: function (response) {
                        Swal.close();
                        if (response.success) {
                            $("#availableMaterialTable")
                                .DataTable()
                                .ajax.reload();
                            modal("#add-material-modal", false);
                            Swal.fire(
                                "Updated!",
                                "Material has been updated.",
                                "success"
                            );
                        } else {
                            Swal.fire(
                                "Error",
                                "Failed to update material.",
                                "error"
                            );
                        }
                    },
                    error: function (xhr) {
                        Swal.fire("Error", xhr.responseJSON.message, "error");
                    },
                });
            }
        });
    });

    $("#close-material-modal, #close-edit-material-modal").on(
        "click",
        function () {
            modal("#add-material-modal", false);
            $("input").val("");
        }
    );

    $('#ipw-withdrawnmaterials').on("click", ".delete-withdraw", function () {
        const id = $(this).data("id");
        const table = $("#ipw-withdrawnmaterials").DataTable();

        Swal.fire({
            title: "Are you sure?",
            text: "This will delete the withdrawn entry and restore the stock.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            customClass: {
                confirmButton:
                    "bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-gray-300 hover:bg-gray-400 text-black font-medium py-2 px-4 rounded",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/materials/withdrawn/delete/${id}`,
                    type: "DELETE",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr("content"), // if CSRF is needed
                    },
                    success: function (response) {
                        Swal.fire("Deleted!", response.message, "success");
                        table.ajax.reload(null, false); // reload current page of DataTable
                    },
                    error: function (xhr) {
                        Swal.fire("Error!", "Something went wrong.", "error");
                    },
                });
            }
        });
    });
});
