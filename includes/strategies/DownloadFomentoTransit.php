<?php

require_once(__DIR__.'/../../config/config.php');
require_once('DownloadResource.php');

class DownloadFomentoTransit extends DownloadResource implements DownloadStrategy {

    public function download() {
        $fileDir = CACHE_DIR. $this->datasetName;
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
            // Unzip the output files
            // shell_exec("unzip -q {$filePath} {$filesToExtract} -d {$fileDir}");
            shell_exec("unzip -q {$filePath} -d {$fileDir}");
            $this->unzipFile($fileDir, $filePath);
            // Delete the configuration file
            unlink($filePath);
            shell_exec(__DIR__. '/../../utils/scripts/bash/convert_txt_to_csv.sh');
            shell_exec(__DIR__. '/../../utils/scripts/bash/format_trips_csv.sh');
        } catch(Exception $e) {
            $logFile = fopen(ERROR_LOG_PATH,'w+');
            fwrite($logFile, $e);
            fclose($logFile);
        }
    }

    private function unzipFile($fileDir, $filePath) {
        $zip = new ZipArchive;
        $res = $zip->open($filePath);
        if ($res == TRUE) {
            $zip->extractTo($fileDir);
            $zip->close();
        }
    }
}

?>
