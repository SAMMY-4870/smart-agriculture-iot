<?php
$conn = new mysqli("localhost","root","","sensor_db");

$q = $conn->query("SELECT * FROM sensor_data ORDER BY id DESC LIMIT 1");
$d = $q->fetch_assoc();

function pct($v){
  return round(($v / 4095) * 100);
}

echo json_encode([
  "temperature" => round($d["temperature"],1),
  "humidity"    => round($d["humidity"],1),
  "mq135" => pct($d["mq135"]),
  "mq6"   => pct($d["mq6"]),
  "mq9"   => pct($d["mq9"]),
  "soil"  => pct($d["soil"])
]);
?>
