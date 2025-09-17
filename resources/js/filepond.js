import { validationAlert, csrf_token, fetchImages } from "./helpers";
// Register the Image Preview plugin with FilePond
FilePond.registerPlugin(FilePondPluginImagePreview);
// Create a FilePond instance with the file input
const pond = FilePond.create(document.querySelector("#filepond"), {
    acceptedFileTypes: ["image/png", "image/jpeg", "image/jpg"],
    labelMaxFileSize: "File is too large, maximum size is 10MB.",
    maxFileSize: "10MB",
    allowMultiple: true, // Allow multiple file uploads
    instantUpload: true, // Automatically upload files after selection
    maxFiles: 4, // Limit to 5 files
    imagePreviewHeight: 170, // Set image preview height
    imageCropAspectRatio: 1, // Crop images to square aspect ratio
    imageResizeTargetWidth: 150, // Resize image width
    imageResizeTargetHeight: 150, // Resize image height
});

$(function () {
    $("#uploadImageBtn").on("click", function (e) {
        e.preventDefault();

        const pra_id = $("#eval-ipw-pra_id").val();
        const workphase = $("#workphase").val();

        const files = pond.getFiles(); // Get files from FilePond instance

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

        if (!workphase) {
            validationAlert("Work Phase", "work phase");
            return;
        }

        if (files.length === 0) {
            validationAlert("Upload Image", "upload image");
            return;
        }

        const acceptedTypes = ["image/png", "image/jpeg", "image/jpg"];
        const maxSizeInBytes = 10 * 1024 * 1024; // 10MB in bytes

        for (let file of files) {
            // Check file type
            if (!acceptedTypes.includes(file.fileType)) {
                Swal.fire({
                    title: "Wrong File Type!",
                    text: "Only PNG, JPG, and JPEG image files are allowed.",
                    icon: "warning",
                    showCloseButton: true,
                    customClass: {
                        confirmButton:
                            "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                        cancelButton:
                            "bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded ml-2",
                    },
                });
                return;
            }

            // Check file size
            if (file.fileSize > maxSizeInBytes) {
                Swal.fire({
                    title: "File Too Large!",
                    text: "Each file must not exceed 10MB in size.",
                    icon: "warning",
                    showCloseButton: true,
                    customClass: {
                        confirmButton:
                            "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                    },
                });
                return;
            }
        }

        // Proceed with the next steps if validation passes

        const formData = new FormData();
        formData.append("_token", csrf_token());
        formData.append("pra_id", pra_id);
        formData.append("work_phase", workphase);

        // Append files to formData
        files.forEach((file, index) => {
            formData.append(`images[${index}]`, file.file);
        });

        $.ajax({
            url: "/upload",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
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
                fetchImages(pra_id);
                Swal.fire({
                    title: "Upload Successful",
                    text: "Your images have been uploaded successfully!",
                    icon: "success",
                    showCloseButton: true,
                    customClass: {
                        confirmButton:
                            "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                    },
                });
                // Optionally clear the FilePond instance
                pond.removeFiles();
            },
            error: function (xhr, status, error) {
                let errorMessage = "Something went wrong. Please try again.";

                // Check if the response contains a JSON error message
                if (
                    xhr.status === 400 &&
                    xhr.responseJSON &&
                    xhr.responseJSON.error
                ) {
                    errorMessage = xhr.responseJSON.error;
                }

                Swal.fire({
                    title: "Upload Failed",
                    text: errorMessage,
                    icon: "error",
                    showCloseButton: true,
                    customClass: {
                        confirmButton:
                            "bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded",
                    },
                });
            },
        });
    });

    function deleteImage(imageId) {
        Swal.fire({
            title: "Are you sure?",
            text: "This image will be permanently deleted!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            customClass: {
                confirmButton:
                    "bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-4 rounded",
                cancelButton:
                    "bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded ml-2",
            },
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/images/${imageId}`,
                    type: "DELETE",
                    success: function (response) {
                        if (response.success) {
                            const beforeImages = $(
                                "#imageGallery-before img"
                            ).length;
                            const afterImages = $(
                                "#imageGallery-after img"
                            ).length;
                            if (beforeImages !== 2) {
                                $(
                                    "#workphase option[value='before']"
                                ).removeClass("hidden");
                            } else {
                                $("#workphase option[value='before']").addClass(
                                    "hidden"
                                );
                            }

                            if (afterImages !== 2) {
                                $(
                                    "#workphase option[value='after']"
                                ).removeClass("hidden");
                            } else {
                                $("#workphase option[value='after']").addClass(
                                    "hidden"
                                );
                            }
                            Swal.fire(
                                "Deleted!",
                                "Your image has been deleted.",
                                "success"
                            );
                            fetchImages(response.pra_id); // Refresh images
                        } else {
                            Swal.fire(
                                "Error!",
                                "Failed to delete image.",
                                "error"
                            );
                        }
                    },
                    error: function () {
                        Swal.fire("Error!", "Something went wrong.", "error");
                    },
                });
            }
        });
    }

    $(document).on("click", ".delete-image", function () {
        const imageId = $(this).data("id");
        deleteImage(imageId);
    });
});
