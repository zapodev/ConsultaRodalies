<?php

// Calls the model
require "../models/TripModel.php";

//$trip = new TripModel(79312,78506);
$trip = new TripModel($_POST["originStation"], $_POST["destinationStation"]);
$tripData = $trip->getTrip();
//var_dump($tripData);

// Calls the view
require "../views/showRoute.php";

?>
