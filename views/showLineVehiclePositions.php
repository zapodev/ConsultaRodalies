<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Ubicación de vehículos</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/css/showLineVehiclePositions.css">
<body>
    <div class="container">
    <header>
        <h1>Consulta Rodalies</h1>
        <nav>
            <p id="home-button">Inicio</p>
        </nav>
    </header>
    <h1>Ubicación de los trenes de la línea <?php echo $lineName; ?></h1>
    <div class="carousel-grid">
        <button class="slide-arrow" id="slide-arrow-prev">
            &#8249;
        </button>
        <div class="carousel" id="carousel">
            <?php
                if (!$lineVehiclesData) {
                    echo "<h3>No hay vehículos de esta línea circulando por el momento.</h3>";
                    exit();
                }
                foreach($lineVehiclesData as $vehicleData) {
                    echo '
                    <table class="vehicle-table">
                        <thead class="table-header">
                            <tr>
                                <th colspan="4">'. $vehicleData->id. '</th>
                            </tr>
                        </thead>
                        <tbody class="table-category">
                            <tr>
                                <th class="table-title">Id vehículo</th>
                                <td>'. $vehicleData->vehicle->vehicle->id. '</td>
                                <th class="table-title">Etiqueta</th>
                                <td>'. $vehicleData->vehicle->vehicle->label. '</td>
                            </tr>
                        </tbody>
                        <tbody class="table-category">
                            <tr class="table-category-title">
                                <th colspan="4">Posición</th>
                            </tr>
                            <tr class="table-category-row">
                                <th class="table-title">Latitud</th>
                                <td>'. $vehicleData->vehicle->position->latitude. '</td>
                                <th class="table-title">Longitud</th>
                                <td>'. $vehicleData->vehicle->position->longitude. '</td>
                            </tr>
                        </tbody>
                        <tbody class="table-category">
                            <tr class="table-category-title">
                                <th colspan="4">Ruta</th>
                            </tr>
                            <tr class="table-category-row">
                                <th class="table-title">Id ruta</th>
                                <td>'. $vehicleData->vehicle->route->routeId. '</td>
                                <th class="table-title">Id viaje</th>
                                <td>'. $vehicleData->vehicle->trip->tripId. '</td>
                            </tr>
                            <tr class="table-category-row">
                                <th class="table-title">Nombre ruta</th>
                                <td colspan="3">'. $vehicleData->vehicle->route->routeName. '</td>
                            </tr>
                        </tbody>
                        <tbody class="table-category">
                        <tr class="table-category-title">
                            <th colspan="4">Parada</th>
                        </tr>
                        <tr class="table-category-row">
                            <th class="table-title">Estado</th>
                            <td>'. $vehicleData->vehicle->currentStatus. '</td>
                            <th class="table-title">Id estación</th>
                            <td>'. $vehicleData->vehicle->stop->stationId. '</td>
                        </tr>
                        <tr class="table-category-row">
                            <th class="table-title">Nombre estación</th>
                            <td colspan="3">'. $vehicleData->vehicle->stop->stationName. '</td>
                        </tr>
                        </tbody>
                    </tbody>
                    </table>
                    ';
                    echo "<br>";
                }
            ?>
        </div>
        <button class="slide-arrow" id="slide-arrow-next">
            &#8250;
        </button>
    </div>
    </div>
    <script>
    const homeButton = document.getElementById("home-button");

    homeButton.addEventListener("click", (event) => {
      window.location.href = "HomeController.php";
    });
    </script>
    <script src="../assets/js/carousel.js" type="text/javascript"></script>
</body>
</html>
