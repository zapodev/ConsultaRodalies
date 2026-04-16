<?php

// Cada estrategia debe tener un método que permita descargar el recurso

interface DownloadStrategy {
    public function download();
}

?>