document.getElementById("downloadPdf").addEventListener("click", async () => {
    const { jsPDF } = window.jspdf;
    const report = document.getElementById("reportContent");

    const pdf = new jsPDF("p", "mm", "a4");
    const pageWidth = pdf.internal.pageSize.getWidth();
    const pageHeight = pdf.internal.pageSize.getHeight();
    const margin = 10;

    const leftLogoUrl = "images/sunn.png";
    const rightLogoUrl = "images/rad.png";

    const leftLogo = new Image();
    const rightLogo = new Image();
    leftLogo.src = leftLogoUrl;
    rightLogo.src = rightLogoUrl;

    let imagesLoaded = 0;
    const handleImageLoad = async () => {
        imagesLoaded++;
        if (imagesLoaded < 2) return;

        // clone and prepare
        const clone = report.cloneNode(true);
        clone.style.width = "1280px"; // Force fixed width for consistent capture
        clone.style.maxWidth = "1280px";
        clone.style.transform = "scale(1)";
        clone.style.transformOrigin = "top left";
        clone.style.position = "absolute";
        clone.style.left = "-9999px";
        clone.style.top = "0";
        clone.style.background = "white";
        clone.style.zoom = "1";
        document.body.appendChild(clone);

        // replace real canvases with static images for proper rendering
        const originalCanvases = report.querySelectorAll("canvas");
        const clonedCanvases = clone.querySelectorAll("canvas");
        originalCanvases.forEach((origCanvas, i) => {
            const clonedCanvas = clonedCanvases[i];
            if (origCanvas && clonedCanvas) {
                const image = document.createElement("img");
                image.src = origCanvas.toDataURL("image/png");
                image.style.width = origCanvas.style.width || "100%";
                image.style.height = origCanvas.style.height || "auto";
                clonedCanvas.parentNode.replaceChild(image, clonedCanvas);
            }
        });

        // wait for layout to settle
        window.dispatchEvent(new Event("resize"));
        await new Promise(r => setTimeout(r, 300));

        // === MOBILE/DESKTOP CONSISTENCY FIX ===
        // Normalize rendering scale
        const deviceScale = window.devicePixelRatio > 2 ? 2 : window.devicePixelRatio;

        // Capture the clone as an image
        const canvas = await html2canvas(clone, {
            scale: deviceScale,
            useCORS: true,
            windowWidth: 1280,
            windowHeight: clone.scrollHeight,
            scrollX: 0,
            scrollY: 0,
            backgroundColor: "#fff"
        });

        // Clean up DOM
        document.body.removeChild(clone);

        // === UNIT CONVERSIONS ===
        const imgWidth = pageWidth - margin * 2; // mm
        const pxPerMm = canvas.width / imgWidth;
        const canvasTotalPx = canvas.height;

        const headerHeight = 55;
        const footerHeight = 50;
        const usableHeightMm = pageHeight - headerHeight - footerHeight;
        const usableHeightPx = usableHeightMm * pxPerMm;

        // === MEASURE SECTIONS TO AVOID CUTS ===
        const measureClone = report.cloneNode(true);
        measureClone.style.width = "1280px";
        measureClone.style.position = "absolute";
        measureClone.style.left = "-9999px";
        document.body.appendChild(measureClone);
        const sections = Array.from(measureClone.querySelectorAll(".chart-section, .card"));
        const scaleForBounds = canvas.height / measureClone.scrollHeight;
        const sectionBounds = sections.map(el => {
            const rect = el.getBoundingClientRect();
            const cloneRect = measureClone.getBoundingClientRect();
            return {
                topPx: Math.floor((rect.top - cloneRect.top) * scaleForBounds),
                bottomPx: Math.floor((rect.bottom - cloneRect.top) * scaleForBounds)
            };
        });
        document.body.removeChild(measureClone);

        // === HEADER ===
        const drawHeader = () => {
            const leftLogoWidth = 25;
            const leftLogoHeight = 30;
            const leftLogoX = margin + 8;
            const logoY = 10;

            const rightLogoWidth = 40;
            const rightLogoHeight = 30;
            const rightLogoX = pageWidth - rightLogoWidth - margin - 2;

            pdf.addImage(leftLogo, "PNG", leftLogoX, logoY, leftLogoWidth, leftLogoHeight);
            pdf.addImage(rightLogo, "PNG", rightLogoX, logoY, rightLogoWidth, rightLogoHeight);

            pdf.setFont("helvetica", "normal");
            pdf.setTextColor(0, 0, 0);
            pdf.setFontSize(10.5);
            pdf.text("Republic of the Philippines", pageWidth / 2, logoY + 7, { align: "center" });

            pdf.setFont("helvetica", "bold");
            pdf.setTextColor(255, 184, 28);
            pdf.setFontSize(16);
            pdf.text("STATE UNIVERSITY OF NORTHERN NEGROS", pageWidth / 2, logoY + 14, { align: "center" });

            pdf.setTextColor(0, 51, 102);
            pdf.setFontSize(14.5);
            pdf.text("RESEARCH AND DEVELOPMENT OFFICE", pageWidth / 2, logoY + 21, { align: "center" });

            pdf.setFont("helvetica", "normal");
            pdf.setTextColor(0, 0, 0);
            pdf.setFontSize(9.5);
            pdf.text("SUNN Old Sagay Campus", pageWidth / 2, logoY + 27, { align: "center" });
            pdf.text("Sagay City, Negros Occidental, Philippines 6122", pageWidth / 2, logoY + 32, { align: "center" });

            pdf.setFont("helvetica", "bold");
            pdf.setTextColor(0, 51, 102);
            pdf.setFontSize(16);
            pdf.text("FEEDBACK REPORTS AND ANALYTICS", pageWidth / 2, logoY + 45, { align: "center" });

            return logoY + 55;
        };

        // === FOOTER ===
        const drawFooter = (pageNumber) => {
            const footerY = pageHeight - 22;
            const marginLeft = margin + 3;
            const centerX = pageWidth / 2;
            const rightEdge = pageWidth - margin - 3;

            pdf.setFont("helvetica", "normal");
            pdf.setFontSize(8);
            pdf.setTextColor(60, 60, 120);
            pdf.text("(034) 703 8802", marginLeft, footerY);
            pdf.text("research@sunn.edu.ph", marginLeft, footerY + 4);
            pdf.text("www.sunn.edu.ph", marginLeft, footerY + 8);

            pdf.setFont("helvetica", "italic");
            pdf.text("THE FUTURE SHINES BRIGHTEST", centerX, footerY - 7, { align: "center" });

            try {
                const logos = new Image();
                logos.src = "images/footer.png";
                pdf.addImage(logos, "PNG", rightEdge - 150, footerY - 4, 150, 13);
            } catch (e) {}

            pdf.setFont("helvetica", "normal");
            pdf.setFontSize(9);
            const now = new Date();
            const footerText = `Page ${pageNumber} | Generated by: ${loggedInUser} | ${now.toLocaleDateString()} ${now.toLocaleTimeString()}`;
            pdf.text(footerText, centerX, pageHeight - 5, { align: "center" });
        };

        // === SLICE + ADD PAGES ===
        let renderedPx = 0;
        let page = 1;
        let contentY = drawHeader();

        while (renderedPx < canvasTotalPx) {
            const remainingPx = canvasTotalPx - renderedPx;
            let slicePx = Math.min(usableHeightPx, remainingPx);
            let sliceBottomPx = renderedPx + slicePx;

            for (const b of sectionBounds) {
                if (b.topPx < sliceBottomPx && b.bottomPx > sliceBottomPx) {
                    slicePx = Math.max(0, b.topPx - renderedPx - Math.floor(3 * pxPerMm));
                    sliceBottomPx = renderedPx + slicePx;
                    break;
                }
            }

            if (slicePx <= Math.floor(5 * pxPerMm)) {
                pdf.addPage();
                page++;
                contentY = drawHeader();
                continue;
            }

            const tmpCanvas = document.createElement("canvas");
            tmpCanvas.width = canvas.width;
            tmpCanvas.height = slicePx;
            const tCtx = tmpCanvas.getContext("2d");
            tCtx.drawImage(canvas, 0, renderedPx, canvas.width, slicePx, 0, 0, canvas.width, slicePx);

            const sliceHeightMm = slicePx / pxPerMm;
            const imgData = tmpCanvas.toDataURL("image/png");

            pdf.addImage(imgData, "PNG", margin, contentY, imgWidth, sliceHeightMm);
            drawFooter(page);

            renderedPx += slicePx;
            if (renderedPx < canvasTotalPx) {
                pdf.addPage();
                page++;
                contentY = drawHeader();
                // contentY = margin;
            }
        }

        pdf.save("Admin_Report.pdf");
    };

    leftLogo.onload = handleImageLoad;
    rightLogo.onload = handleImageLoad;
    leftLogo.onerror = () => alert("Failed to load left logo. Please check: " + leftLogoUrl);
    rightLogo.onerror = () => alert("Failed to load right logo. Please check: " + rightLogoUrl);
});

