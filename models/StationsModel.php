<?php

require_once(__DIR__.'/../includes/core/ResourceManager.php');
require_once(__DIR__.'/../includes/strategies/DownloadStations.php');
require_once(__DIR__.'/../config/config.php');

class StationsModel {
    private $stations;

    public function __construct() {
        $this->stations=array();
    }

    public function getStations() {
        $filePath = CACHE_DIR. 'stations.json';
        if (!file_exists($filePath)) {
            $this->downloadStations();
            }
            $stationsJson = file_get_contents($filePath);
        $this->stations = json_decode($stationsJson, true);
        return $this->stations;
        }

    private function downloadStations() {
        $manager = new ResourceManager();
        $manager->setStrategy(new DownloadStations(
            'https://data.renfe.com/dataset/estaciones-rodalies-barcelona', 
            'stations'));
        $manager->fetch();
    }

}

?>