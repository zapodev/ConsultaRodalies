<?php
require_once(__DIR__.'/../../config/config.php');
require_once('DownloadResource.php');

class DownloadVehiclePositions extends DownloadResource implements DownloadStrategy {

    public function download() {
        $page = file_get_contents($this->resourceURL);
        if (!$page) {
            $file = fopen(ERROR_LOG_PATH,'w+');
            fwrite($file,'Download failed!');
        } else {
            // Place the information from $page in a blank document
            $filePath = CACHE_DIR. $this->datasetName. '.json';
            $file = fopen($filePath,'w+');
            fwrite($file,$page);
            fclose($file);
        }
    }
}

?>