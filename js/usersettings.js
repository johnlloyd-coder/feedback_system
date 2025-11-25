$(document).ready(function(){

    $.ajax({
        type: "POST",
        url: "includes/get.php",
        data: { action: "getUserInfo" },
        dataType: "json",
        success: function(response) {
            if (response.success) {
                const user = response.data;
                console.log("User Info:", user);

                $("#user_id").val(user.user_id);
                $("#fullname").val(user.fullname);
                $("#office").val(user.office);
                $("#role").val(user.role);
                $("#contact_no").val(user.contact_no);
                $("#username").val(user.username);
            } else {
                Swal.fire("Error", response.message, "error");
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            Swal.fire("Error", "Failed to fetch user data.", "error");
        }
    });

    $("#userForm").submit(function (e) {
        e.preventDefault();

        const formData = {
            action: "updateUserInfo",
            user_id: $("#user_id").val(),
            fullname: $("#fullname").val(),
            contact_no: $("#contact_no").val(),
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