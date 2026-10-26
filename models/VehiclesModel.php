<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../db/DBManager.php";

class VehiclesModel {

    private $db;
    private $line;
    private $vehiclesData;

    public function __construct($line) {
        $this->line = $line;
        $this->db = new DBManager();
        $this->vehiclesData = [];
    }

    public function getData() {
        // Filtra la información del JSON
        $filePath = CACHE_DIR. 'vehicle_positions.json';
        $data = json_decode(file_get_contents($filePath));
        foreach($data->entity as $entity) {
            $tripId = $entity->vehicle->trip->tripId;
            // Salta a la siguiente iteración si el tripId no contiene a $line
            if (!(substr($tripId, -(strlen($this->line))) === $this->line)) {
                continue;
            }
            // Encuentra información de la ruta
            $routeData = $this->getRouteData($tripId);

            $entity->vehicle->route = $routeData;
            // Encuentra la estación
            $stationData = $this->getStationData($entity->vehicle->stopId);
            unset($entity->vehicle->stopId); // Limpia el objeto eliminando el campo stopId
            $entity->vehicle->stop = $stationData;
            // Añade toda la información del vehículo
            array_push($this->vehiclesData, $entity);

        }
        return $this->vehiclesData;
    }

    private function getRouteData($tripId) {
        $tripId = "%{$tripId}%"; //Añade los "%" aquí para evitar problemas en la consulta
        $routeData = new stdClass();
        // Encuentra la id de la ruta(route) asociada al viaje(trip)
        $query = $this->db->prepare('SELECT route_id FROM trips WHERE trip_id LIKE :trip_id');
        $query->bindParam(':trip_id', $tripId, SQLITE3_TEXT);
        $result = $query->execute();
        $routeId = $this->db->fetchAllRows($result)[0]['route_id'];

        // Obtiene la información de la ruta en la base de datos
        $query = $this->db->prepare('SELECT long_name FROM routes WHERE id = :route_id');
        $query->bindParam(':route_id', $routeId, SQLITE3_TEXT);
        $result = $query->execute();
        $routeName = $this->db->fetchAllRows($result)[0]['long_name'];

        // Añade los datos al objeto routeData
        $routeData->routeId = $routeId;
        $routeData->routeName = $routeName;

        return $routeData;
    }

    private function getStationData($stationId) {
        // Obtiene la información de la estación en la base de datos
        $stationData = new stdClass();
        $query = $this->db->prepare('SELECT name FROM stations WHERE id = :station_id');
        $query->bindParam(':station_id', $stationId, SQLITE3_TEXT);
        $result = $query->execute();
        $stationName = $this->db->fetchAllRows($result)[0]['name'];

        // Añade los datos al objeto stationData
        $stationData->stationId = $stationId;
        $stationData->stationName = $stationName;
        return $stationData;
    }

}

?>
