<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
}
echo $_POST["originStationID"]. '<br>'.$_POST["destinationStationID"];

?>