<?php

ini_set('display_errors', 1);

// Calls the model
require "../models/TripModel.php";

//$trip = new TripModel(79312,78506);
$trip = new TripModel($_POST["originStation"], $_POST["destinationStation"]);
$tripData = $trip->getTrip();
// Consigue los próximos trenes próximos trenes
$upcomingTrains = $trip->getUpcomingTrains();

// Calls the view
require "../views/showRoute.php";

?>
