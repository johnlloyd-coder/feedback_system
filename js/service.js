$(document).ready(function() {
    loadData();
    
    $(window).on('resize', function() {
        loadData();
        loadCharterData();
    });

    $.ajax({
        url: "includes/get.php",
        type: "POST",
        data: { action: "getSingleOffice" },
        dataType: "json",
        success: function(data) {
            $("#office").empty(); 
            if (!Array.isArray(data)) data = [data];
            
            if (data.length > 0 && data[0].office_id) {
                data.forEach(function(item) {
                    $("#office").append(
                        `<option value="${item.office_id}" selected>${item.office_name}</option>`
                    );
                });
            } else {
                $("#office").append(`<option value="">No Office Found</option>`);
            }
        },
        error: function() {
            console.error("Failed to fetch office data");
            $("#office").append(`<option value="">Error loading office</option>`);
        }
    });

    $("#btnAdd").click(function(){
        $("#btnSave").text("Add Service");
        $("#frmService")[0].reset();
        $("#addModal").modal("show");
    })

    $("#frmService").submit(function(e) {
        e.preventDefault();

        var formData =  $(this).serialize();

        if($("#btnSave").text()=="Add Service") {
        formData += "&action=addService";
        $.ajax({
            type: 'POST',
            url: 'includes/get.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                   Swal.fire ({
                    title: "Success",
                    text: response.message,
                    icon: "success"
                });
                $("#addModal").modal("hide");
                loadData();
                }
                else {
                    Swal.fire ({
                        title: "Error",
                        text: response.message,
                        icon: "error"
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire ({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        })
    }
    else {
        formData += "&action=updService";
            $.ajax({
                type: 'POST',
                url: 'includes/get.php',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        Swal.fire({
                            title: "Success",
                            text: response.message,
                            icon: "success"
                        });
                        $("#addModal").modal("hide");
                        loadData();
                    }
                    else {
                        Swal.fire({
                            title: "Error",
                            text: response.message,
                            icon: "error"
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: "Error",
                        text: error,
                        icon: "error"
                    });
                }
            })
        }
    })

    function loadData() {
        if ($.fn.DataTable.isDataTable('#staffservices_tbl')) {
            $('#staffservices_tbl').DataTable().destroy();
        }

        const enableScroll = $(window).width() <= 900;

        let dataTable = $('#staffservices_tbl').DataTable({
            scrollX: enableScroll,
            autoWidth: false,
            responsive: !enableScroll,
            columnDefs: [
                { targets: 1, visible: false }
            ]
        });

        $.ajax({
            type: "POST",
            url: 'includes/get.php',
            data: { action: 'getServicesForStaff' },
            dataType: 'json',
            success: function (response) {
                console.log(response.data);
                dataTable.clear();

                if (response.success) {
                    $.each(response.data, function (index, service) {
                        dataTable.row.add([
                            service.service,
                            service.is_free,
                            `<button class='btn btn-sm btn-primary edit' data-sid='${service.service_id}'><i class='fa fa-edit'></i></button>
                            <button class='btn btn-sm btn-danger delete' data-sid='${service.service_id}'><i class='fa fa-trash'></i></button>`
                        ]);
                    });
                }

                dataTable.draw();
            },
            error: function (xhr, status, error) {
                console.error("Error:", error);
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }
    
    $("#staffservices_tbl").on("click", ".edit", function () {
        $("#btnSave").text("Save Changes");
        $("#frmService")[0].reset();

        var sid = $(this).data("sid");
        $("#sid").val(sid);

        var currentRow = $(this).closest("tr");
        var data = $('#staffservices_tbl').DataTable().row(currentRow).data();

        var service_name = data[0];
        var is_free = data[1];

        $("#service").val(service_name);
        $("#is_free").val(is_free);

        $("#addModal").modal("show");
    });

    $("#staffservices_tbl").on("click",".delete", function(){
        var sid = $(this).data('sid');
       
        Swal.fire({
            title: "Are you sure?",
            text: "This service will be permanently deleted",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
          }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: 'includes/get.php',
                    data: { sid: sid, "action": "delService"},
                    dataType: 'json',
                    success: function(response) {
                        if(response.success) {
                            Swal.fire ({
                             title: "Success",
                             text: response.message,
                             icon: "success"
                            });
                            loadData();
                         }
                         else {
                             Swal.fire ({
                                 title: "Error",
                                 text: response.message,
                                 icon: "error"
                                });
                         }
                     },
                     error: function(xhr, status, error) {
                         Swal.fire ({
                             title: "Error",
                             text: error,
                             icon: "error"
                        });
                     }
                })
            }
        });
    });

    $(document).on('click', '#btnUploadPDF', function() {
        const office_id = $(this).data('id');
        $('#office_id_pdf').val(office_id);
        $('#uploadModal').modal('show');
    });

    $("#frmUploadPDF").submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        formData.append("action", "uploadPDF");

        $.ajax({
            type: "POST",
            url: "includes/get.php",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(response) {
                if (response.status === "success") {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success"
                    });
                    $("#uploadModal").modal("hide");
                    loadCharterData();
                } else {
                    Swal.fire({
                        title: "Error",
                        text: response.message,
                        icon: "error"
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    });

    loadCharterData();

    function loadCharterData() {
        $.ajax({
            type: "POST",
            url: "includes/get.php",
            data: { action: "getUploadedPDF" },
            dataType: "json",
            success: function (response) {
                let tbody = $("#CC_tbl tbody");
                tbody.empty();

                if (response.status === "success" && response.data.length > 0) {
                    $.each(response.data, function (index, item) {
                        tbody.append(`
                            <tr>
                                <td>${item.file_name}</td>
                                <td>
                                    <a href="${item.file_path}" target="_blank" class="btn btn-sm btn-success">
                                        <i class="fa fa-file-pdf"></i> View / Download
                                    </a>
                                </td>
                            </tr>
                        `);
                    });
                } else {
                    tbody.html(`
                        <tr>
                            <td colspan="2" class="text-center text-muted">No PDF uploaded yet.</td>
                        </tr>
                    `);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error loading PDFs:", error);
                Swal.fire({
                    title: "Error",
                    text: "Failed to load uploaded PDFs.",
                    icon: "error"
                });
            }
        });
    }

    $("#sidebarToggle").click(function () {
        $(".sidebar").toggleClass("show");
    });

    $(document).click(function (e) {
        if (!$(e.target).closest(".sidebar, #sidebarToggle").length) {
            $(".sidebar").removeClass("show");
        }
    });
    
    $("#btnLogout").click(function() {
        Swal.fire({
            title: "Are you sure?",
            text: "This will log you out!",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes"
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "logout.php";
            }
        });
    });
});