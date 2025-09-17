$(function () {
    // Handle input and change events for all textareas with the "textarea" class
    // $(".textarea").on("input change", function () {
    //     const $textarea = $(this); // Current textarea element
    //     const textLength = $textarea.val().length;
    //     const maxLength = $textarea.attr("maxlength") || 100; // Default to 100 if no maxlength

    //     // Update the corresponding character count
    //     $textarea
    //         .next(".textarea-count-display")
    //         .find(".charCount")
    //         .text(textLength);

    //     // Apply styling if maxLength is reached
    //     if (textLength === parseInt(maxLength)) {
    //         $textarea
    //             .removeClass(
    //                 "border-gray-300 focus:ring-green-600 focus:border-green-600"
    //             )
    //             .addClass(
    //                 "border-red-500 focus:ring-red-600 focus:border-red-600"
    //             );
    //         $textarea.next(".textarea-count-display").addClass("text-red-600");
    //     } else {
    //         $textarea
    //             .removeClass(
    //                 "border-red-500 focus:ring-red-600 focus:border-red-600"
    //             )
    //             .addClass(
    //                 "border-gray-300 focus:ring-green-600 focus:border-green-600"
    //             );
    //         $textarea
    //             .next(".textarea-count-display")
    //             .removeClass("text-red-600");
    //     }

    //     // Reset the associated content select if the textarea is empty
    //     if ($textarea.val().trim() === "") {
    //         const relatedSelect = $(
    //             `.content-select[data-target='#${$textarea.attr("id")}']`
    //         );
    //         if (relatedSelect.length) {
    //             relatedSelect.val("").trigger("change"); // Reset the select
    //         }
    //     }
    // });

    // Handle content selection for updating target textareas
    // $(".content-select").on("change", function () {
    //     const $select = $(this); // Current select element
    //     const value = $select.val(); // Get selected value
    //     const target = $select.data("target"); // Get target textarea ID
    //     if (target) {
    //         $(target).val(value).trigger("change"); // Update the target textarea
    //     } else {
    //         console.error("No target textarea found for:", this);
    //     }
    // });

    const today = new Date().toISOString().split("T")[0];

    $(".dateInput").each(function () {
        $(this).attr("min", today); // Set the minimum selectable date to today

        $(this).on("input", function () {
            var selectedDate = new Date($(this).val());
            var day = selectedDate.getDay();

            // Prevent weekends
            if (day === 0 || day === 6) {
                Swal.fire({
                    icon: "warning",
                    title: "Invalid Date",
                    text: "Weekends are not allowed. Please select a weekday.",
                    confirmButtonColor: "#3A8B6A",
                });
                $(this).val(""); // Reset the invalid date
                return;
            }

            // Check if both dates are available before validating the range
            if ($(".start_date").val() && $(".end_date").val()) {
                validateDateRange();
            }
        });
    });

    function validateDateRange() {
        var startDate = new Date($(".start_date").val());
        var endDate = new Date($(".end_date").val());

        if (!$(".start_date").val() || !$(".end_date").val()) {
            return; // Don't validate if both fields are not filled
        }

        if (startDate > endDate) {
            Swal.fire({
                icon: "warning",
                title: "Invalid Date Range",
                text: "Start date cannot be later than the end date.",
                confirmButtonColor: "#3A8B6A",
            });
            $(".end_date").val(""); // Reset start date
        } else if (endDate < startDate) {
            Swal.fire({
                icon: "warning",
                title: "Invalid Date Range",
                text: "End date cannot be earlier than the start date.",
                confirmButtonColor: "#3A8B6A",
            });
            $(".start_date").val(""); // Reset end date
        }
    }
    
    $(".start_date, .end_date").each(function () {
        $(this).on("input", function () {
            if ($(".start_date").val() && $(".end_date").val()) {
                validateDateRange();
            }
        });
    });
    

    $(".timeInput").each(function () {
        $(this).on("input", function () {
            var selectedTime = $(this).val();

            if (selectedTime < "07:00" || selectedTime > "17:00") {
                $(this).val(""); // Clear the input

                // Show SweetAlert warning
                Swal.fire({
                    icon: "warning",
                    title: "Invalid Time",
                    text: "You can only select a time between 07:00 AM and 05:00 PM.",
                    confirmButtonColor: "#3A8B6A",
                });
            }
        });
    });
});
