const container = document.getElementById("container");
const adminBtn = document.getElementById("login-admin");
const staffBtn = document.getElementById("login-staff");

adminBtn.addEventListener("click", () => {
container.classList.add("active");
});

staffBtn.addEventListener("click", () => {
container.classList.remove("active");
});

document.addEventListener("DOMContentLoaded", function () {
    const hour = new Date().getHours();
    const adminGreeting = document.querySelector(".toggle-left h1");
    const staffGreeting = document.querySelector(".toggle-right h1");

    let greeting = "Bright Morning";

    if (hour >= 12 && hour < 18) {
        greeting = "Bright Afternoon";
    } else if (hour >= 18 || hour < 4) {
        greeting = "Bright Evening";
    }

    if (adminGreeting) adminGreeting.textContent = `${greeting}, Admin!`;
    if (staffGreeting) staffGreeting.textContent = `${greeting}, Staff!`;
});

$(document).ready(function(){
    $("#adminLogin").submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        formData += "&action=loginAdmin";

        $.ajax({
            type: 'POST',
            url: 'includes/in_out.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success"
                    });
                    window.location.href = "admin.php";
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
        $("#adminLogin")[0].reset();
    })

    $("#staffLogin").submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        formData += "&action=loginStaff";

        $.ajax({
            type: 'POST',
            url: 'includes/in_out.php',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success"
                    });
                    window.location.href = "staff.php";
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
        $("#staffLogin")[0].reset();
    })
})

