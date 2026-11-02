<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../db/DBManager.php";

class TripModel
{
    private $originStation;
    private $destinationStation;
    private $transferStation;
    private $routeData;
    private $trip;
    private $db;

    public function __construct($originStation, $destinationStation)
    {
        $this->originStation = $originStation;
        $this->destinationStation = $destinationStation;
        $this->trip = [];
        $this->db = new DBManager();
    }

    public function getTrip()
    {
        $route = $this->calculateRoute();
        return $route;
    }

    private function calculateRoute()
    {
        $line = [];
        $originStationLines = $this->getStationLines($this->originStation);
        $destinationStationLines = $this->getStationLines(
            $this->destinationStation
        );
        // CASO 1: buscar si las estaciones tienen una línea en común
        //  1. Obtiene las líneas que pasan por esas estaciones
        $stationsCommonLines = array_intersect(
            $originStationLines,
            $destinationStationLines,
        );
        //  2. Busca si tienen una línea en común
        if (count($stationsCommonLines) != 0) {
            // Consigue la información de las líneas
            $linesData = [];
            foreach ($stationsCommonLines as $line) {
                array_push($linesData, $this->getLineData($line));
            }
            // Devuelve la información de la ruta
            $this->routeData = [
                "originStation" => [
                    "data" => $this->getStationData($this->originStation),
                    "lines" => $linesData,
                ],
                "destinationStation" => [
                    "data" => $this->getStationData($this->destinationStation),
                    "lines" => $linesData,
                ],
            ];
            return $this->routeData;
        }

        // CASO 2: Hay que hacer trasbordo
        //  1. Desde la estación de inicio, buscar las estaciones con trasbordos en las líneas disponibles
        // Por cada línea, se hace un intento
        $this->routeData = [
            "originStation" => [
                "data" => $this->getStationData($this->originStation),
                "lines" => [$this->getLineData($line)],
            ],
            "destinationStation" => [
                "data" => $this->getStationData($this->destinationStation),
                "lines" => [],
            ],
            "transfers" => [],
        ];
        foreach ($originStationLines as $line) {
            // Se preparan los datos de la línea
            $this->routeData["originStation"]["lines"] = [$this->getLineData($line)];
            // Busca las estaciones con transbordos
            $stationsWithTransfer = $this->getTransferStations($line);
            // Si no hay estaciones con transbordos en la línea, se pasa a otra
            if (count($stationsWithTransfer) == 0) {
                continue;
            }
            // Por cada estación con transbordo
            foreach ($stationsWithTransfer as $station) {
                // Se comprueba si existe una línea en común con la estación de destino
                $stationLines = $this->getStationLines($station["station_id"]);
                $stationsCommonLines = array_intersect(
                    $stationLines,
                    $destinationStationLines,
                );
                // Si existe:
                if (count($stationsCommonLines) != 0) {
                    // Añade la id de la estación de trasbordo a la variable de la clase
                    $this->transferStation = ($this->getStationData($station["station_id"]))['id'];
                    // Se añaden las líneas en común a los datos de la ruta
                    $this->routeData["destinationStation"][
                        "lines"
                    ] = $stationsCommonLines;
                    // Datos del transbordo
                    $data = [
                        "station" => [
                            "data" => $this->getStationData(
                                $station["station_id"],
                            ),
                        ],
                        "lines" => [],
                        "order" => count($this->routeData["transfers"]) + 1,
                    ];
                    // Consigue los datos de cada línea en común
                    foreach ($stationsCommonLines as $line) {
                        array_push($data["lines"], $this->getLineData($line));
                    }
                    // Añade las líneas en común a la estación de destino
                    $this->routeData["destinationStation"]["lines"] = $data["lines"];
                    // Añade el transbordo los datos de la ruta
                    array_push($this->routeData["transfers"], $data);
                    // Añade los trasbordos a la variable de la clase
                    return $this->routeData;
                }
            }
        }
    }

    private function getStationLines($stationId)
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

    private function getStationData($stationId)
    {
        $query = $this->db->prepare(
            "SELECT * FROM stations WHERE id = :station_id",
        );
        $query->bindParam(":station_id", $stationId, SQLITE3_INTEGER);
        $result = $query->execute();
        $stationData = $this->db->fetchAllRows($result);
        return $stationData[0];
    }

