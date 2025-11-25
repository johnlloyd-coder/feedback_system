$(document).ready(function(){
    loadData();

    $(window).on('resize', function() {
        loadData();
    });

    function loadData() {
        if ($.fn.DataTable.isDataTable('#adminview_tbl')) {
            $('#adminview_tbl').DataTable().destroy();
        }

        const enableScroll = $(window).width() <= 900;

        let dataTable = $('#adminview_tbl').DataTable({
            scrollX: enableScroll,
            autoWidth: false,
            responsive: !enableScroll
        });

        $.ajax({
            type: "POST",
            url: 'includes/get.php',
            data: { action: 'getAdminView' },
            dataType: 'json',
            success: function (response) {
                console.log(response.data);
                dataTable.clear();

                if (response.success) {
                    $.each(response.data, function (index, fb) {
                        let sentiment = `<span style="color: orange; font-weight: bold;">Pending</span>`;
                        if (fb.category) {
                            if (fb.category === "Positive") {
                                sentiment = `<span style="color: green; font-weight: bold;">Positive</span>`;
                            } else if (fb.category === "Negative") {
                                sentiment = `<span style="color: red; font-weight: bold;">Negative</span>`;
                            } else {
                                sentiment = `<span style="color: gray; font-weight: bold;">Neutral</span>`;
                            }
                        }

                        let analyzedDate = fb.display_date;

                        let actionButton = `
                            <button class='btn btn-sm btn-danger delete' data-fid='${fb.feedback_id}'>
                                <i class='fa fa-trash'></i>
                            </button>
                        `;

                        dataTable.row.add([
                            fb.office_name,
                            fb.service,
                            fb.feedback_text,
                            sentiment,
                            analyzedDate,
                            actionButton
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

    $("#adminview_tbl").on("click", ".delete", function () {
        let fid = $(this).data("fid");

        Swal.fire({
            title: "Are you sure?",
            text: "This feedback will be deleted permanently!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "includes/get.php",
                    data: { action: "delFeedback", fid: fid },
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            Swal.fire("Deleted!", response.message, "success");
                            loadData();
                        } else {
                            Swal.fire("Error!", response.message, "error");
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire("Error!", error, "error");
                    }
                });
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