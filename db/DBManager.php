<?php

require_once __DIR__. '/../config/config.php';

class DBManager extends SQLite3 {

    function __construct() {
        $this->open(DB_PATH);
    }

    public function fetchAllRows($result) {
        $data = array();
        while ($res = $result->fetchArray(SQLITE3_ASSOC)) {
            array_push($data, $res);
        }
        return $data;
    }

}

?>
