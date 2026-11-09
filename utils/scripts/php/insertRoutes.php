<?php

require_once(__DIR__.'/../../../config/config.php');
require_once(__DIR__.'/../../../includes/logger.php');
require_once(__DIR__.'/../../../db/DBManager.php');

$file = fopen(CACHE_DIR. 'fomento_transit/routes.csv', 'r');
if (!$file) {
  $logger = new logger();
  $logger->error('routes.csv does not exist');
  exit;
}

//$line is an array of the csv elements
$db = new DBManager();
while (($line = fgetcsv($file)) !== FALSE) {
  $trimmedLine = array_map('trim', $line);
  if (str_starts_with($trimmedLine[1], 'R')) {
    $query = $db->prepare('
      INSERT INTO routes (id,short_name,long_name,type,color,text_color)
      VALUES (:id,:short_name,:long_name,:type,:color,:text_color)');
    // Bind params
    $query->bindParam(':id',$trimmedLine[0]);
    $query->bindParam(':short_name',$trimmedLine[1]);
    $query->bindParam(':long_name',$trimmedLine[2]);
    $query->bindParam(':type',$trimmedLine[3]);
    $query->bindParam(':color',$trimmedLine[4]);
    $query->bindParam(':text_color',$trimmedLine[5]);
    // Execute the query
    $query->execute();
  }
}
fclose($file);

?>
