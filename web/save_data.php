<?php
$conn = new mysqli("localhost","root","","sensor_db");

$temp  = $_GET['temp'];
$hum   = $_GET['hum'];
$mq135 = $_GET['mq135'];
$mq6   = $_GET['mq6'];
$mq9   = $_GET['mq9'];
$soil  = $_GET['soil'];

$conn->query("INSERT INTO sensor_data 
(temperature, humidity, mq135, mq6, mq9, soil)
VALUES ('$temp','$hum','$mq135','$mq6','$mq9','$soil')");

$file = fopen("data.csv","a");
fputcsv($file, [$temp,$hum,$mq135,$mq6,$mq9,$soil,date("Y-m-d H:i:s")]);
fclose($file);

echo "OK";
?>
