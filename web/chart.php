<!DOCTYPE html>
<html>
<head>
  <title>AgroSense Live Graph</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="header">
  📊 AgroSense – Live Sensor Graph
</div>

<canvas id="sensorChart" style="width:95%;max-width:1200px;margin:30px auto;display:block;"></canvas>

<script>
fetch("chart_data.php")
  .then(r => r.json())
  .then(d => {
    new Chart(document.getElementById("sensorChart"), {
      type: 'line',
      data: {
        labels: d.labels,
        datasets: [
          { label: "Temperature (°C)", data: d.temp, borderColor: "red", fill:false },
          { label: "Humidity (%)", data: d.hum, borderColor: "blue", fill:false },
          { label: "MQ-135 (%)", data: d.mq135, borderColor: "green", fill:false },
          { label: "MQ-6 (%)", data: d.mq6, borderColor: "orange", fill:false },
          { label: "MQ-9 (%)", data: d.mq9, borderColor: "purple", fill:false },
          { label: "Soil Moisture (%)", data: d.soil, borderColor: "brown", fill:false }
        ]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  });
</script>

</body>
</html>
