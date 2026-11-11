<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Próximas salidas</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/css/showStationSchedules.css">
<body>
    <div class="container">
    <header>
        <h1>Consulta Rodalies</h1>
        <nav>
            <p id="home-button">Volver</p>
        </nav>
    </header>
    <?php
    if (!empty($upcomingTrains)) {
        echo '
        <div class="upcoming-trains">
            <h2 class="centered-text">'. $stationData['name']. '</h2>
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
                                <td>'. strtoupper(explode(' -',$upcomingTrain['long_name'])[1]) .'</td>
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
            </div>
            </div>';
        } else {
            echo '
            <h2 class="centered-text">Por el momento hay trenes para esta estación</h2>';
        }
    ?>
        <script src="../assets/js/homeButton.js"></script>
    </body>
</html>
