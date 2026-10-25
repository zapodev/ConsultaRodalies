<?php

// Información de los recursos
$linesInfo = [
    'R1' => [
        'url' => 'https://es.wikipedia.org/wiki/L%C3%ADnea_R1',
        'tableId' => 'mwzw'
    ]
];

function getPageDOMElement($linesInfo) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $linesInfo['R1']['url']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $html = curl_exec($ch);

    $page = new DOMDocument();
    $page->loadHTML($html);
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $linesInfo['R1']['url']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$html = curl_exec($ch);

$page = new DOMDocument();
$page->loadHTML($html);
$xpath = new DOMXPath($page);
$primerosTd = $xpath->query('//table[@id="'. $linesInfo['R1']['tableId']. '"]/tbody/tr/td[1]');

foreach ($primerosTd as $td) {
    $contenido = trim($td->textContent);
    echo $contenido . "\n";
}
/*
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($html === false) {
    echo 'cURL Error: ' . curl_error($ch);
} else {
    echo "HTTP Status: $httpCode\n";
    echo $html;
}
curl_close($ch);
*/