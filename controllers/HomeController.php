<?php

// Calls the models
require('../models/StationsModel.php');
require('../models/NotificationsModel.php');

$stations = new StationsModel();
$stationsData = $stations->getStations();

$notifications = new NotificationsModel();
$notificationsData = $notifications->getNotifications();

// Calls the view

require('../views/home.php');

?>