    private function getTransferStations($lineId)
    {
        // Obtiene las estaciones con más de una parada
        // Se coloca un 2 porque se tienen que tener en cuenta las dos direcciones de la línea
        $query = $this->db->prepare('
        SELECT station_id
        FROM stops
        WHERE station_id IN (
            SELECT station_id
            FROM stops
            JOIN stations ON stations.id = stops.station_id
            JOIN routes ON routes.id = stops.route_id
            WHERE routes.id = :line_id
        )
        GROUP BY station_id
        HAVING COUNT(station_id) > 2;
        ');
        $query->bindParam(":line_id", $lineId, SQLITE3_TEXT);
        $result = $query->execute();
        $transferStations = $this->db->fetchAllRows($result);
        return $transferStations;
    }

    private function getLineData($lineId)
    {
        $query = $this->db->prepare("SELECT * FROM routes WHERE id = :line_id");
        $query->bindParam(":line_id", $lineId, SQLITE3_TEXT);
        $result = $query->execute();
        $lineData = $this->db->fetchAllRows($result);
        return $lineData[0];
    }

    public function getStationSchedules() {
        $stationSchedules = [];
        // Consigue la información del viaje
        // En caso de que no exista información en la ruta, llama a la función getTrip()
        if (!isset($this->routeData)) {
            $this->routeData = $this->getTrip();
        }
        // Consigue los nombres de las rutas que pasan en la estación de origen, trasbordo y destino
        $tripLineNames = $this->getTripLineNames();
        // Consigue el código correspondiente al día
        $dayCode = $this->getDayCode();
        // Busca el horario de las líneas que pasan por la estación de origen
        foreach ($tripLineNames['originStation'] as $originStationLineName) {
            $lineSchedule = $this->findLineScheduleAtStation(
                $originStationLineName,
                $this->routeData['originStation']['data']['id'],
                $dayCode
            );
            array_push($stationSchedules, $lineSchedule);
        }
        // Ordena los horarios acorde a la hora
        $arrivalTime = array_column($stationSchedules[0], 'arrival_time');
        array_multisort($arrivalTime, $stationSchedules[0]);
        return $stationSchedules;
    }

    private function getTripLineNames() {
        $tripLineNames = []; // Array general que almacena todos los nombres de las líneas para el viaje
        $lineNames = []; // Array temporal que almacena los nombres de las líneas de origen, trasbordo y destino
        foreach($this->routeData['originStation']['lines'] as $line) {
            $lineNames[] = $line['short_name'];
        }
        // Añade los nombres de las líneas que pasan en la estación de origen al array general SIN duplicados
        $tripLineNames['originStation'] = array_unique($lineNames);
        // Si hay transbordo
        if (isset($this->routeData['transfers'])) {
            $lineNames = [];
            foreach($this->routeData['transfers'] as $transfer) {
                foreach($transfer['lines'] as $line) {
                    $lineNames[] = $line['short_name'];
                }
            }
            // Añade los nombres de las línea que pasan en la estación de trasbordo al array general SIN duplicados
            $tripLineNames['transferStation'] = array_unique($lineNames);
        }
        // Estación de destino
        $lineNames = [];
            foreach($this->routeData['destinationStation']['lines'] as $line) {
                    $lineNames[] = $line['short_name'];
            }
        // Añade los nombres de las línea que pasan en la estación de destino al array general SIN duplicados
        $tripLineNames['destinationStation'] = array_unique($lineNames);
        return $tripLineNames;
    }

    private function getDayCode() {
        // El dayCode siempre será la fecha (Y-m-d) pero sin los guiones
        $date = date('Y-m-d');
        $startDate = str_replace('-','',$date);
        $query = $this->db->prepare('
            SELECT service_id
            FROM v_calendar_rodalies
            WHERE start_date = :start_date
        ');
        $query->bindParam(':start_date', $startDate, SQLITE3_TEXT);
        $result = $query->execute();
        $dayCodeArray = $this->db->fetchAllRows($result);
        $dayCode = $dayCodeArray[0]['service_id'];
        return $dayCode;
    }

    private function findLineScheduleAtStation($lineName, $stationId, $dayCode) {
        // tripId siempre es: [dayCode]...[lineName]
        $tripId = "{$dayCode}%{$lineName}";
        $query = $this->db->prepare('
            SELECT *
            FROM v_stop_times_rodalies
            WHERE trip_id LIKE :trip_id AND stop_id = :stop_id;
        ');
        $query->bindParam(':trip_id', $tripId, SQLITE3_TEXT);
        $query->bindParam(':stop_id', $stationId, SQLITE3_TEXT);
        $result = $query->execute();
        $lineScheduleAtStation = $this->db->fetchAllRows($result);
        return $lineScheduleAtStation;
    }

    public function getUpcomingTrains() {
        $upcomingTrains = [];
        $stationSchedules = $this->getStationSchedules();
        // Encuentra los códigos de las líneas que circulan hoy
        $routeIds = $this->getTodayRouteCodes($stationSchedules);
        // Encuentra las ids de las líneas que van al destino
        $routeIdsToDestination = $this->findRoutesToDestination($routeIds);
        // Filtra los horarios por las ids que van al destino
        $lineSchedulesToDestination = $this->lineSchedulesToDestination($stationSchedules, $routeIdsToDestination);
        // Filtra por la hora a la que se consulta
        $upcomingTrains = $this->filterSchedulesByCurrentTime($lineSchedulesToDestination);
        // Ordena las líneas acorde a la hora de llegada
        $upcomingTrains = $this->sortArrayByColumn($upcomingTrains, 'arrival_time');
        //$arrivalTime = array_column($upcomingTrains, 'arrival_time');
        //array_multisort($arrivalTime, $upcomingTrains);

        return $upcomingTrains;

    }

    private function getTodayRouteCodes($stationSchedules) {
        $routeIds = [];
        foreach ($stationSchedules as $lineSchedule) {
            if (empty($lineSchedule)) {
                continue;
            }
            foreach ($lineSchedule as $stopTime) {
                if (!array_key_exists('route_id', $stopTime)) {
                    continue;
                }
                array_push($routeIds, $stopTime['route_id']);
            }
        }
        // Filtra repetidos
        $routeIds = array_unique($routeIds);
        return $routeIds;
    }

    private function findRoutesToDestination($routeIds) {
        $routesWithDirections = [];
        // Si hay trasbordo, se reemplaza la estación de destino por la de trasbordo
        $destinationStation = (isset($this->transferStation)) ? $this->transferStation : $this->destinationStation;
        // Por cada línea, consigue las direcciones correspondientes a la
        // estación de origen y la de destino
        foreach ($routeIds as $routeId) {
            $query = $this->db->prepare('
                SELECT
                    route_id,
                    MAX(CASE WHEN station_id = :origin_station THEN order_in_direction END)
        	    AS order_in_direction_to_origin,
                    MAX(CASE WHEN station_id = :destination_station THEN order_in_direction END)
        	    AS order_in_direction_to_destination
                FROM stops
                WHERE route_id = :route_id
                  AND station_id IN (:origin_station, :destination_station)
                GROUP BY route_id;
            ');
            $query->bindParam(':origin_station',$this->originStation,SQLITE3_TEXT);
            $query->bindParam(':destination_station',$destinationStation,SQLITE3_TEXT);
            $query->bindParam(':route_id', $routeId, SQLITE3_TEXT);
            $result = $query->execute();
            $route = $this->db->fetchAllRows($result);
            if (empty($route)) {
                continue;
            }
            array_push($routesWithDirections, $route);
        }
        // Por cada línea, comprueba si order_in_direction_to_origin
        // es menor a order_in_direction_to_destination
        $routesToDestination = [];
        foreach ($routesWithDirections as $route) {
            if (empty($route)) {
                continue;
            }
            if ($route[0]['order_in_direction_to_origin'] < $route[0]['order_in_direction_to_destination']) {
                array_push($routesToDestination, $route[0]['route_id']);
            }
        }
        // Elimina duplicados
        //$routesToDestination = array_unique($routesToDestination, SORT_REGULAR);
        return $routesToDestination;
    }

    private function lineSchedulesToDestination($stationSchedules, $routeIdsToDestination) {
        $lineSchedulesToDestination = [];
        // Dentro de lo horarios de la estación:
        // 1. Busca los horarios de cada línea
        foreach ($stationSchedules as $linesSchedule) {
            // 2. Comprueba si la id de la línea está en $routeIdsToDestination
            foreach ($linesSchedule as $lineSchedule) {
                if (!in_array($lineSchedule['route_id'], $routeIdsToDestination)) {
                    continue;
                }
                array_push($lineSchedulesToDestination, $lineSchedule);
            }
        }
        return $lineSchedulesToDestination;
    }

    private function filterSchedulesByCurrentTime($lineSchedulesToDestination) {
        $upcomingTrains = [];
        $currentTime = time();
        foreach ($lineSchedulesToDestination as $lineScheduleToDestination) {
            if ($currentTime <= strtotime($lineScheduleToDestination['departure_time'])) {
                // Busca los nombres de las líneas
                $lineData = $this->getLineData($lineScheduleToDestination['route_id']);
                $lineScheduleToDestination['short_name'] = $lineData['short_name'];
                $lineScheduleToDestination['long_name'] = $lineData['long_name'];
                array_push($upcomingTrains, $lineScheduleToDestination);
            }
        }
        return $upcomingTrains;
    }

    private function sortArrayByColumn($array, $column) {
        $newArray = $array;
        $columnArray = array_column($newArray, $column);
        array_multisort($columnArray, $newArray);
        return $newArray;
    }
}

?>
