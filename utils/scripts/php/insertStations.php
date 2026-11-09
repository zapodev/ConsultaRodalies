<?php

require_once(__DIR__.'/../../../config/config.php');
require_once(__DIR__.'/../../../includes/logger.php');
require_once(__DIR__.'/../../../db/DBManager.php');

// Comprueba que existan los archivos con las estaciones
if (!file_exists(CACHE_DIR. 'estaciones-listado-completo.json') ||
  !file_exists(CACHE_DIR. 'estaciones-listado-completo.json')) {
  $logger = new logger();
  $logger->error('stations.json does not exist');
  exit;
  }

$db = new DBManager();
$stations = getMergedStations();
// Selecciona solo las provincias de Catalunya
$validProvinces = [
  'BARCELONA', 'TARRAGONA', 'GIRONA', 'LLEIDA',
  'Barcelona', 'Tarragona', 'Girona', 'Lleida'
  ];
foreach($stations['records'] as $station) {
    if(!in_array($station[8], $validProvinces)) {
        continue;
    }
  // Inserta las estaciones
  $query = $db->prepare('
    INSERT INTO stations (
      id,
      name,
      latitude,
      address,
      postal_code,
      population,
      province)
    VALUES (
      :id,
      :name,
      :latitude,
      :address,
      :postal_code,
      :population,
      :province)
  ');
  // Rellena los campos
  $query->bindParam(':id', $station[1]);
  $query->bindParam(':name', $station[2]);
  $query->bindParam(':latitude', $station[3]);
  $query->bindParam(':length', $station[4]);
  $query->bindParam(':address', $station[5]);
  $query->bindParam(':postal_code', $station[6]);
  $query->bindParam(':population', $station[7]);
  $population = strtoupper($station[8]);
  $query->bindParam(':province', $population);
  // Inserta los datos
  $query->execute();
}

function getMergedStations() {
  // Almacena la información de los archivos
  $stations = json_decode(file_get_contents(CACHE_DIR. 'estaciones-listado-completo.json'), true);
  $barcelonaStations = json_decode(file_get_contents(CACHE_DIR. 'estaciones-rodalies-barcelona.json'),true);
  // Se crea un nuevo array con los campos en común
  $stationsMerged = ['fields'=>$stations['fields'],'records'=>[]];
  // Se fusiona el campo 'records' de los dos arrays
  $stationsMerged['records'] = array_merge($stations['records'],$barcelonaStations['records']);
  return $stationsMerged;
}

?>
