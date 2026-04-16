<?php

include_once __DIR__.'/../includes/getResource.php';

class NotificationsModel {
    private $notifications;

    public function __construct() {
        $this->notifications=array();
    }

    public function getNotifications() {

        $notificationsPath = __DIR__. '/../cache/incidencias-avisos.json';
        if (!file_exists($notificationsPath)) {
            getResource('https://data.renfe.com/dataset/incidencias-avisos', 'incidencias-avisos'); 
        }
        $notificationsJson = file_get_contents($notificationsPath);
        $this->notifications = json_decode($notificationsJson, JSON_OBJECT_AS_ARRAY);
        return $this->notifications;
    }
}

?>