<?php

// Calls the model
require('../models/NotificationsModel.php');
$notifications = new NotificationsModel();
$notificationsData = $notifications->getNotifications();

// Calls the view
require('../views/inicio.php');

?>