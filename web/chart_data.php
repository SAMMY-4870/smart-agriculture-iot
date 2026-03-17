<?php
$file = "data.csv";
$rows = array_map('str_getcsv', file($file));

$labels = [];
$temp = [];
$hum = [];
$mq135 = [];
$mq6 = [];
$mq9 = [];
$soil = [];

foreach ($rows as $i => $row) {
    if ($i == 0) continue; // header skip

    $labels[] = $row[6];      // timestamp
    $temp[]  = $row[0];
    $hum[]   = $row[1];
    $mq135[] = $row[2];
    $mq6[]   = $row[3];
    $mq9[]   = $row[4];
    $soil[]  = $row[5];
}

echo json_encode([
    "labels" => $labels,
    "temp" => $temp,
    "hum" => $hum,
    "mq135" => $mq135,
    "mq6" => $mq6,
    "mq9" => $mq9,
    "soil" => $soil
]);
?>
