$(document).ready(function() {
    $.ajax({
        url: "includes/get.php",
        type: "GET",
        dataType: "json",
        success: function(data) {
            data.categories.forEach(function(categories) {
                $("#category").append(`<option value="${categories.toLowerCase()}">${categories}</option>`);
            });

            data.offices.forEach(function(offices) {
                $("#office").append(`<option value="${offices.toLowerCase()}">${offices}</option>`);
            });
        }
    });

    $(".filters select, .filters input[type='date']").on("change", function() {
        let category = $("#category").val()?.trim().toLowerCase();
        let office = $("#office").val()?.trim().toLowerCase();
        let date = $(".filters input[type='date']").val();

        $(".feedback-card").each(function() {
            let fbCategory = ($(this).data("category") || "").trim().toLowerCase();
            let fbOffice = ($(this).data("office") || "").trim().toLowerCase();
            let fbDate = $(this).data("date");

            let show = true;

            if (category && category !== "all feedback" && category !== fbCategory) {
                show = false;
            }
            if (office && office !== "all offices" && fbOffice !== office) {
                show = false;
            }
            if (date && fbDate !== date) {
                show = false;
            }

            $(this).parent().toggleClass("d-none", !show);
        });
    });

    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    const day = String(today.getDate()).padStart(2, '0');
    const todayStr = `${year}-${month}-${day}`;

    document.getElementById('date').setAttribute('max', todayStr);
});
