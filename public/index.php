<?php

$page = $_GET['page'] ?? 'inicio';
if ($page === 'inicio') {
    //include '../controllers/StationsController.php';
    require('../controllers/StationsController.php');

}

?>