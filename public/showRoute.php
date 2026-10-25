<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
}
echo $_POST["originStation"]. '<br>'.$_POST["destinationStation"];

?>