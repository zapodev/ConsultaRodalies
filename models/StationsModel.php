<?php

include_once __DIR__.'/../includes/core/ResourceManager.php';
require_once(__DIR__.'/../includes/strategies/DownloadStations.php');

class StationsModel {
    private $stations;

    public function __construct() {
        $this->stations=array();
    }

    public function getStations() {

        $manager = new ResourceManager();
        $manager->setStrategy(new DownloadStations(
            'https://data.renfe.com/dataset/estaciones-rodalies-barcelona', 
            'estaciones-rodalies-barcelona'));
        $manager->fetch();
        $stationsJson = file_get_contents(__DIR__.'/../cache/estaciones-rodalies-barcelona.json');
            $this->stations = json_decode($stationsJson, true);
            return $this->stations;
        }
    }

?>