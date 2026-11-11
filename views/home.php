<!DOCTYPE html>
<html lang="en">
    <meta charset="UTF-8">
    <title>Consulta Rodalies</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/css/home.css">
        <!-- Por Joan M. Borràs (<a href="https://ca.wikipedia.org/wiki/Usuari:Ebrenc" class="extiw" title="ca:Usuari:Ebrenc">ebrenc</a>), <a href="https://creativecommons.org/licenses/by-sa/2.5" title="Creative Commons Attribution-Share Alike 2.5">CC BY-SA 2.5</a>, <a href="https://commons.wikimedia.org/w/index.php?curid=1683167">Enlace</a> -->
<body>
    <div class="container">
    <header>
        <h1>Consulta Rodalies</h1>
        <nav>
            <p id="map-button">Ver mapa</p>
        </nav>
    </header>
    <div class='trip-selector box'>
        <h2>Selecciona tu trayecto</h2>
        <br>
        <form action="../controllers/TripController.php" method="POST" name="tripForm">
            <label for='originStationID'>Desde:</label>
            <select name="originStation" id="originStation">
            <?php foreach ($stationsData as $station) {
                echo '<option value="' .
                    $station["id"] .
                    '">' .
                    $station["name"] .
                    "</option>";
            } ?>
            </select>
            <label for='destinationStation'>Hasta:</label>
            <select name="destinationStation" id="destinationStation">
            <?php foreach ($stationsData as $station) {
                echo '<option value="' .
                    $station["id"] .
                    '">' .
                    $station["name"] .
                    "</option>";
            } ?>
            </select>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <div class="station-checker-selector box">
        <h2>Consulta una estación</h2>
        <form action="../controllers/StationController.php" method="POST" name="tripForm">
            <select name="stationToCheck" id="stationToCheck">
            <?php foreach ($stationsData as $station) {
                echo '<option value="' .
                    $station["id"] .
                    '">' .
                    $station["name"] .
                    "</option>";
            } ?>
            </select>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <div class="vehicle-positions-selector box">
        <h2>Ubicación de los vehículos</h2>
        <br>
        <h3>Selecciona la línea que quieras consultar</h3>
        <br>
        <form action="../controllers/LineController.php" method="POST" name="lineForm">
            <label for="lineID">Línea:</label>
            <select name="lineName" id="lineName">
            <?php
                foreach($linesShortName as $line) {
                echo '<option value="'.
                    $line['short_name'].
                    '">'.
                    $line['short_name'].
                    "</option>";
                }

            ?>
            </select>
            <button type="submit">Enviar</button>
        </form>
    </div>
    <div class="notifications box">
        <h2>Notificaciones</h2>
        <div class="carousel">
            <div class="group">
                <?php foreach ($notificationsData as $notification) {
                    echo '
                    <div class="card">
                        <div class="notification">
                            <p>'. $notification["descriptionTextCas"]. '</p>
                            <p>'. $notification["descriptionTextCat"]. '</p>
                        </div>
                    </div>
                    <br>';
                } ?>
            </div>
            <div aira-hidden class="group">
                <?php foreach ($notificationsData as $notification) {
                    echo '
                    <div class="card">
                        <div class="notification">
                            <p>'. $notification["descriptionTextCas"]. '</p>
                            <p>'. $notification["descriptionTextCat"]. '</p>
                        </div>
                    </div>
                    <br>';
                } ?>
            </div>
        </div>
    </div>
<script>
const homeButton = document.getElementById("map-button");

homeButton.addEventListener("click", (event) => {
    window.location.href = "https://rodalies.gencat.cat/web/.content/00_home/04_mapes/mapa_xarxa_rodalies_catalunya.pdf";
});
</script>
</body>
</html>
