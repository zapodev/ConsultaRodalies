<?php

require_once(__DIR__.'/../config/config.php');
require_once(__DIR__.'/../db/DBManager.php');

class LinesModel {

    public function __construct() {}

    public function getAllLinesShortName() {
        $db = new DBManager();
        $result = $db->query('SELECT DISTINCT short_name FROM routes');
        $linesShortNames = $db->fetchAllRows($result);
        return $linesShortNames;
    }

}

?>
