<?php

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../db/DBManager.php";

class TripModel
{
    private $originStation;
    private $destinationStation;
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
        $originStationLines = $this->getStationLines($this->originStation);
        $destinationStationLines = $this->getStationLines(
            $this->destinationStation,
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
            return [
                "originStation" => [
                    "data" => $this->getStationData($this->originStation),
                    "lines" => $linesData,
                ],
                "destinationStation" => [
                    "data" => $this->getStationData($this->destinationStation),
                    "lines" => $linesData,
                ],
            ];
        }

        // CASO 2: Hay que hacer trasbordo
        //  1. Desde la estación de inicio, buscar las estaciones con trasbordos en las líneas disponibles
        // Por cada línea, se hace un intento
        $routeData = [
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
            $routeData["originStation"]["lines"] = [$this->getLineData($line)];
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
                    // Se añaden las líneas en común a los datos de la ruta
                    $routeData["destinationStation"][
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
                        "order" => count($routeData["transfers"]) + 1,
                    ];
                    // Consigue los datos de cada línea en común
                    foreach ($stationsCommonLines as $line) {
                        array_push($data["lines"], $this->getLineData($line));
                    }
                    // Añade las líneas en común a la estación de destino
                    $routeData["destinationStation"]["lines"] = $data["lines"];
                    // Añade el transbordo los datos de la ruta
                    array_push($routeData["transfers"], $data);
                    return $routeData;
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
}

?>
