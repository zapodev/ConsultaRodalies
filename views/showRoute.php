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
    <div id="trip-info">
        <?php
        // Título
        $title = (isset($tripData)) ? 'Ruta encontrada' : 'Ruta no encontrada';
        echo '<h1 class="centered-text">'.$title.'</h1>';
        ?>
        <table class="trip-table">
            <thead>
                <tr>
                    <th class="table-title" colspan="4">Viaje</th>
                </tr>
                <tr class="table-categories">
                    <th>Origen</th>
                    <?php
                    if (isset($tripData['transfers'])) {
                        echo '<th>Transbordo</th>';
                    }
                    ?>
                    <th>Destino</th>
                </tr>
            </thead>
            <tbody id="trip-data" class="table-body">
                <tr>
                <?php
                // Estación de origen
                $tripLineNames = []; // Array general que almacena todos los nombres de las líneas para el viaje
                $lineNames = []; // Array temporal que almacena los nombres de las líneas de origen, trasbordo y destino
                echo '<td>'.
                    '<b>'.
                    $tripData['originStation']['data']['name'].
                    '</b>'.
                    '<br>'.
                    'Línea:'.
                    '<br>';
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
                        echo '<td>'.
                            '<b>'.
                            $transfer['station']['data']['name'].
                            '</b>'.
                            '<br>'.
                            'Línea:'.
                            '<br>';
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
                echo '<td>'.
                    '<b>'.
                    $tripData['destinationStation']['data']['name'].
                    '</b>'.
                    '<br>'.
                    'Línea:'.
                    '<br>';
                    foreach($tripData['destinationStation']['lines'] as $line) {
                            $lineNames[] = $line['short_name'];
                    }
                    echo implode(", ",array_unique($lineNames));
                    echo'</td>';
                // Añade los nombres de las línea que pasan en la estación de destino al array general SIN duplicados
                $tripLineNames['destinationStation'] = array_unique($lineNames);
                ?>
                </tr>
            </tbody>
        </table>
    </div>
    </div>
<script>
const homeButton = document.getElementById("home-button");

homeButton.addEventListener("click", (event) => {
  window.location.href = "HomeController.php";
});
</script>
</body>
</html>
