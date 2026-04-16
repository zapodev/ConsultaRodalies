<?php

require_once(__DIR__.'/../../config/config.php');
require_once('DownloadResource.php');

class DownloadStations extends DownloadResource implements DownloadStrategy{

    public function download() {
        $url = $this->getResourceID($this->resourceURL);
        $page = file_get_contents($url); // Get content from $url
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
    // Helper functions

    private function getResourceID($resourceURL) {
        $page = file_get_contents($resourceURL);
        $temporalFilePath = CACHE_DIR. 'resourceIDTemp.html';
        if (!file_exists($temporalFilePath)) {
            $file = fopen($temporalFilePath, 'w');
            fwrite($file,$page);
            fclose($file);
        }

        $doc = new DOMDocument();
        $doc->loadHTMLFile($temporalFilePath);
        $links = $doc->getElementsByTagName('a');
        $resourceID = $this->findResourceID($links);
        $finalURL = 'https://data.renfe.com/datastore/dump/'. $resourceID. '?format=json';

        // Delete the temporal data
        unlink($temporalFilePath);

        return $finalURL;
    }

    private function findResourceID($links) {
        $resourceID = '';
        foreach ($links as $link) {
            // Primero buscar si el recurso tiene ".json" en el atributo "title"
            $url = $link->getAttribute('href');
            if (str_contains($url,'/dataset/estaciones-rodalies-barcelona/resource/')) {
                $resourceIDPosition = strrpos($url,'resource') + 9;
                $resourceID = substr($url, $resourceIDPosition);
                return $resourceID;
            }
        }
    }
}
?>