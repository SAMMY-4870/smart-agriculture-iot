<?php
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');

$conn = new mysqli("localhost","root","","sensor_db");

function pct($v){
  return round(($v / 4095) * 100);
}

while (true) {

  $q = $conn->query("SELECT * FROM sensor_data ORDER BY id DESC LIMIT 1");
  $d = $q->fetch_assoc();

  $data = json_encode([
    "temperature" => round($d["temperature"],1),
    "humidity"    => round($d["humidity"],1),
    "mq135" => pct($d["mq135"]),
    "mq6"   => pct($d["mq6"]),
    "mq9"   => pct($d["mq9"]),
    "soil"  => pct($d["soil"])
  ]);

  echo "data: $data\n\n";
  ob_flush();
  flush();

  sleep(1); // server pushes every 1 sec
}
