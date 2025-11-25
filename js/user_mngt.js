$(document).ready(function() {
    loadData();
    
    $(window).on('resize', function() {
        loadData();
    });

    $.ajax({
        url: "includes/get.php",
        type: "GET",
        dataType: "json",
        success: function(data) {
            data.offices.forEach(function(offices) {
                $("#office").append(`<option value="${offices}">${offices}</option>`);
            });
        }
    });

    $("#office").on("change", function() {
        const selectedOffice = $(this).val();
        $("#role").html('<option value="">Select Role</option>');

        if (selectedOffice) {
            $.ajax({
                url: "includes/get.php",
                type: "GET",
                data: { action: "getRoles", office: selectedOffice },
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        response.roles.forEach(function(role) {
                            $("#role").append(`<option value="${role}">${role}</option>`);
                        });
                    }
                }
            });
        }
    });

    $("#btnAdd").click(function(){
        $("#btnSave").text("Add User");
        $("#frmUser")[0].reset();
        $("#addModal").modal("show");
    })

    $("#frmUser").submit(function(e) {
        e.preventDefault();

        var formData =  $(this).serialize();

        if($("#btnSave").text()=="Add User") {
        formData += "&action=addUser";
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
        formData += "&action=updUser";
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
        if ($.fn.DataTable.isDataTable('#tbl_info')) {
            $('#tbl_info').DataTable().destroy();
        }

        const enableScroll = $(window).width() <= 900;
        
        let dataTable = $('#tbl_info').DataTable({
            scrollX: enableScroll,
            autoWidth: false,
            responsive: !enableScroll,
            columnDefs: [
                { targets: 5, visible: false }
            ]
        });
        
        $.ajax({
            type: "POST",
            url: 'includes/get.php',
            data: { action: 'getUser' },
            dataType: 'json',
            success: function(response) {
                console.log(response.data);
                dataTable.clear();
               
                $.each(response.data, function(index, user) {
                    dataTable.row.add([
                        user.fullname,
                        user.office,
                        user.role,
                        user.contact_no,
                        user.username,
                        user.password,
                        `<button class='btn btn-sm btn-primary edit' data-uid='${user.user_id}'><i class='fa fa-edit'></i></button>
                        <button class='btn btn-sm btn-danger delete' data-uid='${user.user_id}'><i class='fa fa-trash'></i></button>`
                    ]);
                });
                dataTable.draw();
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    $("#tbl_info").on("click", ".edit", function() {
        $("#btnSave").text("Save Changes");
        $("#frmUser")[0].reset();

        var uid = $(this).data("uid");
        $("#uid").val(uid);

        var table = $('#tbl_info').DataTable();
        var rowData = table.row($(this).closest("tr")).data();

        $("#fname").val(rowData[0]);
        $("#office").val(rowData[1]);
        $("#role").val(rowData[2]);
        $("#contactno").val(rowData[3]);
        $("#uname").val(rowData[4]);
        $("#pass").val("");

        $.ajax({
            url: "includes/get.php",
            type: "GET",
            data: { action: "getRoles", office: rowData[1] },
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    $("#role").html('<option value="">Select Role</option>');
                    response.roles.forEach(function(r) {
                        $("#role").append(
                            `<option value="${r}">${r}</option>`
                        );
                    });
                    $("#role").val(rowData[2]);
                }
            }
        });

        $("#addModal").modal("show");
    });

    $("#tbl_info").on("click",".delete", function(){
        var uid = $(this).data('uid');
       
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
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
                    data: { uid: uid, "action": "delUser"},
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
