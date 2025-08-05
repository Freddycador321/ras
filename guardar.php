<?php
$lat = $_POST['lat'] ?? null;
$lon = $_POST['lon'] ?? null;

if ($lat && $lon) {
    $fecha = date("Y-m-d H:i:s");
    $data = "$fecha - Lat: $lat, Lon: $lon\n";

    file_put_contents("ubicaciones.txt", $data, FILE_APPEND);
}
?>
