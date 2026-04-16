<?php

// Calls the model
require_once('../models/StationsModel.php');
$stations = new StationsModel();
$stationsData = $stations->getStations();


// Calls the view
require_once('../views/inicio.php');

?>