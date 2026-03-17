<!DOCTYPE html>
<html>
<head>
  <title>AgroSense – Sensor Graphs</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="style.css">
  <style>
    .graph-box {
      background: white;
      margin: 30px;
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="header">
  📉 AgroSense – Individual Sensor Graphs
</div>

<div class="graph-box"><canvas id="tempChart"></canvas></div>
<div class="graph-box"><canvas id="humChart"></canvas></div>
<div class="graph-box"><canvas id="mq135Chart"></canvas></div>
<div class="graph-box"><canvas id="mq6Chart"></canvas></div>
<div class="graph-box"><canvas id="mq9Chart"></canvas></div>
<div class="graph-box"><canvas id="soilChart"></canvas></div>

<script>
fetch("chart_data.php")
.then(r => r.json())
.then(d => {

  makeChart("tempChart","Temperature (°C)",d.labels,d.temp,"red");
  makeChart("humChart","Humidity (%)",d.labels,d.hum,"blue");
  makeChart("mq135Chart","MQ-135 (%)",d.labels,d.mq135,"green");
  makeChart("mq6Chart","MQ-6 (%)",d.labels,d.mq6,"orange");
  makeChart("mq9Chart","MQ-9 (%)",d.labels,d.mq9,"purple");
  makeChart("soilChart","Soil Moisture (%)",d.labels,d.soil,"brown");

});

function makeChart(id,label,labels,data,color){
  new Chart(document.getElementById(id),{
    type:"line",
    data:{
      labels:labels,
      datasets:[{
        label:label,
        data:data,
        borderColor:color,
        fill:false,
        tension:0.3
      }]
    },
    options:{
      responsive:true,
      plugins:{
        legend:{display:true}
      }
    }
  });
}
</script>

</body>
</html>
