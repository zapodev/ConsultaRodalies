<?php
// Clase abstracta de la que heredan las demás estrategias

abstract class DownloadResource {
    protected $resourceURL;
    protected $datasetName;

    public function __construct($resourceURL, $datasetName) {
        $this->resourceURL = $resourceURL;
        $this->datasetName = $datasetName;
    }

    abstract public function download();
}

?>