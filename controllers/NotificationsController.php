<?php

// Calls the model
require_once('../models/NotificationsModel.php');
$notifications = new NotificationsModel();
$notificationsData = $notifications->getNotifications();

// Calls the view
require_once('../views/inicio.php');

?>