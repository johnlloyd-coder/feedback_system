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

        pdf.save("Staff_Report.pdf");
    };

    leftLogo.onload = handleImageLoad;
    rightLogo.onload = handleImageLoad;
    leftLogo.onerror = () => alert("Failed to load left logo. Please check: " + leftLogoUrl);
    rightLogo.onerror = () => alert("Failed to load right logo. Please check: " + rightLogoUrl);
});

$(document).ready(function() {
    loadServices();

    $('#serviceSelect').on('change', function() {
        const selectedMonth = $('#monthSelect').val();
        const selectedService = $(this).val();
        
        getStaffSentiment(selectedService, selectedMonth);
        getCountPerService(selectedService, selectedMonth);
        getData(selectedService, selectedMonth);
        getAverageSentiment(selectedService, selectedMonth);
        getTrendChart(selectedService, selectedMonth);
        getSentimentDistribution(selectedService, selectedMonth);
        getClientType(selectedService, selectedMonth);
        loadSQDResponses(selectedService, selectedMonth);
        loadTopSuggestions(selectedService, selectedMonth);
    });

    $('#monthSelect').on('change', function() {
        const selectedService = $('#serviceSelect').val();
        const selectedMonth = $(this).val();

        getCountPerService(selectedService, selectedMonth);
        getAverageSentiment(selectedService, selectedMonth);
        getStaffSentiment(selectedService, selectedMonth);
        getData(selectedService, selectedMonth);
        getTrendChart(selectedService, selectedMonth);
        getSentimentDistribution(selectedService, selectedMonth);
        getClientType(selectedService, selectedMonth);
        loadSQDResponses(selectedService, selectedMonth);
        loadTopSuggestions(selectedService, selectedMonth);
        loadServiceReviews(selectedMonth);
    });

    function loadServices() {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getServices' },
            dataType: 'json',
            success: function(response) {
                const services = response.services;
                const select = $('#serviceSelect');
                

                select.empty();
                select.append('<option value="All Services" selected>All Services</option>');

                services.forEach(function(service) {
                    select.append(`<option value="${service}">${service}</option>`);
                });
                
                getCountPerService('All Services');
                getAverageSentiment('All Services');
                getStaffSentiment('All Services');
                getData('All Services');
                getTrendChart('All Services');
                getSentimentDistribution('All Services');
                getClientType('All Services');
                loadSQDResponses('All Services');
                loadTopSuggestions('All Services');
                loadServiceReviews('All Months');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching services:', error);
            }
        });
    }

    function getCountPerService(service = 'All Services', month = 'All Months') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { action: 'getCountPerService', service: service, month: month },
        dataType: 'json',
        success: function(response) {
            $('#totalCard').text((response.total ?? 0));
        },
        error: function(xhr, status, error) {
            console.error('Error fetching sentiment totals:', error);
        }
        });
    }

    function getAverageSentiment(service = 'All Services', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: "includes/fetch_data.php",
            data: { action: "getAverageSentiment", service: service, month: month },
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

    function getStaffSentiment(service = 'All Services', month = 'All Months') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { action: 'getStaffSentiment', service: service, month: month },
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

    function getData(service = 'All Services', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getServiceRecords', service: service, month: month },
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

                $.each(response.data, function(index, service) {
                    let positiveColor = service.positive > 0 ? 'background-color:rgba(76, 175, 80, 0.7);' : '';
                    let negativeColor = service.negative > 0 ? 'background-color:rgba(244, 67, 54, 0.7);' : '';
                    let neutralColor = service.neutral > 0 ? 'background-color:rgba(158, 158, 158, 0.7);' : '';
                    
                    let row = `
                        <tr>
                            <td style="border: 1px solid black;">${service.service}</td>
                            <td style="border: 1px solid black;">${service.total_feedbacks}</td>
                            <td style="border: 1px solid black; ${positiveColor}">${service.positive}</td>
                            <td style="border: 1px solid black; ${negativeColor}">${service.negative}</td>
                            <td style="border: 1px solid black; ${neutralColor}">${service.neutral}</td>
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

    function loadTopSuggestions(service = 'All Services', month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getTopSuggestions', service: service, month: month },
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

    function loadServiceReviews(month = 'All Months') {
        $.ajax({
            type: "POST",
            url: 'includes/fetch_data.php',
            data: { action: 'getServiceReviews', month: month },
            dataType: 'json',
            success: function(response) {
                let tableBody = $('#tbl_rev_info tbody');
                tableBody.empty();

                if (!response.services || response.services.length === 0) {
                    tableBody.append(`
                        <tr>
                            <td colspan="2" style="text-align:center;">No data available.</td>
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

    var ctxTrend = document.getElementById('myTrendChart').getContext('2d');
    var ctxSentiment = document.getElementById('mySentimentChart').getContext('2d');
    var ctxClientType = document.getElementById('myClientTypeChart').getContext('2d');
    var myTrendChart, mySentimentChart, myClientTypeChart;

    function getTrendChart(service, month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getTrend', service: service, month: month },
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
        if (myTrendChart) myTrendChart.destroy();

        myTrendChart = new Chart(ctxTrend, {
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
    
    function getSentimentDistribution(service, month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getSentimentDistribution', service: service, month: month },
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

    function getClientType(service = 'All Services', month = 'All Months') {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getClientType', service: service, month: month },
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
    
    function loadSQDResponses(service = 'All Services', month = 'All Months') {
        const sqdData = [
            { code: 'SQD0', text: '<b>SQD0.</b> I am satisfied with the service that I availed.' },
            { code: 'SQD1', text: '<b>SQD1.</b> I spent a reasonable amount of time for my transaction.' },
            { code: 'SQD2', text: '<b>SQD2.</b> The office followed the transaction’s requirements and steps based on the information provided.' },
            { code: 'SQD3', text: '<b>SQD3.</b> The steps (including payment) I needed to do for my transaction were easy and simple.' },
            { code: 'SQD4', text: '<b>SQD4.</b> I easily found information about my transaction from the office or its website.' },
            { code: 'SQD5', text: '<b>SQD5.</b> I paid a reasonable amount of fees for my transaction. (If service was free, mark the N/A column)' },
            { code: 'SQD6', text: '<b>SQD6.</b> I feel the office was fair to everyone, or “walang pinapaboran,” during my transaction.' },
            { code: 'SQD7', text: '<b>SQD7.</b> I was treated courteously by the staff, and (if asked for help) the staff was helpful.' },
            { code: 'SQD8', text: '<b>SQD8.</b> I got what I needed from the government office, or (if denied) denial of request was sufficiently explained to me.' }
        ];

        $.ajax({
            type: "POST",
            url: "includes/fetch_data.php",
            data: { action: "getSQDResponses", service: service, month: month },
            dataType: "json",
            success: function(response) {
                const tableBody = $("#tbl_sqd_info tbody");
                tableBody.empty();

                if (!response || Object.keys(response).length === 0) {
                    tableBody.append(`
                        <tr>
                            <td colspan="7" style="text-align:center;">No SQD responses available.</td>
                        </tr>
                    `);
                    return;
                }

                sqdData.forEach(function(item) {
                    const r = response[item.code] || {
                        "Strongly Agree": 0,
                        "Agree": 0,
                        "Neither": 0,
                        "Disagree": 0,
                        "Strongly Disagree": 0,
                        "NA": 0
                    };

                    const row = `
                        <tr>
                            <td style="border:1px solid black;">${item.text}</td>
                            <td style="border:1px solid black;">${r["Strongly Agree"]}</td>
                            <td style="border:1px solid black;">${r["Agree"]}</td>
                            <td style="border:1px solid black;">${r["Neither"]}</td>
                            <td style="border:1px solid black;">${r["Disagree"]}</td>
                            <td style="border:1px solid black;">${r["Strongly Disagree"]}</td>
                            <td style="border:1px solid black;">${r["NA"]}</td>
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