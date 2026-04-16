<?php
// Calls the model
require('../models/StationsModel.php');
$stations = new StationsModel();
$stationsData = $stations->getStations();

// Calls the view
require('../views/inicio.php');

?>