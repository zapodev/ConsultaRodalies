<?php

// Calls the models
require "../models/VehiclesModel.php";

$vehicles = new VehiclesModel($_POST['lineName']);
$lineName = $_POST['lineName'];
$lineVehiclesData = $vehicles->getData();
// Calls the view

require "../views/showLineVehiclePositions.php";

?>
