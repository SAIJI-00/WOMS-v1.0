import {
    ajaxWithDataTable,
    _ajax,
    csrf_token,
    generateDataAttributes,
    modal,
    fetchneeds,
    fetchImages,
    withdrawtable,
    fetchsignaturebyid,
    cancellationfunc,
} from "./helpers";
const customclass = {
    icon: "text-sm",
    title: "text-lg",
    confirmButton: "bg-nav-normal hover:bg-nav-hovered",
    cancelButton: "bg-gray-200 hover:bg-gray-400 text-gray-800",
};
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
$(function () {
    const columndefsassignedrequest = [
        {
            targets: [5],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumnassignedrequest = [
        { data: "control_num" },
        { data: "assignedOn" },
        { data: "personnel_name" },
        { data: "selected_services" },
        {
            data: "priority_level",
            render: function (data) {
                switch (data) {
                    case "Low Level":
                        return `
                        <span class="bg-gray-600 text-white p-2 rounded-md text-sm text-nowrap">Low Level</span>
                        `;
                        break;
                    case "Medium Level":
                        return `
                        <span class="bg-orange-500 text-white p-2 rounded-md text-sm text-nowrap">Medium Level</span>
                            `;
                        break;
                    case "High Level":
                        return `
                        <span class="bg-red-600 text-white p-2 rounded-md text-sm text-nowrap">High Level</span>
                        `;
                        break;
                    default:
                        return data;
                        break;
                }
            },
        },
        { data: "work_complexity" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    requeston: row.requeston,
                    requester_id: row.requester_id,
                    control_num: row.control_num,
                    created_at: row.created_at,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    assignedon: row.assignedOn,
                    personnel_name: row.personnel_name,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                });
                var usertype = $("#user_type").val();
                if (usertype === "requester") {
                    return `
                    <div class="flex flex-row gap-1">
                        <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md" ${viewdata} title="View Details">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <button class="cancel-req-btn bg-red-600 hover:bg-red-700 p-2 rounded-md flex flex-row gap-1 text-white text-sm" data-id="${row.service_request_id}" data-controlnum="${row.control_num}" title="Cancel Request">
                            CANCEL
                        </button>
                    </div>
                    `;
                } else {
                    return `
                    <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md" ${viewdata} title="View Request">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                          <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                          <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    `;
                }
            },
        },
    ];


    $("#assignedreq-table-display").on("click", ".cancel-req-btn", function () {
        var srID = $(this).data("id");
        var controlnum = $(this).data("controlnum");
        cancellationfunc(srID, "#assignedreq-table-display", controlnum);
    });

    ajaxWithDataTable(
        "#assignedreq-table-display",
        "/assignedrequest/data",
        columndefsassignedrequest,
        tablecolumnassignedrequest
    );



    const columndefs = [
        {
            targets: [3],
            orderable: false,
            searchable: false,
        },
    ];

    const tablecolumn = [
        { data: "control_num" },
        { data: "assessment_date" },
        { data: "selected_services" },
        { data: "start_date" },
        { data: "end_date" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    control_num: row.control_num,
                    requeston: row.requeston,
                    requester_id: row.requester_id,
                    name: row.name,
                    num: row.num,
                    rsignature: row.requester_signature,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    ara_id: row.id,
                    personnel_id: row.personnel_id,
                    assignedon: row.assignedon,
                    personnel_name: row.personnel_name,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                    //personnel assessment
                    pra_id: row.pra_id,
                    start_date: row.start_date,
                    end_date: row.end_date,
                    premarks: row.premarks,
                    assessmenton: row.assessment_date,
                    completedDate: row.complete_date,
                    status: row.status,
                    pname: row.personnel_name,
                    psignature: row.personnel_signature,
                    //date signed
                    reviewed_date: row.reviewed_date,
                    noted_date: row.noted_date,
                    verified_date: row.verified_date,
                    //admin name and gsuhead name
                    admin_name: row.admin_name,
                    gsuhead_name: row.gsu_name,
                });

                const usertype = $("#user_type").val();
                if (usertype === "requester") {
                    return `
                    <div class="flex flex-row gap-2">
                        <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="View Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                            View
                        </button>
                        <button class="resubmit-btn bg-green-600 hover:bg-green-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="Resubmit Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                            </svg>
                            Resubmit
                        </button>
                    </div>
                    `;
                } else if (usertype === "admin" || usertype === "personnel") {
                    return `
                        <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="View Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                            View
                        </button>
                    `;
                } else if (usertype === "staff") {
                    let printOption;
                    if (
                        row.status === "inprogresswork" ||
                        row.reviewed_date === "N/A" ||
                        row.noted_date === "N/A" ||
                        row.verified_date === "N/A"
                    ) {
                        printOption = `
                            <p class="text-gray-400">Printing is Unavailable</p>
                        `;
                    } else {
                        printOption = `
                            <div class="flex flex-row gap-2">
                                <select id="printtype" class="text-xs">
                                    <option value="">Select Print Type</option>
                                    <option value="asrf">Request Form</option>
                                    <option value="asdwof">ASD Work Order Form</option>
                                </select>
                                <button class="printbutton text-white bg-green-600 hover:bg-green-700 p-2 rounded-md" ${viewdata}>Print</button>
                            </div>
                        `;
                    }

                    return `
                    <div class="flex flex-row gap-2">
                        ${printOption}
                        <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="View Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                            View
                        </button>
                    </div>
                    `;
                }
            },
        },
    ];

    // Define the table and endpoint pairs
    const tables = [
        {
            selector: "#inprogress-table-display",
            endpoint: "/work-status/inprogresswork",
        },
        {
            selector: "#pendingwork-table-display",
            endpoint: "/work-status/pendingwork",
        },
        {
            selector: "#closedwork-table-display",
            endpoint: "/work-status/closedwork",
        },
        {
            selector: "#majorwork-table-display",
            endpoint: "/work-status/majorwork",
        },
    ];

    // Initialize DataTables for each table
    tables.forEach(({ selector, endpoint }) => {
        ajaxWithDataTable(selector, endpoint, columndefs, tablecolumn);
    });

    $(document).on("click", ".printbutton", function (e) {
        e.preventDefault();
        const button = $(this);

        // alert("ADMIN: "+button.data("admin_name")+`\n`+"GSU HEAD: "+button.data("gsuhead_name"));

        const personnel_id = button.data("personnel_id");
        const requester_id = button.data("requester_id");
        //header and logos
        const headerLogo = $("#headerLogo").val();
        const footerLogo = $("#footerLogo").val();
        //signatures inputs
        const adminsignature = $("#index1").val();
        const gsuheadsignature = $("#index2").val();
        const personnelsignature = $("#index3").val();
        const requestersignature = $("#index4").val();

        //print type select
        const printtype = $(this).closest(".flex").find("#printtype").val();
        //startdate and enddate
        if (
            button.data("status") === "pendingwork" ||
            button.data("status") === "completedwork"
        ) {
            var startdate = button.data("start_date");
            var enddate = button.data("end_date");
        }

        //date and time printed
        var todaydate = new Date();
        var date = todaydate.toISOString().slice(0, 10);
        // Get the time in 12-hour format with AM/PM
        var time = new Intl.DateTimeFormat("en-US", {
            hour: "2-digit",
            minute: "2-digit",
            second: "2-digit",
            hour12: true,
        }).format(todaydate);
        switch (printtype) {
            case "asrf":
                //Administrative Service Request Form
                $.ajax({
                    url: `signature/${personnel_id}/${requester_id}`, // The correct URL for the route
                    type: "GET",
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: "Please wait while the signature images is processing.",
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
                            const adminSignature =
                                response.admin_signature[0].e_signature;
                            const gsuheadSignature =
                                response.gsu_signature[0].e_signature;
                            const personnelSignature =
                                response.personnel_signature[0].e_signature;
                            const requesterSignature =
                                response.requester_signature[0].e_signature;
                            const asrfcontent = `
                    <!DOCTYPE html>
                     <html lang="en">

                     <head>
                         <meta charset="UTF-8">
                         <meta name="viewport" content="width=device-width, initial-scale=1.0">
                         <title>_${button.data(
                             "control_num"
                         )}_Administrative Service Request Form(${date}/${time})</title>
                         <!-- Tailwind CSS CDN -->
                         <script src="https://cdn.tailwindcss.com"></script>
                         <!-- jQuery CDN -->
                         <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                         <style>
                             @media print {
                                 @page {
                                     size: legal;
                                     margin: 2px;
                                 }
                             }
                         </style>
                     </head>
                     
                     <body class="px-3" style="font-family: Arial, Helvetica, sans-serif; font-size: 11px;">
                         <div id="personnelcopy" class="h-1/2"></div>
                         <div id="asdcopy" class="h-1/2"></div>
                     </body>
                     <script>
                         $(document).ready(function () {
                             const content = \`
                                     <header style="border-bottom: solid 1px gray;">
                                         <img src="${headerLogo}" width="100%" alt="logo">
                                     </header>
                                     <div class="grid grid-cols-2">
                                 <div class="col-span-1 flex items-end justify-start h-full">
                                     <p class="text-lg font-bold">ASD WORK ORDER FORM</p>
                                 </div>
                                 <div class="col-span-1 flex justify-end pb-1">
                                     <p id="copytitle" class="font-bold uppercase px-2 py-1"
                                         style="border: solid 2px black; font-family: 'Times New Roman', Times, serif; font-size: 9px;">
                                         Assigned Personnel's Copy</p>
                                 </div>
                             </div>
                             <!-- date request and control number -->
                             <div class="grid grid-cols-3" style="font-size: 11px;">
                                 <div class="col-span-2 flex flex-row">
                                     <label class="font-medium">Date of Request:</label>
                                     <p class="underline">_${button.data(
                                         "requeston"
                                     )}__</p>
                                 </div>
                                 <div class="col-span-1 flex flex-row">
                                     <label class="font-bold uppercase text-md">Request Control NO.:</label>
                                     <p class="underline text-md">_${button.data(
                                         "control_num"
                                     )}_</p>
                                 </div>
                             </div>
                             <!-- service and description -->
                             <div class="grid grid-cols-5">
                                 <div class="col-span-3">
                                     <label class="font-bold">Type of Service Requested <span class="font-normal">[Kindly mark &#10003;
                                             whichever is applicable]</span></label>
                                     <div class="services-list grid grid-cols-2" style="font-size: 10px;">
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Carpentry Services</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Electrical Services</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Painting Services</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Plumbing Services</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Mechanical and HVAC-R Services</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Repair, Installation, or Uninstallation</label>
                                         </div>
                                         <div class="flex flex-row gap-1">
                                             <input type="checkbox" name="services" id="">
                                             <label for="">Fabrication, Metal Works, and Welding Services</label>
                                         </div>
                                     </div>
                                 </div>
                                 <div class="col-span-2">
                                     <p class="font-bold">Purpose/Description of the request</p>
                                     <div class="flex flex-col gap-y-3 mt-1 h-20 border overflow-hidden">
                                         <p class="underline">_${button.data(
                                             "description"
                                         )}__</p>
                                     </div>
                                 </div>
                              </div>
                              <div class="grid grid-cols-2 mt-2">
                                  <div class="col-span-1">
                                      <div>
                                          <div class="flex flex-row">
                                              <label for="requestername" class="font-bold">Requester's Name:</label>
                                              <p class="underline">_${button.data(
                                                  "name"
                                              )}__</p>
                                          </div>
                                          <div class="flex flex-row">
                                              <label for="requestermobileno" class="font-bold">Requester's Mobile Number:</label>
                                              <p class="underline">_${button.data(
                                                  "num"
                                              )}__</p>
                                          </div>
                                      </div>
                                      <div>
                                          <label class="font-bold">Type of Service Requested <span class="font-normal">[This shall be filled in by the ASD director]</span></label>
                                          <div class="personnels-list grid grid-cols-2" style="font-size: 10px;">
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Engr. Denny Luz F. Fabia</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Engr. Daryll V. Franca</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Engr. Nelvin T. Malanguis</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Nelson B. Bolo</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Robinson L. Bangoy</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Leron E. Odrada</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Edrin G. Paltip</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Jordan P. Reyes</label>
                                              </div>
                                              <div class="flex flex-row gap-1">
                                                  <input type="checkbox" name="personnels" id="">
                                                  <label for="">Mr. Antonio G. Dela Cruz</label>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="col-span-1">
                                      <div>
                                          <div class="flex flex-col">
                                              <div class="flex flex-row">
                                                  <label for="requestermobileno" class="font-bold">Location of the Service Request:</label>
                                              </div>
                                              <p class="underline">_${button.data(
                                                  "location"
                                              )}__</p>
                                          </div>
                                      </div>
                                      <div>
                                          <div class="col-span-1 flex flex-col">
                                              <div class="col-span-1 flex flex-row">
                                                  <label for="" class="font-bold">Date Received:</label>
                                                  <p class="underline">_${button.data(
                                                      "assignedon"
                                                  )}__</p>
                                              </div>
                                              <div class="col-span-1 flex flex-row">
                                                  <label for="" class="font-bold">Date Accomplished:</label>
                                                  <p class="underline dateAccomplished"></p>
                                              </div>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              <div class="flex flex-row mb-2">
                                  <div class="border-2 border-gray-800 px-1 w-2/6">
                                      <p class="text-wrap text-justify" style="font-size: 9px;">
                                          I am aware that my request for administrative services is on
                                          <b>“first-come, first-served scheduling”</b> and shall be subject to the availability
                                          of personnel and materials, and I commit to evaluating the service(s) rendered by responding to the
                                          <b>GSU’s client satisfaction survey</b> once the requested work is complete.
                                      </p>
                                      <div class="flex flex-col justify-center items-center border pt-2 text-sm">
                                          <div class="uppercase flex justify-center items-center relative">
                                           <img src="${requesterSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                  <p class="text-center uppercase text-sm font-bold">${button.data(
                                                      "name"
                                                  )}</p>
                                          </div>
                                          <p class="border-t-2 border-gray-800 text-xs">Name & Signature of the Requester</p>
                                      </div>
                                  </div>
                                  <div class="border-2 border-gray-800 w-2/6 text-sm">
                                      <div class="flex flex-row gap-2 border-b-2 border-gray-800 p-2 items-center">
                                          <div class="flex flex-row gap-1">
                                              <input type="checkbox" class="approved">
                                              <label for="" class="font-medium">Approved</label>
                                          </div>
                                          <div class="flex flex-row gap-1">
                                              <input type="checkbox" class="disapproved">
                                              <label for="" class="font-medium">Disapproved</label>
                                          </div>
                                      </div>
                                      <div class="p-2 relative mt-2">
                                          <div class="mt-8 border-b-2 border-black uppercase flex justify-center items-center relative">
                                           <img src="${adminSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                  <p class="text-center uppercase text-sm font-bold">${button.data(
                                                      "admin_name"
                                                  )}</p>
                                          </div>
                                              <p class="text-center text-xs">Director for Administrative Service Division</p>
                                          </div>
                                      </div>
                                  <div class="border-2 border-gray-800 w-2/6">
                                      <div class="flex flex-row gap-2 border-b-2 border-gray-800 p-2 items-center">
                                          <div class="flex flex-row gap-2">
                                              <label for="remark" class="text-sm font-medium">Remarks</label>
                                          </div>
                                      </div>
                                      <div class="p-1">
                                          <p class="text-xs">${button.data(
                                              "aremarks"
                                          )}</p>
                                      </div>
                                  </div>
                              </div>
                              <div class="col-span-1 flex justify-between">
                                  <p>*Ijdrayon15Mar2023</p>
                                  <p>*Printed: ${date} ${time}</p>
                              </div>
                              <footer>
                                  <img src="${footerLogo}" width="100%" alt="logo">
                              </footer>
                                 \`;
                                              
                             $("#personnelcopy, #asdcopy").append(content);
                             $("#personnelcopy #copytitle").text("Assigned Personnel's Copy");
                             $("#asdcopy #copytitle").text("ASD's Copy");
                                              
                             const reqstatus = "approved"; // this can be dynamically set
                                              
                             // Check if the reqstatus is approved or disapproved
                             if (reqstatus === "approved") {
                                 $(".approved").prop('checked', true); // Check the "approved" checkbox
                             } else if (reqstatus === "disapproved") {
                                 $(".disapproved").prop('checked', true); // Check the "disapproved" checkbox
                             }
                            
                            if ('${button.data(
                                "status"
                            )}' != 'inprogresswork' || '${button.data(
                                "status"
                            )}' != 'pendingwork'){
                                $('.dateAccomplished').text('_${button.data(
                                    "completeddate"
                                )}___');
                            }else{
                                $('.dateAccomplished').text('___________');
                            }

                             const values = \`${button.data(
                                 "selected_services"
                             )}\`;
                             const trimmedValues = values.split('/').map(value => value.trim()).filter(value => value);
                                              
                             $('.services-list').each(function () {
                                 const service_container = $(this); // This ensures we're working with the current .services-list element
                                              
                                 trimmedValues.forEach(value => {
                                     let found = false;

                                     // Check if there's an existing checkbox with a matching label in the current container
                                     service_container.find('label').each(function () {
                                         if ($(this).text().trim() === value) {
                                             $(this).prev('input[name="services"]').prop('checked', true);
                                             found = true;
                                             return false; // Exit the .each loop for labels
                                         }
                                     });

                                     // If no matching checkbox is found, create a new one in this specific container
                                     if (!found) {
                                         const newCheckbox = $(\`
                                     <div class="flex flex-row gap-1">
                                         <input type="checkbox" checked>
                                         <label>\${value}</label>
                                     </div>
                                 \`);
                                         service_container.append(newCheckbox); // Append to the specific container
                                     }
                                 });
                             });

                             const personnelname = "${button.data(
                                 "pname"
                             )}"; // label value "Antonio Dela Cruz"
                             $('.personnels-list').each(function () {
                                 const personnel_container = $(this); // This ensures we're working with the current .personnels-list element
                         
                                 // Helper function to normalize label names (removes titles and middle initials)
                                 function normalizeLabelName(name) {
                                     return name
                                         .replace(/\b(Mr\.|Ms\.|Engr\.|Dr\.|Mrs\.)\s+/i, '')  // Remove titles like Mr., Mrs., Dr., etc.
                                         .replace(/\s+[A-Za-z]\.\s*/g, ' ')                     // Remove middle initial (e.g., 'G.') and replace it with a single space
                                         .replace(/\s+/g, ' ')                                  // Normalize spacing to ensure single spaces between words
                                         .trim()                                                // Remove leading/trailing spaces
                                         .toLowerCase();                                        // Make the comparison case-insensitive
                                 }
                         
                                 let found = false;
                         
                                 // Normalize the personnelname to compare
                                 const normalizedPersonnelName = normalizeLabelName(personnelname); // Normalize personnelname too
                         
                                 // Check if there's an existing checkbox with a matching label in the current container
                                 personnel_container.find('label').each(function () {
                                     const labelText = normalizeLabelName($(this).text()); // Normalize the label text
                         
                                     if (labelText === normalizedPersonnelName) {
                                         $(this).prev('input[name="personnels"]').prop('checked', true);
                                         found = true;
                                         return false; // Exit the .each loop for labels
                                     }
                                 });
                         
                                 // If no matching checkbox is found, create a new one in this specific container
                                 if (!found) {
                                     const newCheckbox = $(\`
                                 <div class="flex flex-row gap-1">
                                     <input type="checkbox" name="personnels" value="\${personnelname}" checked>
                                     <label>\${personnelname}</label>
                                 </div>
                             \`);
                                     personnel_container.append(newCheckbox); // Append to the specific container
                                 }
                             });
                            function printWhenImagesLoaded() {
                              const images = document.querySelectorAll("img");
                              let loadedImages = 0;
                         
                              if (images.length === 0) {
                                  // No images, print immediately
                                  window.print();
                                  return;
                              }
                         
                              images.forEach((img) => {
                                  if (img.complete) {
                                      loadedImages++;
                                  } else {
                                      img.onload = () => {
                                          loadedImages++;
                                          checkAndPrint();
                                      };
                                      img.onerror = () => {
                                          loadedImages++; // Consider errored images as loaded
                                          checkAndPrint();
                                      };
                                  }
                              });

                              function checkAndPrint() {
                                  if (loadedImages === images.length) {
                                      window.print();
                                  }
                              }

                              // If all images were already loaded, print immediately
                              if (loadedImages === images.length) {
                                  window.print();
                              }
                          }

                          printWhenImagesLoaded();
                         });
                     <\/script>

                     </html>
                `;
                            fnprint(asrfcontent);
                        } else {
                            console.log("Error: Unexpected response format");
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr.responseText); // Handle errors if any
                    },
                });
                break;
            case "asdwof":
                let url, alertText;
                if (button.data("status") === "pendingwork") {
                    url = `/fetch/needs/${button.data("ara_id")}`;
                    alertText =
                        "Please wait while the fetching materials/personnel needs table.";
                } else if (button.data("status") === "completedwork") {
                    url = `/fetch/withdrawn/${button.data("pra_id")}`;
                    alertText =
                        "Please wait while the fetching withdrawn materials table.";
                }
                $.ajax({
                    url: url,
                    method: "GET",
                    beforeSend: function () {
                        Swal.fire({
                            title: "Processing...",
                            text: alertText,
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
                        const materialsTable = response.materialsTable;
                        const personnelsTable = response.personnelsTable;
                        //ASD Work Order Form
                        $.ajax({
                            url: `signature/${personnel_id}/${requester_id}`, // The correct URL for the route
                            type: "GET",
                            beforeSend: function () {
                                Swal.fire({
                                    title: "Processing...",
                                    text: "Please wait while the signature images is processing.",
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
                                    const adminSignature =
                                        response.admin_signature[0].e_signature;
                                    const gsuheadSignature =
                                        response.gsu_signature[0].e_signature;
                                    const personnelSignature =
                                        response.personnel_signature[0]
                                            .e_signature;
                                    const requesterSignature =
                                        response.requester_signature[0]
                                            .e_signature;
                                    const asdwofcontent = `
                        <!DOCTYPE html>
                    <html lang="en">
                    <head>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <title>${button.data("control_num")}_${button.data(
                                        "pname"
                                    )}_ASD WORK ORDER FORM(${date}/${time})</title>
                        <!-- tailwind cdn -->
                        <script src="https://cdn.tailwindcss.com"></script>
                        <!-- Jqeury cdn -->
                        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                        <style>
                            @media print {
                                @page {
                                    size: legal;
                                    margin: 10px;
                                }
                            }
                        </style>
                    </head>
                    <body style="font-family: Arial, Helvetica, sans-serif; font-size: 11px;">
                        <header style="border-bottom: solid 1px black;">
                            <img src="${headerLogo}" width="100%" alt="logo">
                        </header>
                        <div class="w-full px-3" style="font-size: 11px;">
                            <div class="grid grid-cols-2">
                                <div class="col-span-1 flex items-end justify-start h-full">
                                    <p class="text-lg font-bold">ASD WORK ORDER FORM</p>
                                </div>
                                <div class="col-span-1 flex justify-end pb-1">
                                    <p class="font-bold uppercase px-2 py-1"
                                        style="border: solid 2px black; font-family: 'Times New Roman', Times, serif; font-size: 9px;">
                                        Assigned Personnel's Copy</p>
                                </div>
                            </div>
                            <!-- date request and control number -->
                            <div class="grid grid-cols-3" style="font-size: 11px;">
                                <div class="col-span-2 flex flex-row">
                                    <label class="font-medium">Date of Request:</label>
                                    <p class="underline">_${button.data(
                                        "requeston"
                                    )}__</p>
                                </div>
                                <div class="col-span-1 flex flex-row">
                                    <label class="font-bold uppercase">Request Control NO.:</label>
                                    <p class="underline">_${button.data(
                                        "control_num"
                                    )}_</p>
                                </div>
                            </div>
                            <!-- service and description -->
                            <div class="grid grid-cols-5">
                                <div class="col-span-3">
                                    <label class="font-bold">Type of Service Requested <span class="font-normal">[Kindly mark &#10003;
                                            whichever is applicable]</span></label>
                                    <div id="services-list" class="grid grid-cols-2" style="font-size: 10px;">
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Carpentry Services</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Electrical Services</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Painting Services</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Plumbing Services</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Mechanical and HVAC-R Services</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Repair, Installation, or Uninstallation</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="services" id="">
                                            <label for="">Fabrication, Metal Works, and Welding Services</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-span-2">
                                    <p class="font-bold">Purpose/Description of the request</p>
                                    <div class="flex flex-col gap-y-3 mt-1 h-20 border overflow-hidden">
                                        <p class="underline">_${button.data(
                                            "description"
                                        )}__</p>
                                    </div>
                                </div>
                            </div>
                            <!-- requester details and location -->
                            <div class="grid grid-cols-2 mt-2">
                                <div class="col-span-1">
                                    <div class="flex flex-row">
                                        <label for="requestername" class="font-bold">Requester's Name:</label>
                                        <p class="underline">_${button.data(
                                            "name"
                                        )}__</p>
                                    </div>
                                    <div class="flex flex-row">
                                        <label for="requestermobileno" class="font-bold">Requester's Mobile Number:</label>
                                        <p class="underline">_${button.data(
                                            "num"
                                        )}__</p>
                                    </div>
                                    <div class="flex flex-row">
                                        <label for="assignedpersonnel" class="font-bold">Assigned Personnel:</label>
                                        <p class="underline">_${button.data(
                                            "pname"
                                        )}__</p>
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <div class="flex flex-col">
                                        <div class="flex flex-row">
                                            <label for="requestermobileno" class="font-bold">Location of the Service Request:</label>
                                        </div>
                                        <p class="underline">_${button.data(
                                            "location"
                                        )}__</p>
                                    </div>
                                </div>
                            </div>
                            <!-- service request assessment -->
                            <div class="grid grid-cols-2 mt-2">
                                <label for="servicereqassess" class="font-bold">Service Request Assessment</label>
                                <div class="col-span-2 px-2 py-1" style="border: solid 2px black;">
                                    <!-- ongoing work -->
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <input type="checkbox" name="" id="workon">
                                            <label for="">The request shall be worked on immediately.</label>
                                        </div>
                                        <div class="grid grid-cols-2 p-1">
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Service Start Date</label>
                                                <p class="underline startworkon">__________</p>
                                            </div>
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Service End Date</label>
                                                <p class="underline endworkon">__________</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- pending work skilled personnel-->
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <input type="checkbox" name="" id="pending01">
                                            <label for="">The request shall be held pending due to non-availability of skilled
                                                personnel.</label>
                                        </div>
                                        <div class="grid grid-cols-2 p-1">
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Target Start Date</label>
                                                <p class="underline sklpstart"></p>
                                            </div>
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Target End Date</label>
                                                <p class="underline sklpend"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- pending work materials-->
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <input type="checkbox" name="" id="pending02">
                                            <label for="">The request shall be held pending due to non-availability of materials.</label>
                                        </div>
                                        <div class="grid grid-cols-2 p-1">
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Target Start Date</label>
                                                <p class="underline mstart"></p>
                                            </div>
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Target End Date</label>
                                                <p class="underline mend"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- majorjor work-->
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <input type="checkbox" name="" id="major">
                                            <label for="">The request is evaluated as a major repair/work.</label>
                                        </div>
                                        <div class="grid grid-cols-1 p-1">
                                            <div class="flex flex-row pl-3">
                                                <label for="" class="font-bold">Recommended Action</label>
                                                <p class="underline mjremarks"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- majorjor work-->
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <input type="checkbox" name="" id="">
                                            <label for="">No action is required at this time.</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- If requested service is pending -->
                            <div class="mt-2">
                                <table class="w-full">
                                    <thead>
                                        <th class="px-5 border-black border-2 w-3/5">If the request is pending due ti non-availability of
                                            personnel or materials...</th>
                                        <th class="px-5 border-black border-2 w-2/5">Other Remark</th>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="px-2 border-black border-2 w-3/5">
                                                <div class="flex flex-row gap-1">
                                                    <input type="checkbox" name="" id="pendinglist01">
                                                    <label for="">The personnel must be outsource. (List the personnel needed
                                                        bellow.)</label>
                                                </div>
                                                <div class="flex flex-row gap-1">
                                                    <input type="checkbox" name="" id="pendinglist02">
                                                    <label for="">The materials should be outsource. (List the materials/tools needed
                                                        below.)</label>
                                                </div>
                                                <div class="flex flex-col">
                                                    <div class="flex flex-row gap-1">
                                                        <input type="checkbox" name="" id="">
                                                        <label for="">Other Remarks</label>
                                                    </div>
                                                    <div class="flex flex-col gap-y-3 my-3 px-3">
                                                        <hr class="border-black">
                                                        <hr class="border-black">
                                                        <hr class="border-black">
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 border-black border-2 w-2/5">
                                            <div class="flex justify-start item-start">
                                                <p class="pendingremarks"></p>
                                            </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- personnel and materials need when pending -->
                            <div class="grid grid-cols-2 mt-2 gap-2">
                                <div class="col-span-1">
                                    <label for="" class="font-bold">Personnel Needed</label>
                                    <div>
                                        ${personnelsTable}
                                    </div>
                                </div>
                                <div class="col-span-1">
                                    <label for="" class="font-bold">Materials Used/Needed</label>
                                    <div>
                                       ${materialsTable}
                                    </div>
                                </div>
                            </div>
                            <!-- Service accomplishment/ Closed out -->
                            <div class="grid grid-cols-2 mt-2">
                                <div class="col-span-2 flex flex-col border-2 border-black">
                                    <div class="border-b-2 border-black px-2">
                                        <label for="" class="font-bold">Service Request Accomplishment/Closed Out</label>
                                    </div>
                                    <div class="py-1 px-2">
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="" id="completedon">
                                            <label for="">Complete/Accomplished on</label>
                                            <p class="underline completedon">_________________</p>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="" id="">
                                            <label for="">Pending due to</label>
                                            <p>______________________________________________________________</p>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="" id="closed">
                                            <label for="">Closed because</label>
                                            <p class="underline clremarks">______</p>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="" id="">
                                            <label for="">File another service request once the needed personnel or materials are available
                                                already.</label>
                                        </div>
                                        <div class="flex flex-row gap-1">
                                            <input type="checkbox" name="" id="">
                                            <label for="">Other Remarks</label>
                                            <p>______________________________________________________________</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Signatures -->
                            <div class="grid grid-cols-2 mt-2">
                                <div class="col-span-2 border">
                                    <table class="w-full">
                                        <thead>
                                            <th class="border-2 border-black w-2/6/">Prepare by:</th>
                                            <th class="border-2 border-black w-1/5">Concurred/Verified by:</th>
                                            <th class="border-2 border-black w-1/5">Reviewed by:</th>
                                            <th class="border-2 border-black w-2/6">Noted by:</th>
                                        </thead>
                                        <tbody>
                                            <tr class="">
                                                <td class="border-2 border-black p-2 w-fit">
                                                <div class="mt-9 border-b-2 border-black text-md font-bold uppercase flex justify-center items-center relative">
                                                        <img src="${personnelSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                        <p class="text-md font-bold text-center uppercase">${button.data(
                                                            "pname"
                                                        )}</p>
                                                    </div>
                                                    <p class="text-center">Name & Signature of the Personnel Asssigned</p>
                                                </td>
                                                <td class="border-2 border-black p-2 relative">
                                                    <div class="mt-9 border-b-2 border-black text-md font-bold uppercase flex justify-center items-center relative">
                                                        <img src="${requesterSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                        <p class="text-md font-bold text-center uppercase">${button.data(
                                                            "name"
                                                        )}</p>
                                                    </div>
                                                    <p class="text-center">Name & Signature of the Requester</p>
                                                </td>
                                                <td class="border-2 border-black p-2">
                                                    <div class="mt-9 border-b-2 border-black text-md font-bold uppercase flex justify-center items-center relative">
                                                        <img src="${gsuheadSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                        <p class="text-md font-bold text-center uppercase">${button.data(
                                                            "gsuhead_name"
                                                        )}</p>
                                                    </div>
                                                    <p class="text-center">General Service Unit Head</p>
                                                </td>
                                                <td class="border-2 border-black p-2">
                                                <div class="mt-9 border-b-2 border-black text-md font-bold uppercase flex justify-center items-center relative">
                                                        <img src="${adminSignature}" alt="Signature Image" class="absolute w-36 h-36 top-0 left-1/2 transform -translate-x-14 -translate-y-24">
                                                        <p class="text-md font-bold text-center uppercase">${button.data(
                                                            "admin_name"
                                                        )}</p>
                                                    </div>
                                                    <p class="text-center">Director for Administrative Service Division</p>
                                                </td>
                                            </tr>
                                            <tr class="">
                                                <td class="border-2 border-black p-2 w-fit">
                                                    <div class="mt-1 px-5">
                                                      <p class="text-center text-nowrap">${button.data(
                                                          "assessmenton"
                                                      )}</p>
                                                        <hr class="border-1 border-black">
                                                    </div>
                                                    <p class="text-center">Date</p>
                                                </td>
                                                <td class="border-2 border-black py-2 w-fit">
                                                    <div class="mt-1 px-5">
                                                        <p class="text-center text-nowrap">${button.data(
                                                            "verified_date"
                                                        )}</p>
                                                        <hr class="border-1 border-black">
                                                    </div>
                                                    <p class="text-center">Date</p>
                                                </td>
                                                <td class="border-2 border-black py-2 w-fit">
                                                    <div class="mt-1 px-5">
                                                        <p class="text-center text-nowrap">${button.data(
                                                            "reviewed_date"
                                                        )}</p>
                                                        <hr class="border-1 border-black">
                                                    </div>
                                                    <p class="text-center">Date</p>
                                                </td>
                                                <td class="border-2 border-black p-2 w-fit">
                                                    <div class="mt-1 px-5">
                                                        <p class="text-center text-nowrap">${button.data(
                                                            "noted_date"
                                                        )}</p>
                                                        <hr class="border-1 border-black">
                                                    </div>
                                                    <p class="text-center">Date</p>
                                                </td>
                                            </tr
                                        </tbody>
                                        <tr
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <!-- other instructions and notes -->
                            <div class="grid grid-cols-4" style="font-size: 9px;">
                                <div class="col-span-3">
                                    <p>*Provide a copy of this FORM to the Administrative Service Division once the request is
                                        completed/accomplished for monitoring purposes.</p>
                                    <p>*Attached the photographs/pictures of the output/outcome of the request 'before and after pahase' and
                                        capstions.</p>
                                    <p>*Client Satisfaction Survey must be collected and submitted to he Administrative Service Division
                                        once complete or closed.</p>
                                </div>
                                <div class="col-span-1 flex flex-col">
                                    <p>*Ijdrayon15Mar2023</p>
                                    <p>*Printed: ${date} ${time}</p>
                                </div>
                            </div>
                        </div>
                        <footer class="mt-4">
                            <img src="${footerLogo}" width="100%" alt="logo">
                        </footer>
                    </body>
                    <script>
                        $(document).ready(function () {
                            const values = \`${button.data(
                                "selected_services"
                            )}\`;
                            const trimmedValues = values.split('/').map(value => value.trim()).filter(value => value);
                            const service_container = $('#services-list');
                            trimmedValues.forEach(value => {
                                let found = false
                                // Check if there's an existing checkbox with a matching label
                                $('label').each(function () {
                                    if ($(this).text().trim() === value) {
                                        $(this).prev('input[name="services"]').prop('checked', true);
                                        found = true;
                                        return false; // Exit the .each loop
                                    }
                                })
                                // If no matching checkbox is found, create a new one
                                if (!found) {
                                    const newCheckbox = $(\`
                                <div class="flex flex-row gap-1">
                                    <input type="checkbox" checked>
                                    <label>\${value}</label>
                                </div>
                            \`);
                                    newCheckbox.appendTo(service_container); // Append to body or replace with specific container
                                }
                            });
                        
                        if('${button.data("status")}' === 'majorwork'){
                            $('.mjremarks').text('_${button.data(
                                "premarks"
                            )}___');
                            $('#major').prop('checked', true);
                        }else if('${button.data("status")}' === 'closedwork'){
                            $('.clremarks').text('_${button.data(
                                "premarks"
                            )}___');
                            $('#closed').prop('checked', true);
                        }else if('${button.data("status")}' === 'pendingwork'){
                            $('.pendingremarks').text('${button.data(
                                "premarks"
                            )}');
                            const hasSValue1 = $(".personnelneed td:contains('')").length > 0;
                            if(hasSValue1){
                                $('.sklpstart').text('________');
                                $('.sklpend').text('________');
                            }else{
                                $('.sklpstart').text('_${startdate}___');
                                $('.sklpend').text('_${enddate}___');
                                $('#pending01').prop('checked', true);
                                $('#pendinglist01').prop('checked', true);
                            }
                            const hasSValue2 = $(".materialsneed td:contains('')").length > 0;;
                            if(hasSValue2){
                                $('.mstart').text('________');
                                $('.mend').text('________');
                            }else{
                                $('.mstart').text('_${startdate}___');
                                $('.mend').text('_${enddate}___');
                                $('#pending02').prop('checked', true);
                                $('#pendinglist02').prop('checked', true)
                            }
                        }else if('${button.data(
                            "status"
                        )}' === 'completedwork'){
                            $('#workon').prop('checked', true);
                            $('#completedon').prop('checked', true);
                            $('.startworkon').text('_${startdate}___');
                            $('.endworkon').text('_${enddate}___');
                            $('.completedon').text('_${button.data(
                                "completeddate"
                            )}___');
                            $('.pendingremarks').text('${button.data(
                                "premarks"
                            )}');
                        }
                        function printWhenImagesLoaded() {
                              const images = document.querySelectorAll("img");
                              let loadedImages = 0;
                         
                              if (images.length === 0) {
                                  // No images, print immediately
                                  window.print();
                                  return;
                              }
                         
                              images.forEach((img) => {
                                  if (img.complete) {
                                      loadedImages++;
                                  } else {
                                      img.onload = () => {
                                          loadedImages++;
                                          checkAndPrint();
                                      };
                                      img.onerror = () => {
                                          loadedImages++; // Consider errored images as loaded
                                          checkAndPrint();
                                      };
                                  }
                              });

                              function checkAndPrint() {
                                  if (loadedImages === images.length) {
                                      window.print();
                                  }
                              }

                              // If all images were already loaded, print immediately
                              if (loadedImages === images.length) {
                                  window.print();
                              }
                          }

                          printWhenImagesLoaded();
                        });
                    <\/script>
                    </html>
                            `;
                                    fnprint(asdwofcontent);
                                } else {
                                    console.log(
                                        "Error: Unexpected response format"
                                    );
                                }
                            },
                            error: function (xhr, status, error) {
                                console.log(xhr.responseText); // Handle errors if any
                            },
                        });
                    },
                });
                break;
            case "pdocu": //pdocu
                //Personnel Document Form
                $.ajax({
                    url: `/fetch/documentation/image/${button.data(
                        "pra_id"
                    )}/${button.data("personnel_id")}`,
                    method: "GET",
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
                        const docuImages = response.html;
                        const pdocucontent = `
                        <!DOCTYPE html>
                             <html lang="en">

                             <head>
                                 <meta charset="UTF-8">
                                 <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                 <title>_${button.data(
                                     "control_num"
                                 )}_Work Before/After Documentation(${date}/${time})</title>
                                 <!-- Tailwind CSS CDN -->
                                 <script src="https://cdn.tailwindcss.com"></script>
                                 <!-- jQuery CDN -->
                                 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                 <style>
                                     @media print {
                                         @page {
                                             size: legal;
                                             margin: 10px;
                                         }
                                     }
                                 </style>
                             </head>
                                <body class="bg-gray-100">
                                    <h1 class="text-xl font-bold mb-2">Work Before and After Images</h1>
                                       ${docuImages}
                                    <p class="text-xs"><b>Date Printed:</b> ${date}/${time}</p>
                                </body>
                                <script>
                                $(document).ready(function () {
                                function printWhenImagesLoaded() {
                              const images = document.querySelectorAll("img");
                              let loadedImages = 0;
                         
                              if (images.length === 0) {
                                  // No images, print immediately
                                  window.print();
                                  return;
                              }
                         
                              images.forEach((img) => {
                                  if (img.complete) {
                                      loadedImages++;
                                  } else {
                                      img.onload = () => {
                                          loadedImages++;
                                          checkAndPrint();
                                      };
                                      img.onerror = () => {
                                          loadedImages++; // Consider errored images as loaded
                                          checkAndPrint();
                                      };
                                  }
                              });

                              function checkAndPrint() {
                                  if (loadedImages === images.length) {
                                      window.print();
                                  }
                              }

                              // If all images were already loaded, print immediately
                              if (loadedImages === images.length) {
                                  window.print();
                              }
                          }

                          printWhenImagesLoaded();
                          });
                                <\/script>
                             </html> 
                        `;
                        fnprint(pdocucontent);
                    },
                });

                break;
            default:
                showAlert("Select a Print Type", false);
                break;
        }
        function fnprint(content) {
            const printWindow = window.open("", "_blank");
            printWindow.document.write(content);
            printWindow.document.close();
            printWindow.focus();
            printWindow.onafterprint = function () {
                printWindow.close();
            };
        }
    });

    // Delegate click events for all tables
    $(document).on("click", ".view-btn", function (e) {
        e.preventDefault();
        const button = $(this);
        const id = button.data("ara_id");
        modal("#approved-modal", true);
        servicerequestContent(button);
        if (button.closest("#pendingwork-table-display").length > 0) {
            $(".sub-pending-accordion").removeClass("hidden");
            fetchneeds(id, "materials", "#neeedmaterials-approvedtab");
            fetchneeds(
                id,
                "skilledpersonnels",
                "#neeedskilledpersonnel-approvedtab"
            );
        } else {
            $(".sub-pending-accordion").addClass("hidden");
        }
    });

    $(document).on("click", ".resubmit-btn", function () {
        const button = $(this);
        const preselectedData = button.data("selected_services");
        const selectedOptions = preselectedData
            .split("/ ")
            .map((item) => item.trim());

        const $selectEl = $("#service_details"); // Your select element
        const select = window.HSSelect.getInstance($selectEl[0]);

        // Find matching values in the dropdown options
        const matchingValues = $selectEl
            .find("option")
            .filter(function () {
                return selectedOptions.includes($(this).text());
            })
            .map(function () {
                return $(this).val();
            })
            .get();

        // Set the matching values as selected
        select.setValue(matchingValues);

        // Find unmatched options and place them in the textarea
        const unmatchedOptions = selectedOptions.filter(function (option) {
            return !$selectEl.find("option").is(function () {
                return $(this).text() === option;
            });
        });

        const $otherServiceTextArea = $("#other_service");
        if (unmatchedOptions.length > 0) {
            $otherServiceTextArea.val(unmatchedOptions.join(", "));
        } else {
            $otherServiceTextArea.val("");
        }

        // Populate other form fields
        $("#descriptionTextarea").val(button.data("description"));
        $("#locationTextarea").val(button.data("location"));
        $(".request-request-service").removeClass("hidden");
        $(".service-request-details").addClass("hidden");
        modal("#approved-modal", true);
        modal("#disapproved-modal", true);
    });

    $("#close-approved-request-requester").on("click", function () {
        modal("#approved-modal", false);
        $(".request-request-service").addClass("hidden");
        $(".service-request-details").removeClass("hidden");
    });
    //work review status
    const columndefs_wrs = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumn_wrs = [
        { data: "control_num" },
        { data: "assessment_date" },
        { data: "selected_services" },
        {
            data: "status",
            render: function (data) {
                switch (data) {
                    case "completedwork":
                        return `
                        Completed Work
                        `;
                        break;
                    case "pendingwork":
                        return `
                            Pending Work
                            `;
                        break;
                    case "closedwork":
                        return `
                        Closed Work
                        `;
                        break;
                    case "majorwork":
                        return `
                        Major/Repair Work
                        `;
                        break;
                    default:
                        return data;
                        break;
                }
            },
        },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    control_num: row.control_num,
                    requeston: row.requeston,
                    name: row.name,
                    num: row.num,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    //admin assessment
                    ara_id: row.id,
                    assignedon: row.assignedOn,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                    //personnel assessment
                    pra_id: row.pra_id,
                    start_date: row.start_date,
                    end_date: row.end_date,
                    premarks: row.premarks,
                    assessmenton: row.assessment_date,
                    completedDate: row.complete_date,
                    status: row.status,
                });
                return `
                    <div class="flex flex-row gap-2">
                        <button id="view-btn" class="bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="View Button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                              <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                            </svg>
                            View
                        </button>
                        <button id="signed-btn" data-praid="${row.pra_id}" data-contolnum="${row.control_num}" class="bg-green-600 hover:bg-green-700 p-2 rounded-md text-white flex flex-row items-center gap-1" title="Signed Button">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path fill-rule="evenodd" d="M9 1.5H5.625c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5Zm6.61 10.936a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 14.47a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                              <path d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                            </svg>
                            Sign
                        </button>
                    </div>
                    `;
            },
        },
    ];
    ajaxWithDataTable(
        "#verified-request",
        "/work-review-status/verified",
        columndefs_wrs,
        tablecolumn_wrs
    );
    ajaxWithDataTable(
        "#reviewed-request",
        "/work-review-status/reviewed",
        columndefs_wrs,
        tablecolumn_wrs
    );
    ajaxWithDataTable(
        "#noted-request",
        "/work-review-status/noted",
        columndefs_wrs,
        tablecolumn_wrs
    );
    $("#verified-request, #reviewed-request, #noted-request").on(
        "click",
        "#signed-btn",
        function (e) {
            e.preventDefault();
            var pra_id = $(this).data("praid");
            var control_num = $(this).data("contolnum");

            var formData = new FormData();
            formData.append("_method", "PUT");
            formData.append("_token", csrf_token());
            formData.append("pra_id", pra_id);
            if ($(this).closest("#verified-request").length) {
                formData.append("signed_type", "verified");
                Swal.fire({
                    title: "Please fill out our client satisfaction form, and it will automatically sign the service request.",
                    html: '<div class="bg-red-100 text-red-600 p-2 rounded-md"><b>NOTE:</b> Close the tab after submitting the form.</div>',
                    icon: "warning",
                    customClass: customclass,
                    showCancelButton: true,
                    confirmButtonText: "Go to Form",
                    cancelButtonText: "Cancel",
                    allowOutsideClick: false, // Prevents clicking outside the modal
                    allowEscapeKey: false, // Prevents pressing the Escape key
                    allowEnterKey: false, // Prevents pressing the Enter key
                }).then((result) => {
                    if (result.isConfirmed) {
                        let formWindow = window.open(
                            "https://docs.google.com/forms/d/e/1FAIpQLSct44Weo1ea8Zj0m7gxb-ByQ6YWoah8FCS9t7Rk6Ey4nodhXg/viewform",
                            "_blank"
                        );
                        // Disable interactions on the main page
                        document.body.style.pointerEvents = "none";
                        // Check if the form window is closed before re-enabling interactions
                        let checkWindow = setInterval(() => {
                            if (formWindow.closed) {
                                clearInterval(checkWindow);
                                document.body.style.pointerEvents = "auto"; // Re-enable interactions

                                Swal.fire({
                                    title: "Thank you!",
                                    text: "You have completed the form.",
                                    icon: "success",
                                    confirmButtonText: "OKAY",
                                    customClass: {
                                        confirmButton:
                                            "text-white bg-green-600 hover:bg-green-700 px-4 py-2 rounded-md",
                                    },
                                });
                                _ajax(
                                    "/work-review-status/update",
                                    formData,
                                    customclass,
                                    function (response) {
                                        console.log(
                                            "Success! Data received:",
                                            response
                                        );
                                    },
                                    function (xhr, status, error) {
                                        console.error("Error details:", error);
                                        $("#errorLog").text(xhr.responseText);
                                    },
                                    "#verified-request"
                                );
                            }
                        }, 100);
                    }
                });
            } else if ($(this).closest("#reviewed-request").length) {
                formData.append("signed_type", "reviewed");
                submitForm();
            } else if ($(this).closest("#noted-request").length) {
                formData.append("signed_type", "noted");
                submitForm();
            }

            function submitForm() {
                Swal.fire({
                    title: "Confirmation!",
                    text: `Are you sure to signed this form with control num: ${control_num}?`,
                    icon: "warning",
                    customClass: customclass,
                    showCancelButton: true,
                    confirmButtonText: "Yes, Signed it",
                    cancelButtonText: "Cancel",
                }).then((result) => {
                    if (result.isConfirmed) {
                        _ajax(
                            "/work-review-status/update",
                            formData,
                            customclass,
                            function (response) {
                                console.log(
                                    "Success! Data received:",
                                    response
                                );
                            },
                            function (xhr, status, error) {
                                console.error("Error details:", error);
                                $("#errorLog").text(xhr.responseText);
                            },
                            "#reviewed-request, #noted-request"
                        );
                    }
                });
            }
        }
    );

    $("#verified-request, #reviewed-request, #noted-request").on(
        "click",
        "#view-btn",
        function (e) {
            e.preventDefault();
            const button = $(this);
            const status = button.data("status");
            const ara_id = button.data("ara_id");
            const pra_id = button.data("pra_id");
            if (status === "pendingwork") {
                $(".sub-complete-accordion").addClass("hidden");
                $(".sub-pending-accordion").removeClass("hidden");
                fetchneeds(ara_id, "materials", "#neeedmaterials-approvedtab");
                fetchneeds(
                    ara_id,
                    "skilledpersonnels",
                    "#neeedskilledpersonnel-approvedtab"
                );
            } else if (status === "completedwork") {
                $(".sub-pending-accordion ").addClass("hidden");
                $(".sub-complete-accordion").removeClass("hidden");
                withdrawtable("#ipw-withdrawnmaterials", pra_id);
                fetchImages(pra_id);
            } else {
                $(".sub-pending-accordion ").addClass("hidden");
                $(".sub-complete-accordion").addClass("hidden");
            }
            modal("#signed-modal", true);
            servicerequestContent(button);
        }
    );
    $("#close-signed").on("click", function () {
        modal("#signed-modal", false);
    });

    const columndefsdisapproved = [
        {
            targets: [5],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumndisapproved = [
        { data: "control_num" },
        { data: "requeston" },
        { data: "assesson" },
        { data: "name" },
        { data: "remarks" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    service_request_id: row.service_request_id || "",
                    control_num: row.control_num || "",
                    requeston: row.requeston || "",
                    name: row.name || "",
                    num: row.num || "",
                    department: row.department || "",
                    date_need: row.date_need || "",
                    time_need: row.time_need || "",
                    selected_services: row.selected_services || "",
                    description: row.description || "",
                    location: row.location || "",
                    assignedon: row.assesson || "",
                    ara_id: row.id || "",
                    aremarks: row.remarks || "",
                });

                const usertype = $("#user_type").val();
                const viewBTN = (otherBTN, viewdata) => {
                    return `
                        <div class="flex flex-row gap-2 w-full justify-center items-center">
                            ${otherBTN}
                            <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="View Request">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                </svg>
                                View
                            </button>
                        </div>`;
                };

                if (usertype === "requester") {
                    return viewBTN(
                        `
                        <button class="resubmit-btn bg-green-600 hover:bg-green-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="Resubmit Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                            </svg>
                            Resubmit
                        </button>
                        `,
                        viewdata
                    );
                } else if (usertype === "admin") {
                    return viewBTN(
                        `
                        <button class="retrive-btn bg-red-600 hover:bg-red-700 p-2 rounded-md text-white flex flex-row items-center gap-1" ${viewdata} title="Retrive Request">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                              <path d="M11.47 1.72a.75.75 0 0 1 1.06 0l3 3a.75.75 0 0 1-1.06 1.06l-1.72-1.72V7.5h-1.5V4.06L9.53 5.78a.75.75 0 0 1-1.06-1.06l3-3ZM11.25 7.5V15a.75.75 0 0 0 1.5 0V7.5h3.75a3 3 0 0 1 3 3v9a3 3 0 0 1-3 3h-9a3 3 0 0 1-3-3v-9a3 3 0 0 1 3-3h3.75Z" />
                            </svg>
                            Retract
                        </button>
                        `,
                        viewdata
                    );
                } else if (usertype === "staff") {
                    return viewBTN(
                        `
                        
                        `,
                        viewdata
                    );
                }

                // Fallback for undefined usertype
                return "<div>No actions available</div>";
            },
        },
    ];

    ajaxWithDataTable(
        "#disapprovedRequests",
        "/servicereq/data/disapproved",
        columndefsdisapproved,
        tablecolumndisapproved
    );

    $("#disapprovedRequests").on("click", ".view-btn", function (e) {
        e.preventDefault();
        const button = $(this);
        const id = button.data("ara_id");
        modal("#disapproved-modal", true);
        servicerequestContent(button);
    });

    $("#disapprovedRequests").on("click", ".retrive-btn", function (e) {
        e.preventDefault();
        const button = $(this);
        const service_request_id = button.data("service_request_id");
        var control_num = button.data("control_num");
        const formData = new FormData();
        formData.append("service_request_id", service_request_id);
        formData.append("_token", csrf_token());

        Swal.fire({
            title: "Confirmation!",
            text: `Are you sure to retrive this form with control num: ${control_num}?`,
            icon: "warning",
            customClass: customclass,
            showCancelButton: true,
            confirmButtonText: "Yes, Retrive it",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                _ajax(
                    "/disapproved/retrive",
                    formData,
                    customclass,
                    function (response) {
                        console.log("Success! Data received:", response);
                    },
                    function (xhr, status, error) {
                        console.error("Error details:", error);
                        $("#errorLog").text(xhr.responseText);
                    },
                    "#disapprovedRequests"
                );
            }
        });
    });

    $("#close-disapproved-request-requester").on("click", function () {
        modal("#disapproved-modal", false);
        $(".request-request-service").addClass("hidden");
        $(".service-request-details").removeClass("hidden");
    });

    const columndefscomplete = [
        {
            targets: [4],
            orderable: false,
            searchable: false,
        },
    ];
    const tablecolumncomplete = [
        { data: "control_num" },
        { data: "complete_date" },
        { data: "personnel_name" },
        { data: "selected_services" },
        {
            data: null,
            render: function (data, type, row) {
                const viewdata = generateDataAttributes({
                    control_num: row.control_num,
                    requeston: row.requeston,
                    requester_id: row.requester_id,
                    name: row.name,
                    num: row.num,
                    rsignature: row.requester_signature,
                    department: row.department,
                    date_need: row.date_need,
                    time_need: row.time_need,
                    selected_services: row.selected_services,
                    description: row.description,
                    location: row.location,
                    // admin assessment
                    ara_id: row.id,
                    personnel_id: row.personnel_id,
                    assignedon: row.assignedon,
                    personnel_name: row.personnel_name,
                    priority_level: row.priority_level,
                    work_complexity: row.work_complexity,
                    aremarks: row.aremarks,
                    // personnel assessment
                    pra_id: row.pra_id,
                    start_date: row.start_date,
                    end_date: row.end_date,
                    premarks: row.premarks,
                    assessmenton: row.assessment_date,
                    completedDate: row.complete_date,
                    status: row.status,
                    pname: row.personnel_name,
                    psignature: row.personnel_signature,
                    //date signed
                    reviewed_date: row.reviewed_date,
                    noted_date: row.noted_date,
                    verified_date: row.verified_date,
                    //admin name and gsuhead name
                    admin_name: row.admin_name,
                    gsuhead_name: row.gsu_name,
                });

                const usertype = $("#user_type").val();

                const viewBTN = (btnContent = ``, viewdata) => {
                    return `
                        <div class="flex flex-row gap-2 w-full justify-center items-center">
                            ${btnContent}
                            <button class="view-btn bg-blue-600 hover:bg-blue-700 p-2 rounded-md" ${viewdata} title="View Request">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-4 text-white">
                                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                    <path fill-rule="evenodd" d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 0 1 0-1.113ZM17.25 12a5.25 5.25 0 1 1-10.5 0 5.25 5.25 0 0 1 10.5 0Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    `;
                };

                if (usertype === "staff") {
                    if (
                        row.status === "inprogresswork" ||
                        row.reviewed_date === "N/A" ||
                        row.noted_date === "N/A" ||
                        row.verified_date === "N/A"
                    ) {
                        return viewBTN(
                            `<p class="text-gray-400">Printing is Unavailable</p>`,
                            viewdata
                        );
                    } else {
                        return viewBTN(
                            `
                            <div class="flex flex-row gap-2">
                                <select id="printtype" class="text-xs">
                                    <option value="">Select Print Type</option>
                                    <option value="asrf">Request Form</option>
                                    <option value="asdwof">ASD Work Order Form</option>
                                    <option value="pdocu">Personnel's Documentation</option>
                                </select>
                                <button class="printbutton text-white bg-green-600 hover:bg-green-700 p-2 rounded-md" ${viewdata}>Print</button>
                            </div>
                            `,
                            viewdata
                        );
                    }
                } else {
                    return viewBTN(``, viewdata);
                }
            },
        },
    ];

    ajaxWithDataTable(
        "#complete-table-display",
        "/fetch/completework",
        columndefscomplete,
        tablecolumncomplete
    );

    $("#complete-table-display").on("click", ".view-btn", function (e) {
        e.preventDefault();
        const button = $(this);
        const pra_id = button.data("pra_id");
        withdrawtable("#ipw-withdrawnmaterials", pra_id);
        fetchImages(pra_id);
        modal("#complete-modal", true);
        servicerequestContent(button);
    });
    $("#close-complete").on("click", function () {
        modal("#complete-modal", false);
    });
});
