$(document).on("click", ".view-pdf-btn", function () {
    const office_id = $(this).data("office");
    const office_name = $(this).data("office_name");

    $("#pdfModalLabel").text(`${office_name}`);
    $("#pdfViewer").attr("src", "");
    $("#pdfModal").modal("show");

    $.ajax({
        type: "POST",
        url: "includes/get.php",
        data: { action: "getServicePDF", office_id: office_id },
        dataType: "json",
        success: function (response) {
            if (response.status === "success" && response.data.length > 0) {
                const pdf = response.data[0];
                $("#noPdfMessage").remove();
                $("#pdfViewer").show().attr("src", pdf.file_path); 
            } else {
                $("#pdfViewer").hide();
                $("#noPdfMessage").remove();
                $("#pdfModal .modal-body").append(`
                <div id="noPdfMessage" class="p-5 text-center text-muted">
                    No PDF uploaded for this office.
                </div>
                `);
            }
        },
        error: function (xhr, status, error) {
            console.error("Error loading PDF:", error);
            $("#pdfViewer").replaceWith(`
                <div class="p-5 text-center text-danger">
                Failed to load PDF.
                </div>
            `);
        }
    });
});

$(document).on('click', '.view-services-btn', function() {
    const office_id = $(this).data('office');
    const office_name = $(this).data('office_name');

    $('#serviceModalLabel').text(office_name);

    $.ajax({
        url: 'includes/get.php',
        type: 'POST',
        data: { action: 'getServicesByOffice', office_id: office_id },
        dataType: 'json',
        success: function(response) {
            const tbody = $('#services_tbl tbody');
            tbody.empty();

            if (response.success && response.data.length > 0) {
                response.data.forEach(service => {
                    tbody.append(`<tr><td>${service.service_name}</td></tr>`);
                });
                $('#serviceModal').modal('show');
            } else {
                Swal.fire({
                    icon: 'info',
                    title: 'No Services Found',
                    text: response.message || 'No available services for this office.'
                });
            }
        },
        error: function(xhr, status, error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to load services.'
            });
        }
    });
});

$(document).on("click", ".form-btn", function() {
    const officeName = $(this).data("office");
    const officeId = $(this).data("officeid");
    const modalTitle = document.getElementById("formTitle");
    const officeInput = document.getElementById("office_name");
    const officeIdInput =  document.getElementById("office_id");
    const serviceSelect = document.getElementById("service");

    document.getElementById("frmForm").reset();

    modalTitle.textContent = officeName;
    officeInput.value = officeName;
    officeIdInput.value = officeId;

    serviceSelect.innerHTML = '<option value="">Select Service</option>';

    $.ajax({
        url: "includes/get.php",
        type: "POST",
        data: { office_id: officeId },
        dataType: "json",
        success: function(services) {
            serviceSelect.innerHTML = '<option value="">Select Service</option>';
            if (services.length > 0) {
                services.forEach(s => {
                    const opt = document.createElement("option");
                    opt.value = s.service_id;
                    opt.textContent = s.service_name;
                    opt.dataset.free = s.is_free ? "true" : "false";
                    serviceSelect.appendChild(opt);
                });
            } else {
                const opt = document.createElement("option");
                opt.textContent = "No services available";
                opt.disabled = true;
                serviceSelect.appendChild(opt);
            }

            serviceSelect.addEventListener("change", function() {
                const selectedOption = this.options[this.selectedIndex];
                const isFree = selectedOption.dataset.free === "true";

                const sqd5Radios = document.querySelectorAll('input[name="responses[SQD5]"]');
                const sqd5NA = document.getElementById("SQD5NA");

                sqd5Radios.forEach(r => {
                    r.disabled = false;
                    r.checked = false;
                });

                if (isFree) {
                    sqd5NA.checked = true;
                    sqd5Radios.forEach(r => {
                        if (r !== sqd5NA) r.disabled = true;
                    });
                }
            });
        },
        error: function(xhr, status, error) {
            console.error("Error loading services:", error);
        }
    });

    const cc1q1 = document.getElementById("CC1Q1");
    const cc1q2 = document.getElementById("CC1Q2");
    const cc1q3 = document.getElementById("CC1Q3");
    const cc1q4 = document.getElementById("CC1Q4");

    const CC2Options = document.querySelectorAll('input[name^="responses[CC2]"]');
    const CC3Options = document.querySelectorAll('input[name^="responses[CC3]"]');
    
    const cc2q5 = document.getElementById("CC2Q5");
    const cc3q4 = document.getElementById("CC3Q4");

    function updateNAState() {
        if (cc1q4.checked) {
            cc2q5.checked = true;
            cc3q4.checked = true;

            CC2Options.forEach(opt => {
                if (opt !== cc2q5) opt.disabled = true;
            });
            CC3Options.forEach(opt => {
                if (opt !== cc3q4) opt.disabled = true;
            });
        } else {
            CC2Options.forEach(opt => opt.disabled = false);
            CC3Options.forEach(opt => opt.disabled = false);

            cc2q5.checked = false;
            cc3q4.checked = false;
        }
    }
    
    [cc1q1, cc1q2, cc1q3, cc1q4].forEach(el => {
        el.addEventListener("change", updateNAState);
    });

    const checkAll = document.getElementById('checkAllAgree');

    checkAll.addEventListener('change', function() {
        const radios = document.querySelectorAll('input[type="radio"]');
        const sqd5NA = document.getElementById("SQD5NA");

        radios.forEach(radio => {
            if (radio.value === "Agree") {
                if (!(radio.name === "responses[SQD5]" && sqd5NA.checked)) {
                    radio.checked = checkAll.checked;
                }
            }
        });
    });
});

$("#frmForm").submit(function(e) {
    e.preventDefault();

    var formData = $(this).serialize();
    formData += "&action=addFeedback";

    Swal.fire({
        title: "Processing",
        text: "Sending Feedback, please wait...",
        icon: "info",
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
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

                $("#showFORM").modal("hide");

                $("#frmForm")[0].reset();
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
    });
});

$(document).on("click", ".feedback-btn", function() {
    const officeName = $(this).data("office_name");
    const officeId = $(this).data("office");
    const modal = $("#showFeedback");

    modal.find("#feedbackTitle").text(officeName);
    modal.find("#fb_office_name").val(officeName);
    modal.find("#fb_office_id").val(officeId);

    const serviceSelect = modal.find("#fb_service");
    serviceSelect.html('<option value="">Select Service</option>');

    $.ajax({
        url: "includes/get.php",
        type: "POST",
        data: { office_id: officeId },
        dataType: "json",
        success: function(services) {
            serviceSelect.html('<option value="">Select Service</option>');
            if (services.length > 0) {
                services.forEach(service => {
                    serviceSelect.append(`<option value="${service.service_id}">${service.service_name}</option>`);
                });
            } else {
                serviceSelect.html('<option value="">No services available</option>');
            }
        },
        error: function() {
            serviceSelect.html('<option value="">Failed to load services</option>');
        }
    });
});

$("#frmFeedback").submit(function(e) {
    e.preventDefault();

    var formData = $(this).serialize();
    formData += "&action=addStudentFeedback";

    Swal.fire({
        title: "Processing",
        text: "Submitting your feedback, please wait...",
        icon: "info",
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        type: 'POST',
        url: 'includes/get.php',
        data: formData,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    title: "Thank You!",
                    text: response.message,
                    icon: "success"
                });

                $("#showFeedback").modal("hide");

                $("#frmFeedback")[0].reset();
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
                text: "An unexpected error occurred: " + error,
                icon: "error"
            });
        }
    });
});
