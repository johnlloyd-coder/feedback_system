$(document).ready(function() {
    loadData();

    $(window).on('resize', function() {
        loadData();
    });

    function loadData() {
        if ($.fn.DataTable.isDataTable('#staffsentiment_tbl')) {
            $('#staffsentiment_tbl').DataTable().destroy();
        }

        const enableScroll = $(window).width() <= 900;

        let dataTable = $('#staffsentiment_tbl').DataTable({
            scrollX: enableScroll,
            autoWidth: false,
            responsive: !enableScroll
        });

        $.ajax({
            type: "POST",
            url: 'includes/get.php',
            data: { action: 'getSentimentForStaff' },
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

                        dataTable.row.add([
                            fb.service,
                            fb.feedback_text,
                            sentiment,
                            analyzedDate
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