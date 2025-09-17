import { csrf_token } from "./helpers";
$(function () {
    $("#logout-button").on("click", function () {
        Swal.fire({
            title: "Logout",
            text: "Are you sure, you want to logout?",
            icon: "warning",
            customClass: {
                icon: "text-sm",
                title: "text-lg",
                confirmButton: "bg-red-600 hover:bg-red-700",
                cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
            },
            showCancelButton: true,
            confirmButtonText: "Logout",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: $("#logout-form").attr("action"), // Get the form action URL
                    type: "POST",
                    data: {
                        _token: csrf_token(), // CSRF token
                        _method: "POST",
                    },
                    beforeSend: function () {
                        Swal.fire({
                            title: "Exiting...",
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
                        history.replaceState(null, null, "/");
                        window.location.href = "/";
                    },
                    error: function (xhr, status, error) {
                        console.error("Logout failed:", error);
                        alert(
                            "An error occurred while logging out. Please try again."
                        );
                    },
                });
            }
        });
    });
});
