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
            var_dump($notificationsData);
        ?>
    </div>
</body>
</html>
