<?php

require_once __DIR__. '/../config/config.php';

class db extends SQLite3{
    function __construct() {
        $this->open(DB_PATH);
    }
}

?>