$(document).ready(function() {
    loadOffices();
    
    $('#officeSelect').on('change', function() {
        const selectedMonth = $('#monthSelect').val();
        const selectedOffice = $(this).val();

        let displayName = selectedOffice === 'All Offices' ? 'All Offices' : selectedOffice;
        $('#officeName').text(displayName);


        getFeedbackCount(selectedOffice, selectedMonth);
        getAverageMean(selectedOffice, selectedMonth);
        getAverageSentiment(selectedOffice, selectedMonth);
        getTotalSentiment(selectedOffice, selectedMonth);
        getData(selectedOffice, selectedMonth);
        getOfficeTrendChart(selectedOffice, selectedMonth);
        getSentimentDistribution(selectedOffice, selectedMonth);
        getClientType(selectedOffice, selectedMonth);
        loadTopSuggestions(selectedOffice, selectedMonth);
        loadServiceReviews(selectedOffice, selectedMonth);
    });

    $('#monthSelect').on('change', function() {
        const selectedOffice= $('#officeSelect').val();
        const selectedMonth = $(this).val();

        getFeedbackCount(selectedOffice, selectedMonth);
        getAverageMean(selectedOffice, selectedMonth);
        getAverageSentiment(selectedOffice, selectedMonth);
        getTotalSentiment(selectedOffice, selectedMonth);
        getData(selectedOffice, selectedMonth);
        getOfficeTrendChart(selectedOffice, selectedMonth);
        getSentimentDistribution(selectedOffice, selectedMonth);
        getClientType(selectedOffice, selectedMonth);
        loadTopSuggestions(selectedOffice, selectedMonth);
        loadServiceReviews(selectedOffice, selectedMonth);
    });
    
    function loadOffices() {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { action: 'getOffices' },
        dataType: 'json',
            success: function(response) {
            const select = $('#officeSelect');
            select.empty();
            select.append('<option value="All Offices" selected>All Offices</option>');

            response.offices.forEach(function(office) {
                select.append(`<option value="${office}">${office}</option>`);
            });

            getFeedbackCount('All Offices');
            getAverageMean('All Offices');
            getAverageSentiment('All Offices');
            getTotalSentiment('All Offices');
            getData('All Offices');
            getOfficeTrendChart('All Offices');
            getSentimentDistribution('All Offices');
            getClientType('All Offices');
            loadTopSuggestions('All Offices');
            loadServiceReviews('All Offices');
            },
            error: function(xhr, status, error) {
            console.error('Error fetching offices:', error);
            }
        });
    }

    function getFeedbackCount(office = 'All Offices', month = 'All Months') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { action: 'getFeedbackCount', office: office, month: month },
        dataType: 'json',
        success: function(response) {
            $('#totalCard').text((response.total ?? 0));
        },
        error: function(xhr, status, error) {
            console.error('Error fetching sentiment totals:', error);
        }
        });
    }

    function getAverageMean(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: "includes/fetch_data.php",
            data: { action: "getAdminAverageMean", office: office, month: month },
            dataType: "json",
            success: function(response) {
                let avgMean = response.avg_mean ?? 0;
                $("#avgMean").text(avgMean.toFixed(2));
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }

    function getAverageSentiment(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: "includes/fetch_data.php",
            data: { action: "getAdminAverageSentiment", office: office, month: month },
            dataType: "json",
            success: function(response) {
                let avgSentiment = response.avg_sentiment ?? 0;
                $("#avgSentiment").text(avgSentiment.toFixed(2));
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }

    function getTotalSentiment(office = 'All Offices', month = 'All Months') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { action: 'getTotalSentiment', office: office, month: month },
        dataType: 'json',
        success: function(response) {
            $('#positiveCard').text((response.Positive ?? 0) + '%');
            $('#neutralCard').text((response.Neutral ?? 0) + '%');
            $('#negativeCard').text((response.Negative ?? 0) + '%');
        },
        error: function(xhr, status, error) {
            console.error('Error fetching sentiment totals:', error);
        }
        });
    }

    function getData(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getOfficeRecords', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                let tableBody = $('#tbl_info tbody');
                tableBody.empty();

                if (!response.data || response.data.length === 0) {
                    tableBody.append(`
                        <tr>
                            <td colspan="5" style="text-align:center;">No feedback available.</td>
                        </tr>
                    `);
                    return;
                }

                $.each(response.data, function(index, office) {
                    let positiveColor = office.positive > 0 ? 'background-color:rgba(76, 175, 80, 0.7);' : '';
                    let negativeColor = office.negative > 0 ? 'background-color:rgba(244, 67, 54, 0.7);' : '';
                    let neutralColor = office.neutral > 0 ? 'background-color:rgba(158, 158, 158, 0.7);' : '';

                    let row = `
                        <tr>
                            <td style="border: 1px solid black;">${office.service}</td>
                            <td style="border: 1px solid black;">${office.total_feedbacks}</td>
                            <td style="border: 1px solid black; ${positiveColor}">${office.positive}</td>
                            <td style="border: 1px solid black; ${negativeColor}">${office.negative}</td>
                            <td style="border: 1px solid black; ${neutralColor}">${office.neutral}</td>
                        </tr>`;
                    tableBody.append(row);
                });
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }

    function loadTopSuggestions(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getOfficeSuggestions', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                let tableBody = $('#tbl_suggestions_info tbody');
                tableBody.empty();

                if (!response.suggestions || response.suggestions.length === 0) {
                    tableBody.append(`
                        <tr>
                            <td colspan="2" style="text-align:center;">No suggestions available.</td>
                        </tr>
                    `);
                    return;
                }

                $.each(response.suggestions, function(index, suggestion) {
                    let row = `
                        <tr>
                            <td style="text-align:left;">${suggestion.service_name}</td>
                            <td style="text-align:left;">${suggestion.suggestion_text}</td>
                        </tr>
                    `;
                    tableBody.append(row);
                });
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }

    function loadServiceReviews(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getAllServiceReviews', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                let tableBody = $('#tbl_rev_info tbody');
                tableBody.empty();

                if (!response.services || response.services.length === 0) {
                    tableBody.append(`
                        <tr>
                            <td colspan="2" style="text-align:center;">No services available.</td>
                        </tr>
                    `);
                    return;
                }

                $.each(response.services, function(index, service) {
                    let row = `
                        <tr>
                            <td style="text-align:left;">${service.service_name}</td>
                            <td style="text-align:left;">${service.total_feedbacks}</td>
                        </tr>
                    `;
                    tableBody.append(row);
                });
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    title: "Error",
                    text: error,
                    icon: "error"
                });
            }
        });
    }

    var ctxTrend = document.getElementById('myOfficeTrendChart').getContext('2d');
    var ctxSentiment = document.getElementById('mySentimentChart').getContext('2d');
    var ctxClientType = document.getElementById('myClientTypeChart').getContext('2d');
    var myOfficeTrendChart, mySentimentChart, myClientTypeChart;

    function getOfficeTrendChart(office = "All Office", month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getOfficeTrend', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                reloadTrendChart(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching monthly trend data:', error);
            }
        });
    }

    function reloadTrendChart(response) {
        if (myOfficeTrendChart) myOfficeTrendChart.destroy();

        myOfficeTrendChart = new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: response.labels,
                datasets: [{
                    label: 'Number of Feedbacks',
                    data: response.data,
                    borderColor: response.borderColor,
                    backgroundColor: response.backgroundColor,
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Counts' },
                    },
                    x: {
                        title: { display: true, text: 'Months' }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                }
            }
        });
    }

    function getSentimentDistribution(office = "All Offices", month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getOfficeSentiment', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                reloadSentimentDistribution(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching sentiment distribution data:', error);
            }
        });
    }

    function reloadSentimentDistribution(response) {
        if (mySentimentChart) mySentimentChart.destroy();

        const labels = ['Positive', 'Negative', 'Neutral'];
        const data = [
            Number(response.Positive) || 0,
            Number(response.Negative) || 0,
            Number(response.Neutral) || 0
        ];

        mySentimentChart = new Chart(ctxSentiment, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sentiment Distribution',
                    data: data,
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.7)',
                        'rgba(244, 67, 54, 0.7)',
                        'rgba(158, 158, 158, 0.7)'
                    ],
                    borderColor: [
                        '#388e3c',
                        '#d32f2f',
                        '#616161'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            boxWidth: 20,
                            padding: 15,
                            font: { size: 12 },
                            color: '#333'
                        }
                    },
                    tooltip: { enabled: true }
                },
            }
        });
    }

    function getClientType(office = 'All Offices', month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getAllClientType', office: office, month: month },
            dataType: 'json',
            success: function(response) {
                reloadClientType(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching client type data:', error);
            }
        });
    }

    function reloadClientType(response) {
        if (myClientTypeChart) myClientTypeChart.destroy();

        myClientTypeChart = new Chart(ctxClientType, {
            type: 'bar',
            data: {
                labels: response.labels,
                datasets: [{
                    label: 'Number of Clients per Type',
                    data: response.data,
                    backgroundColor: [
                        'rgba(33, 150, 243, 0.6)',
                        'rgba(3, 169, 244, 0.6)',
                        'rgba(0, 188, 212, 0.6)'
                    ],
                    borderColor: [
                        '#1976d2',
                        '#0288d1',
                        '#0097a7'
                    ],
                    borderWidth: 1.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: { display: true, text: 'Counts' }
                    },
                    x: {
                        title: { display: true, text: 'Client Type' }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { boxWidth: 20, padding: 10 }
                    },
                    tooltip: { enabled: true }
                }
            }
        });
    }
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