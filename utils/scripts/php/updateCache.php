<?php

require(__DIR__.'/../../../includes/core/ResourceManager.php');
require(__DIR__.'/../../../includes/strategies/DownloadVehiclePositions.php');
require(__DIR__.'/../../../includes/strategies/DownloadStations.php');
require(__DIR__.'/../../../includes/strategies/DownloadNotifications.php');
require(__DIR__.'/../../../includes/strategies/DownloadFomentoTransit.php');
require_once __DIR__ . "/../../../config/config.php";

downloadStations();
downloadVehiclePositions();
downloadNotifications();
downloadFomentoTransit();

// Ejecuta los scripts de PHP necesarios
//shell_exec('php '. __DIR__. '/insertRoutes.php');
//shell_exec('php '. __DIR__. '/insertStations.php');
// Ejecuta los scripts de SQL
shell_exec('sqlite3 '. DB_PATH. ' ".read ../sql/import_stop_times.sql"');
shell_exec('sqlite3 '. DB_PATH. ' ".read ../sql/import_trips.sql"');
shell_exec('sqlite3 '. DB_PATH. ' ".read ../sql/import_calendar.sql"');
shell_exec('sqlite3 '. DB_PATH. ' ".read ../sql/update_stations.sql"');

function downloadStations() {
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

function downloadVehiclePositions() {
    $manager = new ResourceManager();
    $manager->setStrategy(new DownloadVehiclePositions(
        'https://gtfsrt.renfe.com/vehicle_positions.json',
        'vehicle_positions'));
    $manager->fetch();
}

function downloadNotifications() {
    $manager = new ResourceManager();
    $manager->setStrategy(new DownloadNotifications(
    'https://gtfsrt.renfe.com/alerts.json',
    'alerts'));
    $manager->fetch();
}

function downloadFomentoTransit() {
    $manager = new ResourceManager();
    $manager->setStrategy(new downloadFomentoTransit(
    'https://ssl.renfe.com/ftransit/Fichero_CER_FOMENTO/fomento_transit.zip',
    'fomento_transit'));
    $manager->fetch();
}

?>
