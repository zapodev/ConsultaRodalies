<?php

require_once(__DIR__.'/../../config/config.php');
require_once('DownloadResource.php');

class DownloadFomentoTransit extends DownloadResource implements DownloadStrategy {

    public function download() {
        $filePath = CACHE_DIR. $this->datasetName. '.zip';
        // Starts the connection
        try {
            $ch = curl_init($this->resourceURL);
            // Create the output file
            $outputFile = fopen($filePath, 'wb');
            // Set outputFile as the output file
            curl_setopt($ch, CURLOPT_FILE, $outputFile);
            // Execute the request
            curl_exec($ch);
            // Close the connections
            curl_close($ch);
            fclose($outputFile);
            // Unzip the outputfile
            $this->unzipFile($filePath);
            // Delete the configuration file
            unlink($filePath);
            shell_exec(__DIR__. '/../../utils/scripts/convert_txt_to_csv.sh');
        } catch(Exception $e) {
            $logFile = fopen(ERROR_LOG_PATH,'w+');
            fwrite($logFile, $e);
            fclose($logFile);
        }
    }

    private function unzipFile($filePath) {
        $zip = new ZipArchive;
        $res = $zip->open($filePath);
        if ($res == TRUE) {
            $zip->extractTo(CACHE_DIR. $this->datasetName);
            $zip->close();
        }
    }
}

?>