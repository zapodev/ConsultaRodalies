<?php

require_once(__DIR__.'/../config/config.php');
require_once(__DIR__.'/../db/DBManager.php');

class LinesModel {
    private $lines;

    public function __construct() {
        $this->lines = array();
        $this->db = new DBManager();
    }

    public function getAllLinesShortName() {
        $db = new DBManager();
        $result = $db->query('SELECT DISTINCT short_name FROM routes');
        $linesShortNames = $db->fetchAllRows($result);
        return $linesShortNames;
    }

    public function getLineData($lineId)
    {
        $query = $this->db->prepare("SELECT * FROM routes WHERE id = :line_id");
        $query->bindParam(":line_id", $lineId, SQLITE3_TEXT);
        $result = $query->execute();
        $lineData = $this->db->fetchAllRows($result);
        return $lineData[0];
    }

}

?>
