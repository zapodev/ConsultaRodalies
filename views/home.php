<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Consulta Rodalies</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/css/home.css">
<body>
    <div id='trip-selector'>
        <h1>Consulta Rodalies</h1>
        <h3>Selecciona tu trayecto</h3>
        <form action="../controllers/TripController.php" method="POST">
            <label for='originStationID'>Desde:</label>
            <select name="originStation" id="originStation">
            <?php
                foreach($stationsData as $station) {
                    echo '<option value="'. $station['id']. '">'. $station['name']. '</option>';
                }
            ?>
            </select>

            <label for='destinationStation'>Hasta:</label>
            <select name="destinationStation" id="destinationStation">
            <?php
                foreach($stationsData as $station) {
                    echo '<option value="'. $station['id']. '">'. $station['name']. '</option>';
                }
            ?>
            </select>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <div>
        <h2>Incidencias y avisos</h2>
        <?php
            foreach($notificationsData as $notification) {
                echo '<div class="notification">
                        <p>'. $notification['descriptionTextCas']. '</p>
                        <p>'. $notification['descriptionTextCat']. '</p>
                    </div>
                    <br>';
            }
        ?>
    </div>
</body>
</html>
