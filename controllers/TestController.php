<?php

// Calls the models
require "../models/StationsModel.php";
require "../models/NotificationsModel.php";

$stations = new StationsModel();
$stationsData = $stations->getSchedules();

// Calls the view

//require "../views/home.php";

?>
