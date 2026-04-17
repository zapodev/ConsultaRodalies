<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Consulta Rodalies</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
<body>
    <div>
        <form action="showRoute.php" method="POST">
            <h1>Consulta Rodalies</h1>
            <h3>Selecciona tu trayecto</h3>
            <label for='originStationID'>Desde:</label>
            <select name="originStation" id="originStation">
            <?php
                foreach($stationsData['records'] as $station) {
                    echo '<option value="'. $station[1]. '">'. $station[2]. '</option>';
                }
            ?>
            </select>
            <br>
            <label for='destinationStation'>Hasta:</label>
            <select name="destinationStation" id="destinationStation">
            <?php
                foreach($stationsData['records'] as $station) {
                    echo '<option value="'. $station[1]. '">'. $station[2]. '</option>';
                }
            ?>
            </select>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <div>
        <h2>Incidencias y avisos</h2>
        <?php
            $validRoutes = [
                'R1',
                'R2',
                'R2S',
                'R3',
                'R4',
                'R7',
                'R8',
                'R11',
                'R13',
                'R14',
                'R15',
                'R16',
                'R17',
                'RG1',
                'RT1',
                'RT2',
                'RL3',
                'RL4'
                ];
            $entities = $notificationsData['entity'];
            foreach ($entities as $entity) {
                $alertId = $entity['id'];
                $alert = $entity['alert'];
                $routes = $alert['informedEntity'];
                foreach($routes as $route) {
                    foreach($validRoutes as $validRoute) {
                        if (str_ends_with($route['routeId'], $validRoute)) {
                            var_dump($entity['id']);
                            var_dump($alert['descriptionText']['translation'][0]['text']);
                            var_dump($alert['descriptionText']['translation'][1]['text']);
                            echo '<br>';
                            echo '<br>';
                            continue 3;
                        }
                    }
                }
            }
        ?>
    </div>
</body>
</html>
