$(document).ready(function() {
    loadServices();
    
    $('#serviceSelect').on('change', function() {
        const selectedService = $(this).val();
        getCountPerService(selectedService);
        getStaffSentiment(selectedService);
        getCC1Chart(selectedService);
        getCC2Chart(selectedService);
        getCC3Chart(selectedService);
        getServiceChart(selectedService);
        getPosChart(selectedService);
        getNegChart(selectedService);
        getNeutChart(selectedService);
        getCommonWords(selectedService);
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
                getStaffSentiment('All Services');
                getCC1Chart('All Services');
                getCC2Chart('All Services');
                getCC3Chart('All Services');
                getServiceChart('All Services');
                getPosChart('All Services');
                getNegChart('All Services');
                getNeutChart('All Services');
                getCommonWords('All Services');
            },
            error: function(xhr, status, error) {
                console.error('Error fetching services:', error);
            }
        });
    }

    function getCountPerService(service = 'All Services') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { 
            action: 'getCountPerService',
            service: service,
            currentMonthOnly: true
        },
        dataType: 'json',
        success: function(response) {
            $('#totalCard').text((response.total ?? 0));
        },
        error: function(xhr, status, error) {
            console.error('Error fetching sentiment totals:', error);
        }
        });
    }

    function getStaffSentiment(service = 'All Services') {
        $.ajax({
        type: 'POST',
        url: 'includes/fetch_data.php',
        data: { 
            action: 'getStaffSentiment',
            service: service,
            currentMonthOnly: true
        },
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

    var ctxCC1 = document.getElementById('myCC1Chart').getContext('2d');
    var ctxCC2 = document.getElementById('myCC2Chart').getContext('2d');
    var ctxCC3 = document.getElementById('myCC3Chart').getContext('2d');
    var ctxService = document.getElementById('myServiceChart').getContext('2d');
    var ctxPos = document.getElementById('myPosChart').getContext('2d');
    var ctxNeg = document.getElementById('myNegChart').getContext('2d');
    var ctxNeut = document.getElementById('myNeutChart').getContext('2d');
    var myCC1Chart, myCC2Chart, myCC3Chart, myServiceChart, myPosChart, myNegChart, myNeutChart;

    function getCC1Chart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getCC1', service: service },
            dataType: 'json',
            success: function(response) {
                reloadCC1Chart(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching CC1 data:', error);
            }
        });
    }

    function reloadCC1Chart(response) {
        if (myCC1Chart) myCC1Chart.destroy();

        const labels = [
            'I know what a CC is and I saw this office’s CC',
            'I know what a CC is but did NOT see this office’s CC',
            'I learned of the CC only when I saw this office’s CC',
            'I do not know what a CC is and did not see one'
        ];

        const data = [
            Number(response.CC1['I know what a CC is and I saw this office’s CC']) || 0,
            Number(response.CC1['I know what a CC is but did NOT see this office’s CC']) || 0,
            Number(response.CC1['I learned of the CC only when I saw this office’s CC']) || 0,
            Number(response.CC1['I do not know what a CC is and did not see one']) || 0
        ];

        const hasData = data.some(value => value > 0);
        const ctx = ctxCC1;

        if (!hasData) {
            const canvas = ctx.canvas;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#fff";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#777";
            ctx.font = "16px Arial";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText("No data available for this month", canvas.width / 2, canvas.height / 2);
            return;
        }

        myCC1Chart = new Chart(ctxCC1, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Awareness of a Citizen’s Charter (CC1)',
                    data: data,
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.7)', 
                        'rgba(139, 195, 74, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(255, 152, 0, 0.7)'
                    ],
                    borderColor: [
                        '#4caf50',
                        '#8bc34a',
                        '#ffc107',
                        '#ff9800'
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
                            font: { size: 12 }
                        }
                    },
                    tooltip: {enabled: true }
                }
            }
        });
    }

    function getCC2Chart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getCC2', service: service },
            dataType: 'json',
            success: function(response) {
                reloadCC2Chart(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching CC2 data:', error);
            }
        });
    }

    function reloadCC2Chart(response) {
        if (myCC2Chart) myCC2Chart.destroy();

        const labels = [
            'Easy to see',
            'Somewhat easy to see',
            'Difficult to see',
            'Not visible at all',
            'N/A'
        ];

        const data = [
            Number(response.CC2['Easy to see']) || 0,
            Number(response.CC2['Somewhat easy to see']) || 0,
            Number(response.CC2['Difficult to see']) || 0,
            Number(response.CC2['Not visible at all']) || 0,
            Number(response.CC2['N/A']) || 0
        ];

        const hasData = data.some(value => value > 0);
        const ctx = ctxCC2;

        if (!hasData) {
            const canvas = ctx.canvas;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#fff";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#777";
            ctx.font = "16px Arial";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText("No data available for this month", canvas.width / 2, canvas.height / 2);
            return;
        }

        myCC2Chart = new Chart(ctxCC2, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Visibility of the Citizen’s Charter (CC2)',
                    data: data,
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.7)', 
                        'rgba(139, 195, 74, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(255, 152, 0, 0.7)',  
                        'rgba(158, 158, 158, 0.7)'
                    ],
                    borderColor: [
                        '#4caf50',
                        '#8bc34a',
                        '#ffc107',
                        '#ff9800',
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
                            font: { size: 12 }
                        }
                    },
                    tooltip: { enabled: true }
                }
            }
        });
    }

    function getCC3Chart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getCC3', service: service },
            dataType: 'json',
            success: function(response) {
                reloadCC3Chart(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching CC3 data:', error);
            }
        });
    }

    function reloadCC3Chart(response) {
        if (myCC3Chart) myCC3Chart.destroy();

        const labels = [
            'Helped very much',
            'Somewhat helped',
            'Did not help',
            'N/A'
        ];

        const data = [
            Number(response.CC3['Helped very much']) || 0,
            Number(response.CC3['Somewhat helped']) || 0,
            Number(response.CC3['Did not help']) || 0,
            Number(response.CC3['N/A']) || 0
        ];

        const hasData = data.some(value => value > 0);
        const ctx = ctxCC3;

        if (!hasData) {
            const canvas = ctx.canvas;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#fff";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#777";
            ctx.font = "16px Arial";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText("No data available for this month", canvas.width / 2, canvas.height / 2);
            return;
        }

        myCC3Chart = new Chart(ctxCC3, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Helpfulness of Citizen’s Charter (CC3)',
                    data: data,
                    backgroundColor: [
                        'rgba(76, 175, 80, 0.7)', 
                        'rgba(139, 195, 74, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(158, 158, 158, 0.7)'
                    ],
                    borderColor: [
                        '#4caf50',
                        '#8bc34a',
                        '#ffc107',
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
                            font: { size: 12 }
                        }
                    },
                    tooltip: { enabled: true }
                }
            }
        });
    }

    function getServiceChart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getSQDResponses', service: service, currentMonthOnly: true },
            dataType: 'json',
            success: function(response) {
                reloadServiceChart(response);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching SQD data:', error);
            }
        });
    }

    function reloadServiceChart(response) {
        if (myServiceChart) myServiceChart.destroy();

        const labels = Object.keys(response);

        const stronglyAgree = labels.map(q => response[q]['Strongly Agree']);
        const agree = labels.map(q => response[q]['Agree']);
        const neither = labels.map(q => response[q]['Neither']);
        const disagree = labels.map(q => response[q]['Disagree']);
        const stronglyDisagree = labels.map(q => response[q]['Strongly Disagree']);
        const na = labels.map(q => response[q]['NA']);

        const allValues = [...stronglyAgree, ...agree, ...neither, ...disagree, ...stronglyDisagree, ...na];
        const hasData = allValues.some(value => value > 0);

        const ctx = ctxService;

        if (!hasData) {
            const canvas = ctx.canvas;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#fff";
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = "#777";
            ctx.font = "16px Arial";
            ctx.textAlign = "center";
            ctx.textBaseline = "middle";
            ctx.fillText("No data available for this month", canvas.width / 2, canvas.height / 2);
            return;
        }

        myServiceChart = new Chart(ctxService, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Strongly Agree',
                        data: stronglyAgree,
                        backgroundColor: 'rgba(33, 150, 243, 0.6)',
                        borderColor: '#2196f3',
                        borderWidth: 1
                    },
                    {
                        label: 'Agree',
                        data: agree,
                        backgroundColor: 'rgba(3, 169, 244, 0.6)',
                        borderColor: '#03a9f4',
                        borderWidth: 1
                    },
                    {
                        label: 'Neither',
                        data: neither,
                        backgroundColor: 'rgba(0, 188, 212, 0.3)', 
                        borderColor: '#00bcd4',
                        borderWidth: 1
                    },
                    {
                        label: 'Disagree',
                        data: disagree,
                        backgroundColor: 'rgba(158, 158, 158, 0.4)',
                        borderColor: '#9e9e9e',
                        borderWidth: 1 },
                    {
                        label: 'Strongly Disagree',
                        data: stronglyDisagree,
                        backgroundColor: 'rgba(96, 125, 139, 0.5)',
                        borderColor: '#607d8b',
                        borderWidth: 1
                    },
                    {
                        label: 'N/A',
                        data: na,
                        backgroundColor: 'rgba(121, 85, 72, 0.5)',
                        borderColor: '#795548',
                        borderWidth: 1
                    }
                ]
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
                        title: { display: true, text: 'SQD Items (1–8)' }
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

    function getPosChart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getPositive', service: service },
            dataType: 'json',
            success: function(response) {
                reloadPosChart(response.labels, response.data, response.backgroundColor);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching positive feedback data:', error);
            }
        });
    }

    function reloadPosChart(labels, datasets, backColor) {
        if (myPosChart) myPosChart.destroy();

        myPosChart = new Chart(ctxPos, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Positive Feedback (Monthly)',
                    data: datasets,
                    borderColor: '#388e3c',
                    backgroundColor: backColor,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: chartOptions()
        });
    }

    function getNegChart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getNegative', service: service },
            dataType: 'json',
            success: function(response) {
                reloadNegChart(response.labels, response.data, response.backgroundColor);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching negative feedback data:', error);
            }
        });
    }

    function reloadNegChart(labels, datasets, backColor) {
        if (myNegChart) myNegChart.destroy();

        myNegChart = new Chart(ctxNeg, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Negative Feedback (Monthly)',
                    data: datasets,
                    borderColor: '#d32f2f',
                    backgroundColor: backColor,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: chartOptions()
        });
    }

    function getNeutChart(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getNeutral', service: service },
            dataType: 'json',
            success: function(response) {
                reloadNeutChart(response.labels, response.data, response.backgroundColor);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching neutral feedback data:', error);
            }
        });
    }

    function reloadNeutChart(labels, datasets, backColor) {
        if (myNeutChart) myNeutChart.destroy();

        myNeutChart = new Chart(ctxNeut, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Neutral Feedback (Monthly)',
                    data: datasets,
                    borderColor: '#616161',
                    backgroundColor: backColor,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: chartOptions()
        });
    }

    function chartOptions() {
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: '#000'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#000'
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#000'
                    }
                }
            }
        };
    }

    function getCommonWords(service) {
        $.ajax({
            type: 'POST',
            url: 'includes/fetch_data.php',
            data: { action: 'getCommonWords', service: service },
            dataType: 'json',
            success: function(words) {
                const container = $('#commonWords');
                container.empty();

                const colors = ['cyan', 'blue', 'red', 'purple', 'orange', 'brown', 'green', 'gray'];

                words.forEach((word, index) => {
                    const tag = $('<span>')
                        .addClass(`tag ${colors[index % colors.length]}`)
                        .text(word);
                    container.append(tag);
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching common words:', error);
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