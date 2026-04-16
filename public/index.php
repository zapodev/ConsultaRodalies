<?php

$page = $_GET['page'] ?? 'inicio';
if ($page === 'inicio') {
    //include '../controllers/StationsController.php';
    require_once('../controllers/StationsController.php');

}

?>