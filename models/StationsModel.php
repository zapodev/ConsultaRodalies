<?php

require_once(__DIR__.'/../includes/core/ResourceManager.php');
require_once(__DIR__.'/../includes/strategies/DownloadStations.php');
require_once(__DIR__.'/../config/config.php');
require_once(__DIR__.'/../db/DBManager.php');
require_once __DIR__ . "/../models/CalendarModel.php";
require_once __DIR__ . "/../models/LinesModel.php";
require_once __DIR__. "/../utils/ArrayHelper.php";

class StationsModel {
    private $stations;

    public function __construct() {
        $this->stations=array();
        $this->db = new DBManager();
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

    public function getStationData($stationId)
    {
        $query = $this->db->prepare(
            "SELECT * FROM stations WHERE id = :station_id",
        );
        $query->bindParam(":station_id", $stationId, SQLITE3_INTEGER);
        $result = $query->execute();
        $stationData = $this->db->fetchAllRows($result);
        return $stationData[0];
    }

    public function getStationLines($stationId)
    {
        $query = $this->db->prepare(
            "SELECT route_id FROM stops WHERE station_id = :station_id",
        );
        $query->bindParam(":station_id", $stationId, SQLITE3_INTEGER);
        $result = $query->execute();
        $stationLines = $this->db->fetchAllRows($result);
        // Limpia el resultado
        $lines = [];
        foreach ($stationLines as $line) {
            array_push($lines, $line["route_id"]);
        }
        return $lines;
    }

    public function getStationSchedule($stationId) {
        // tripId siempre es: [dayCode]...[lineName]
        $calendarModel = new CalendarModel();
        $dayCode = $calendarModel->getDayCode();
        $tripId = "%$dayCode%";
        $query = $this->db->prepare('
            SELECT *
            FROM v_stop_times_rodalies
            WHERE trip_id LIKE :trip_id AND stop_id = :stop_id;
        ');
        $query->bindParam(':trip_id', $tripId, SQLITE3_TEXT);
        $query->bindParam(':stop_id', $stationId, SQLITE3_TEXT);
        $result = $query->execute();
        $stationSchedule = $this->db->fetchAllRows($result);
        $stationSchedule = $this->filterStationSchedulesByCurrentTime($stationSchedule);
        $stationSchedule = ArrayHelper::sortArrayByColumn($stationSchedule, 'arrival_time');
        return $stationSchedule;
    }

    private function filterStationSchedulesByCurrentTime($stationSchedule) {
        $lineModel = new LinesModel();
        $upcomingTrains = [];
        $currentTime = time();
        foreach ($stationSchedule as $stationScheduleRow) {
            if ($currentTime <= strtotime($stationScheduleRow['departure_time'])) {
                // Busca los nombres de las líneas
                $lineData = $lineModel->getLineData($stationScheduleRow['route_id']);
                $stationScheduleRow['short_name'] = $lineData['short_name'];
                $stationScheduleRow['long_name'] = $lineData['long_name'];
                array_push($upcomingTrains, $stationScheduleRow);
            }
        }
        return $upcomingTrains;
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
