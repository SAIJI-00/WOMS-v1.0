<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Tailwind CSS -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css" rel="stylesheet">
    <!-- DataTables Buttons CSS -->
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Flowbite CSS -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css" rel="stylesheet" />
    <!-- FilePond CDN Styles -->
    <link href="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.css" rel="stylesheet">
    <!-- FilePond CDN Script -->
    <script src="https://cdn.jsdelivr.net/npm/filepond@4.30.4/dist/filepond.min.js"></script>
    <!-- FilePond Image Preview Plugin -->
    <script
        src="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview@4.6.0/dist/filepond-plugin-image-preview.min.js">
    </script>
    <link
        href="https://cdn.jsdelivr.net/npm/filepond-plugin-image-preview@4.6.0/dist/filepond-plugin-image-preview.min.css"
        rel="stylesheet">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
</head>

<body>
    <div class="flex justify-center items-center h-screen border-2 border-dashed border-gray-400">
        <button id="samplebutton">
            Sample Button
        </button>
    </div>
    <script>
        $(document).ready(function() {
            $('#samplebutton').on('click', function() {
                $.ajax({
                    url: "/notif/fetch/details",
                    method: "GET",
                    data: {
                        userid: 'N/A',
                        araid: 'N/A',
                        praid: 'N/A',
                        reqid: 21,
                    },
                    success: function(response) {
                        if (response.length > 0) {
                            alert(response[0].control_num);
                        } else {
                            alert("No data found");
                        }
                    },
                    error: function(xhr) {
                        console.log(xhr);
                        Swal.fire("Error", "Failed to fetch details.", "error");
                    }
                });
            });

        });
    </script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <!-- DataTables Buttons JS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script> <!-- For Excel, CSV -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script> <!-- For Print -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> <!-- For Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script> <!-- For PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> <!-- For PDF -->
    <!-- Flowbite JS -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>
</body>

</html>
