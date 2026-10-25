<?php

require_once __DIR__ . "/../includes/core/ResourceManager.php";
require_once __DIR__ . "/../includes/strategies/DownloadNotifications.php";
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../db/DBManager.php";

class NotificationsModel
{
    private $notifications;

    public function __construct()
    {
        $this->notifications = [];
    }

    public function getNotifications()
    {
        $filePath = CACHE_DIR . "alerts.json";
        if (!file_exists($filePath)) {
            $this->downloadNotifications();
        }
        $notificationsJson = file_get_contents($filePath);
        $this->notifications = json_decode(
            $notificationsJson,
            JSON_OBJECT_AS_ARRAY,
        );
        // Get just the Rodalies notifications
        $validNotifications = $this->getValidNotifications(
            $this->notifications,
        );
        return $validNotifications;
    }

    private function downloadNotifications()
    {
        $manager = new ResourceManager();
        $manager->setStrategy(
            new DownloadNotifications(
                "https://gtfsrt.renfe.com/alerts.json",
                "alerts",
            ),
        );
        $manager->fetch();
    }

    private function getValidNotifications($notificationsData)
    {
        // Search the alerts in Rodalies
        $notifications = [];
        $validIds = $this->getValidRouteIds();
        $entities = $notificationsData["entity"];
        foreach ($entities as $entity) {
            $alert = $entity["alert"];
            if (!array_key_exists("informedEntity", $alert)) {
                continue;
            }
            $routes = $alert["informedEntity"];
            foreach ($routes as $route) {
                if (!array_key_exists("routeId", $route)) {
                    continue;
                }
                foreach ($validIds as $validId) {
                    if ($route["routeId"] == $validId["id"]) {
                        $notification = [
                            "id" => $entity["id"],
                            "descriptionTextCas" =>
                                $alert["descriptionText"]["translation"][0][
                                    "text"
                                ],
                            "descriptionTextCat" =>
                                $alert["descriptionText"]["translation"][1][
                                    "text"
                                ],
                        ];
                        array_push($notifications, $notification);
                        continue 3;
                    }
                }
            }
        }
        return $notifications;
    }

    private function getValidRouteIds()
    {
        $db = new DBManager();
        $result = $db->query("SELECT id FROM routes");
        $validIds = $db->fetchAllRows($result);
        return $validIds;
    }
}
?>
