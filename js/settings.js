$(document).ready(function(){

    $.ajax({
        type: "POST",
        url: "includes/get.php",
        data: { action: "getAdminInfo" },
        dataType: "json",
        success: function(response) {
            if (response.success) {
                const admin = response.data;
                console.log("Admin Info:", admin);

                $("#admin_id").val(admin.admin_id);
                $("#fullname").val(admin.fullname);
                $("#role").val(admin.role);
                $("#username").val(admin.username);
            } else {
                Swal.fire("Error", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            Swal.fire("Error", "Failed to fetch admin data.", "error");
        }
    });

    $("#adminForm").submit(function (e) {
        e.preventDefault();

        const formData = {
            action: "updateAdminInfo",
            admin_id: $("#admin_id").val(),
            fullname: $("#fullname").val(),
            username: $("#username").val(),
            old_password: $("#old_password").val(),
            new_password: $("#new_password").val(),
            confirm_password: $("#confirm_password").val()
        };

        $.ajax({
            type: "POST",
            url: "includes/get.php",
            data: formData,
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    Swal.fire("Success", response.message, "success");
                    $("#old_password, #new_password, #confirm_password").val("");
                } else {
                    Swal.fire("Error", response.message, "error");
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error:", error);
                Swal.fire("Error", "Something went wrong while saving.", "error");
            }
        });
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

$(document).ready(function() {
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