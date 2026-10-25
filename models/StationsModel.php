<?php

require_once(__DIR__.'/../includes/core/ResourceManager.php');
require_once(__DIR__.'/../includes/strategies/DownloadStations.php');
require_once(__DIR__.'/../config/config.php');
require_once(__DIR__.'/../db/DBManager.php');

class StationsModel {
    private $stations;

    public function __construct() {
        $this->stations=array();
    }

    public function getStations() {
        if (!file_exists(CACHE_DIR. 'estaciones-listado-completo.json') ||
            !file_exists(CACHE_DIR. 'estaciones-rodalies-barcelona.json')) {
            $this->downloadStations();
            }
        $db = new DBManager();
        $result = $db->query('SELECT * FROM stations ORDER BY name ASC');
        $this->stations = $db->fetchAllRows($result);
        return $this->stations;
        }

    public function getSchedules() {
        // Actualiza los horarios
        // TO DO -> Los datos deberían actualizarse por cada consulta?
        $db = new DBManager();
        shell_exec('sqlite3 '. DB_PATH. ' < ../utils/scripts/import_stop_times.sql');
    }

    private function downloadStations() {
        $manager = new ResourceManager();
        // Descarga el lista completo
        $manager->setStrategy(new DownloadStations(
            'https://data.renfe.com/dataset/estaciones-listado-completo',
            'estaciones-listado-completo'));
        $manager->fetch();
        // Descarga el listado de las estaciones de Barcelona
        $manager->setStrategy(new DownloadStations(
            'https://data.renfe.com/dataset/estaciones-rodalies-barcelona',
            'estaciones-rodalies-barcelona'));
        $manager->fetch();
    }
}

?>
