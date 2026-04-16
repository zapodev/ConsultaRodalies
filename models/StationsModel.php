<?php

require(__DIR__.'/../includes/core/ResourceManager.php');
require(__DIR__.'/../includes/strategies/DownloadStations.php');
require(__DIR__.'/../config/config.php');

class StationsModel {
    private $stations;

    public function __construct() {
        $this->stations=array();
    }

    public function getStations() {
        $manager = new ResourceManager();
        $manager->setStrategy(new DownloadStations(
            'https://data.renfe.com/dataset/estaciones-rodalies-barcelona', 
            'stations'));
        $manager->fetch();
        $stationsJson = file_get_contents(CACHE_DIR. 'stations.json');
            $this->stations = json_decode($stationsJson, true);
            return $this->stations;
        }
    }

?>