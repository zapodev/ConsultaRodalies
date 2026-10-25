<?php

// Calls the models
require "../models/StationsModel.php";
require "../models/NotificationsModel.php";
require "../models/VehiclesModel.php";
require "../models/LinesModel.php";
//require "../models/VehiclePositionsModel.php";

$stations = new StationsModel();
$stationsData = $stations->getStations();

$notifications = new NotificationsModel();
$notificationsData = $notifications->getNotifications();

$lines = new LinesModel();
$linesShortName = $lines->getAllLinesShortName();

// Calls the view

require "../views/home.php";

?>
