<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AgroSense Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- HEADER -->
<div class="header">
  🌱 AgroSense – Smart Environment Monitoring Dashboard
</div>

<!-- SENSOR CARDS -->
<div class="cards">

  <div class="card">
    🌡️
    <h3>Temperature</h3>
    <div class="value temp" id="temp">0</div>
    <div class="unit">°C</div>
  </div>

  <div class="card">
    💧
    <h3>Humidity</h3>
    <div class="value hum" id="hum">0</div>
    <div class="unit">%</div>
  </div>

  <div class="card">
    🌫️
    <h3>Air Quality (MQ-135)</h3>
    <div class="value mq135" id="mq135">0</div>
    <div class="unit">%</div>
  </div>

  <div class="card">
    🔥
    <h3>Gas Level (MQ-6)</h3>
    <div class="value mq6" id="mq6">0</div>
    <div class="unit">%</div>
  </div>

  <div class="card">
    🚗
    <h3>Smoke (MQ-9)</h3>
    <div class="value mq9" id="mq9">0</div>
    <div class="unit">%</div>
  </div>

  <div class="card">
    🌱
    <h3>Soil Moisture</h3>
    <div class="value soil" id="soil">0</div>
    <div class="unit">%</div>
  </div>

</div>

<!-- BUTTONS -->
<div style="text-align:center;margin-top:10px;">
  <a href="chart.php" class="btn blue">
    📊 View Live Graph
  </a>
</div>

<div style="text-align:center;margin:30px;">
  <a href="charts_separate.php" class="btn green">
    📉 View Individual Sensor Graphs
  </a>
</div>

<script src="script.js"></script>
</body>
</html>
