$(document).ready(function() {
  loadOffices();
  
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

          getSentimentTotal('All Offices');
          getSentimentChart('All Offices');
          getOfficeChart('All Offices');
          getMonthlyRatingsChart('All Offices');
          getAllCommonWords('All Offices');
          loadServiceQuality('All Offices');
        },
        error: function(xhr, status, error) {
          console.error('Error fetching offices:', error);
        }
    });
  }

  $('#officeSelect').on('change', function() {
    const selectedOffice = $(this).val();
    getSentimentTotal(selectedOffice);
    getSentimentChart(selectedOffice);
    getOfficeChart(selectedOffice);
    getMonthlyRatingsChart(selectedOffice);
    getAllCommonWords(selectedOffice);
    loadServiceQuality(selectedOffice);
 
  });

  function getSentimentTotal(office = 'All Offices') {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { 
        action: 'getTotalSentiment',
        office: office,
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

  function getSentimentChart(office = 'All Offices') {
    getPositiveChart(office);
    getNegativeChart(office);
    getNeutralChart(office);
  }

  function getPositiveChart(office) {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getAllPositive', office: office },
      dataType: 'json',
      success: function(response) {
        if (myPositiveChart) myPositiveChart.destroy();
        myPositiveChart = new Chart(document.getElementById('myPositiveChart').getContext('2d'), {
          type: 'bar',
          data: {
            labels: response.labels,
            datasets: [{
              label: 'Positive Feedbacks',
              data: response.data,
              backgroundColor: response.backgroundColor
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              y: { beginAtZero: true },
              x: { title: { display: true, text: 'Month' } }
            }
          }
        });
      },
      error: function(xhr, status, error) {
        console.error('Error fetching positive chart:', error);
      }
    });
  }

  function getNegativeChart(office) {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getAllNegative', office: office },
      dataType: 'json',
      success: function(response) {
        if (myNegativeChart) myNegativeChart.destroy();
        myNegativeChart = new Chart(document.getElementById('myNegativeChart').getContext('2d'), {
          type: 'bar',
          data: {
            labels: response.labels,
            datasets: [{
              label: 'Negative Feedbacks',
              data: response.data,
              backgroundColor: response.backgroundColor
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              y: { beginAtZero: true },
              x: { title: { display: true, text: 'Month' } }
            }
          }
        });
      },
      error: function(xhr, status, error) {
        console.error('Error fetching negative chart:', error);
      }
    });
  }

  function getNeutralChart(office) {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getAllNeutral', office: office },
      dataType: 'json',
      success: function(response) {
        if (myNeutralChart) myNeutralChart.destroy();
        myNeutralChart = new Chart(document.getElementById('myNeutralChart').getContext('2d'), {
          type: 'bar',
          data: {
            labels: response.labels,
            datasets: [{
              label: 'Neutral Feedbacks',
              data: response.data,
              backgroundColor: response.backgroundColor
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              y: { beginAtZero: true },
              x: { title: { display: true, text: 'Month' } }
            }
          }
        });
      },
      error: function(xhr, status, error) {
        console.error('Error fetching neutral chart:', error);
      }
    });
  }

  var ctxOffice = document.getElementById('myOfficeChart').getContext('2d');
  var ctxRatings = document.getElementById('myMonthlyRatingsChart').getContext('2d');
  var myOfficeChart, myMonthlyRatingsChart, myPositiveChart, myNegativeChart, myNeutralChart;

  function getOfficeChart(office) {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getOfficeData', office: office },
      dataType: 'json',
      success: function(response) {
        reloadOfficeChart(response);
      },
      error: function(xhr, status, error) {
        console.error('Error fetching Offices data:', error);
      }
    });
  }

  function reloadOfficeChart(response) {
    if (myOfficeChart) myOfficeChart.destroy();

    let totalPositive = 0;
    let totalNeutral = 0;
    let totalNegative = 0;

    Object.keys(response).forEach(key => {
      totalPositive += response[key]['Positive'];
      totalNeutral += response[key]['Neutral'];
      totalNegative += response[key]['Negative'];
    });

    const labels = ['Positive', 'Neutral', 'Negative'];
    const data = [totalPositive, totalNeutral, totalNegative];
    const colors = ['#4caf50', '#9e9e9e', '#f44336'];
    myOfficeChart = new Chart(ctxOffice, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: 'Sentiment Count',
            data: data,
            borderColor: [
              'rgba(76, 175, 80, 0.6)',
              'rgba(158, 158, 158, 0.5)',
              'rgba(244, 67, 54, 0.6)'
            ],
            backgroundColor: 'rgba(66, 165, 245, 0.2)',
            borderWidth: 2,
            tension: 0.3,
            fill: true,
            pointBackgroundColor: colors,
            pointRadius: 5
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
          y: {
            beginAtZero: true,
            title: { display: true, text: 'Number of Sentiments' },
          },
          x: {
            title: { display: true, text: 'Sentiment Type' }
          }
        },
        plugins: {
          legend: { display: false },
          tooltip: { enabled: true }
        }
      }
    });
  }

  function getMonthlyRatingsChart(office = 'All Offices') {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getMonthlyRatings', office: office },
      dataType: 'json',
      success: function(response) {
        reloadMonthlyRatingsChart(response);
      },
      error: function(xhr, status, error) {
        console.error('Error fetching monthly sentiment data:', error);
      }
    });
  }

  function reloadMonthlyRatingsChart(response) {
    if (myMonthlyRatingsChart) myMonthlyRatingsChart.destroy();

      let totalPositive = 0;
      let totalNeutral = 0;
      let totalNegative = 0;

      Object.keys(response).forEach(month => {
        totalPositive += response[month]['Positive'];
        totalNeutral += response[month]['Neutral'];
        totalNegative += response[month]['Negative'];
      });

      const labels = ['Positive', 'Neutral', 'Negative'];
      const data = [totalPositive, totalNeutral, totalNegative];
      const colors = [
        'rgba(76, 175, 80, 0.6)',
        'rgba(158, 158, 158, 0.5)',
        'rgba(244, 67, 54, 0.6)'
      ];

      const hasData = data.some(value => value > 0);
      const ctx = ctxRatings;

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

      myMonthlyRatingsChart = new Chart(ctxRatings, {
        type: 'pie',
        data: {
          labels: labels,
          datasets: [
            {
              data: data,
              backgroundColor: colors,
              borderColor: ['#4caf50', '#9e9e9e', '#f44336'],
              borderWidth: 1
            }
          ]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'top' },
            tooltip: { enabled: true }
          }
        }
    });
  }

  function getAllCommonWords(office = 'All Offices') {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getAllCommonWords', office: office },
      dataType: 'json',
      success: function(words) {
        const container = $('#commonWords');
        container.empty();

        const colors = ['cyan', 'blue', 'red', 'purple', 'orange', 'brown', 'green', 'gray'];

        words.forEach((word, index) => {
          const tag = $('<span>')
            .addClass('tag ' + colors[index % colors.length])
            .text(word);
          container.append(tag);
        });
      },
      error: function(xhr, status, error) {
        console.error('Error fetching common words:', error);
      }
    });
  }

  function loadServiceQuality(office = 'All Offices') {
    $.ajax({
      type: 'POST',
      url: 'includes/fetch_data.php',
      data: { action: 'getServiceQuality', office: office },
      dataType: 'json',
      success: function(response) {
        const container = $('#qualityCheck');
        container.empty();

        if (!response.services || response.services.length === 0) {
          container.html('<p>No feedback data available.</p>');
          return;
        }

        let table = `
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Service</th>
                <th>Negative Feedback Count</th>
              </tr>
            </thead>
            <tbody>
        `;

        response.services.forEach(service => {
          table += `
            <tr>
              <td>${service.service_name}</td>
              <td>${service.count}</td>
            </tr>
          `;
        });

        table += `
            </tbody>
          </table>
        `;

        container.html(table);
      },
      error: function(xhr, status, error) {
        console.error('Error fetching service quality:', error);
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
