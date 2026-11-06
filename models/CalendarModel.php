<?php

require_once(__DIR__.'/../db/DBManager.php');

class CalendarModel {

    public function __construct() {
        $this->db = new DBManager();
    }

    public function getDayCode() {
        // El dayCode siempre será la fecha (Y-m-d) pero sin los guiones
        $date = date('Y-m-d');
        $startDate = str_replace('-','',$date);
        $query = $this->db->prepare('
            SELECT service_id
            FROM v_calendar_rodalies
            WHERE start_date = :start_date
        ');
        $query->bindParam(':start_date', $startDate, SQLITE3_TEXT);
        $result = $query->execute();
        $dayCodeArray = $this->db->fetchAllRows($result);
        $dayCode = $dayCodeArray[0]['service_id'];
        return $dayCode;
    }

}

?>
