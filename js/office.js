$(document).ready(function() {
    loadData();
    
    $(window).on('resize', function() {
        const table = $('#office_tbl').DataTable();
        table.columns.adjust();
    });

    $("#btnAdd").click(function(){
        $("#btnSave").text("Add Office");
        $("#frmOffice")[0].reset();
        $("#addModal").modal("show");
        $("#previewDisplay").text("Display Name Here");
        $("#previewSub").text("Sub Name Here");
    })

    const headInput = document.getElementById("dis_name");
    const subInput = document.getElementById("sub_name");
    const offInput = document.getElementById("off_name");

    const previewDisplay = document.getElementById("previewDisplay");
    const previewSub = document.getElementById("previewSub");

    function updatePreview() {
        previewDisplay.textContent = headInput.value || "Display Name Here";
        previewSub.textContent = subInput.value || "Sub Name Here";
    }

    if (headInput && subInput && offInput) {
        headInput.addEventListener("input", updatePreview);
        subInput.addEventListener("input", updatePreview);
        offInput.addEventListener("input", updatePreview);
    }


    $("#frmOffice").submit(function(e) {
        e.preventDefault();

        var formData =  $(this).serialize();

        if($("#btnSave").text()=="Add Office") {
        formData += "&action=addOffice";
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
        formData += "&action=updOffice";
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
        if ($.fn.DataTable.isDataTable('#office_tbl')) {
            $('#office_tbl').DataTable().destroy();
        }

        const enableScroll = $(window).width() <= 900;

        let dataTable = $('#office_tbl').DataTable({
            scrollX: enableScroll,
            autoWidth: false,
            responsive: !enableScroll,
            columnDefs: [
                { targets: 1, visible: false },
                { targets: 2, visible: false }
            ]
        });

        $.ajax({
            type: "POST",
            url: 'includes/get.php',
            data: { action: 'getOffices' },
            dataType: 'json',
            success: function (response) {
                console.log(response.data);
                dataTable.clear();

                if (response.success) {
                    $.each(response.data, function (index, office) {
                        dataTable.row.add([
                            office.office_name,
                            office.display_name,
                            office.sub_name,
                            `<button class='btn btn-sm btn-primary edit' data-oid='${office.office_id}'><i class='fa fa-edit'></i></button>
                            <button class='btn btn-sm btn-danger delete' data-oid='${office.office_id}'><i class='fa fa-trash'></i></button>`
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
    
    $("#office_tbl").on("click", ".edit", function () {
        $("#btnSave").text("Save Changes");
        $("#frmOffice")[0].reset();

        var oid = $(this).data("oid");
        $("#oid").val(oid);

        var currentRow = $(this).closest("tr");
        var data = $('#office_tbl').DataTable().row(currentRow).data();

        var office_name = data[0];
        var display_name = data[1];
        var sub_name = data[2];

        $("#off_name").val(office_name);
        $("#dis_name").val(display_name);
        $("#sub_name").val(sub_name);
        
        updatePreview();

        $("#previewDisplay").text(display_name || "Display Name Here");
        $("#previewSub").text(sub_name || "Sub Name Here");

        $("#addModal").modal("show");
    });

    $("#office_tbl").on("click",".delete", function(){
        var oid = $(this).data('oid');
       
        Swal.fire({
            title: "Are you sure?",
            text: "This office will be permanently deleted",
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
                    data: { oid: oid, "action": "delOffice"},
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