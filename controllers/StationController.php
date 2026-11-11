<?php

// Calls the model
require "../models/StationsModel.php";

$station = new StationsModel();
// Consigue los próximos próximos trenes
$stationData = $station->getStationData($_POST["stationToCheck"]);
$upcomingTrains = $station->getStationSchedule($_POST["stationToCheck"]);


// Calls the view
require "../views/showStationSchedules.php";

?>
