<?php

require_once(__DIR__.'/../../config/config.php');
require_once(__DIR__.'/../interfaces/DownloadStrategy.php');

class ResourceManager {
    private $strategy;

    // Se indica la estrategia a usar (qué recurso debe descargar)
    public function setStrategy(DownloadStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function fetch() {
        if (!$this->strategy) {
            throw new Exception("No se ha indicado ninguna estrategia de descarga");
        }
        // Descarga el recurso
        return $this->strategy->download();
    }
}
?>