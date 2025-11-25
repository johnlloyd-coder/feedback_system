$(document).ready(function() {
    $("#frmDataSet").submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();
        formData += "&action=addDataSet";

        $.ajax({
            type: "POST",
            url: "includes/model_training.php",
            data: formData,
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        title: "Success",
                        text: response.message,
                        icon: "success"
                    });

                    $("#frmDataSet")[0].reset();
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
                    title: "Request Failed",
                    text: "Something went wrong: " + error,
                    icon: "error"
                });
            }
        });
    });

    $("#btnServer").click(function () {
        Swal.fire({
            title: "Start Node.js Server?",
            text: "This will start the Node.js server on port 3000.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, start it"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Starting...",
                    text: "Please wait while the server starts.",
                    icon: "info",
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: "includes/model_training.php",
                    type: "POST",
                    data: { action: "startServer" },
                    dataType: "json",
                    success: function (response) {
                        Swal.close();
                        Swal.fire({
                            title: "Server Status",
                            text: response.message,
                            icon: response.success ? "success" : "error"
                        });
                    },
                    error: function () {
                        Swal.close();
                        Swal.fire({
                            title: "Connection Error",
                            text: "Failed to start Node.js server.",
                            icon: "error"
                        });
                    }
                });
            }
        });
    });

    $("#btnTrain").click(function () {
        Swal.fire({
            title: "Start Model Training?",
            text: "This will start the Node.js server (if not running) and train the model.",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, train now"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Training...",
                    text: "Please wait while the model is being trained.",
                    icon: "info",
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    },
                });
                $.ajax({
                    url: "includes/model_training.php",
                    type: "POST",
                    data: { action: "startAndTrain" },
                    dataType: "json",
                    success: function (response) {
                    if (response.started) {
                        setTimeout(() => {
                            $.ajax({
                                url: "http://localhost:3000/api/train",
                                type: "POST",
                                success: function (res) {
                                Swal.fire({
                                    title: "Training Complete!",
                                    text: res.message,
                                    icon: "success"
                                });
                                },
                                error: function () {
                                Swal.fire({
                                    title: "Connection Error",
                                    text: "Failed to connect to Node.js API. Make sure Node server started.",
                                    icon: "error"
                                });
                                }
                            });
                        }, 5000);
                    } else {
                        Swal.fire({
                            title: "Failed to Start",
                            text: "Could not start Node.js server.",
                            icon: "error"
                        });
                    }
                    }
                });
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