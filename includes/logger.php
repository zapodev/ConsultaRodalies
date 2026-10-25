<?php

require_once(__DIR__.'/../config/config.php');

class Logger {
    private $logFile;

    public function error($message) {
        $this->write($message, 'ERROR');
    }

    private function write($message, $type) {
        // Evalúa el tipo
        switch($type) {
            case 'ERROR';
            $this->logFile = ERROR_LOG_PATH;
        }

        // Escribe el mensaje de log
        $file = fopen($this->logFile, 'a+');
        fwrite($file, $message.PHP_EOL);
        fclose($file);        
    }
}

?>