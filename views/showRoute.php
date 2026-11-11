<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Ruta</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/css/showRoute.css">
<body>
    <div class="container">
    <header>
        <h1>Consulta Rodalies</h1>
        <nav>
            <p id="home-button">Volver</p>
        </nav>
    </header>
    <div class="trip-info">
    <?php
    if (!empty($tripData)) {
        echo '
        <h1 class="centered-text">Ruta encontrada</h1>
        <table class="trip-table table">
            <thead class="box">
                <tr>
                    <th class="table-title" colspan="4">Viaje</th>
                </tr>
                <tr class="table-categories">
                    <th>Origen</th>';
                    if (isset($tripData['transfers'])) {
                        echo '<th>Transbordo</th>';
                    }
                echo '
                    <th>Destino</th>
                </tr>
            </thead>
            <tbody id="trip-data" class="table-body">
                <tr>';
                // Estación de origen
                $tripLineNames = []; // Array general que almacena todos los nombres de las líneas para el viaje
                $lineNames = []; // Array temporal que almacena los nombres de las líneas de origen, trasbordo y destino
                echo '<td>
                    <form action="../controllers/StationController.php" method="POST" style="display:inline">
                        <input type="hidden" name="stationToCheck" value="'. $tripData['originStation']['data']['id']. '">
                        <button type="submit" class="link">'. htmlspecialchars($tripData['originStation']['data']['name']). '</button>
                    </form>
                    </a>
                    <br>
                    Línea:
                    <br>';
                    foreach($tripData['originStation']['lines'] as $line) {
                        $lineNames[] = $line['short_name'];
                    }
                    echo implode(", ",array_unique($lineNames));
                    echo'</td>';
                // Añade los nombres de las líneas que pasan en la estación de origen al array general SIN duplicados
                $tripLineNames['originStation'] = array_unique($lineNames);
                // Si hay transbordo
                if (isset($tripData['transfers'])) {
                    $lineNames = [];
                    foreach($tripData['transfers'] as $transfer) {
                        echo '<td>
                            <form action="../controllers/StationController.php" method="POST" style="display:inline">
                                <input type="hidden" name="stationToCheck" value="'. $transfer['station']['data']['id']. '">
                                <button type="submit" class="link">'. htmlspecialchars($transfer['station']['data']['name']). '</button>
                            </form>
                            <br>
                            Línea:
                            <br>';
                        foreach($transfer['lines'] as $line) {
                            $lineNames[] = $line['short_name'];
                        }
                        echo implode(", ",array_unique($lineNames));
                        echo '</td>';
                    }
                    // Añade los nombres de las línea que pasan en la estación de trasbordo al array general SIN duplicados
                    $tripLineNames['transferStation'] = array_unique($lineNames);
                }
                // Estación de destino
                $lineNames = [];
                echo '<td>
                    <form action="../controllers/StationController.php" method="POST" style="display:inline">
                        <input type="hidden" name="stationToCheck" value="'. $tripData['destinationStation']['data']['id']. '">
                        <button type="submit" class="link">'. htmlspecialchars($tripData['destinationStation']['data']['name']). '</button>
                    </form>
                    <br>
                    Línea:
                    <br>';
                    foreach($tripData['destinationStation']['lines'] as $line) {
                            $lineNames[] = $line['short_name'];
                    }
                    echo implode(", ",array_unique($lineNames));
                    echo'</td>';
                // Añade los nombres de las línea que pasan en la estación de destino al array general SIN duplicados
                $tripLineNames['destinationStation'] = array_unique($lineNames);
                echo '
                </tr>
            </tbody>
        </table>
        </div>
        <div class="upcoming-trains">
            <table class="upcoming-trains-table table">
                <thead>
                    <tr>
                        <th colspan="3" class="table-title">Próximos trenes</th>
                    </tr>
                </thead>
                <tbody class="table-body" id="upcoming-trains">';
                if (!empty($upcomingTrains)) {
                    echo '
                    <tr class="table-categories">
                        <th>Ruta</th>
                        <th>Dirección</th>
                        <th>Hora</th>
                    </tr>';
                    foreach ($upcomingTrains as $upcomingTrain) {
                        echo '<tr>
                            <td><b>'. $upcomingTrain['short_name']. '</b></td>
                            <td>'. explode(' - ',$upcomingTrain['long_name'])[1] .'</td>
                            <td>'. $upcomingTrain['arrival_time']. '</td>
                        </tr>';
                    }
                } else {
                    echo '<tr>
                        <td>No hay trenes planificados para hoy</td>
                        </tr>';
                }
                echo '
                </tbody>
            </table>
        </div>';
    } else {
        echo '
        <h1 class="centered-text">Ruta no encontrada</h1>
        ';
    }
    ?>
    </div>
    <script src="../assets/js/homeButton.js"></script>
</body>
</html>
