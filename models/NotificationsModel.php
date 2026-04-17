<?php

require_once(__DIR__.'/../includes/core/ResourceManager.php');
require_once(__DIR__.'/../includes/strategies/DownloadNotifications.php');
require_once(__DIR__.'/../config/config.php');

class NotificationsModel {
    private $notifications;

    public function __construct() {
        $this->notifications=array();
    }

    public function getNotifications() {
        $filePath = CACHE_DIR. 'alerts.json';
        if (!file_exists($filePath)) {
            $this->downloadNotifications();
        }
        $notificationsJson = file_get_contents($filePath);
        $this->notifications = json_decode($notificationsJson, JSON_OBJECT_AS_ARRAY);
        return $this->notifications;
    }

    private function downloadNotifications() {
        $manager = new ResourceManager();
        $manager->setStrategy(new DownloadNotifications(
        'https://gtfsrt.renfe.com/alerts.json',
        'alerts'));
        $manager->fetch();
    }
}

?>