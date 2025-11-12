<?php
$file = "bibliotheque.txt";

if(!file_exists($file)){
    die("Fichier introuvable.");
}

$lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$tab = [];
foreach($lines as $l){
    $info = explode("^", $l);
    $tab[] = [
        "titre" => $info[0],
        "auteur" => $info[1],
        "langue" => $info[2],
        "date_parution" => $info[3],
        "editeur" => $info[4],
        "date_impression" => $info[5],
        "nb_pages" => $info[6]
    ];
}

$type = $_GET['type'] ?? 'csv';

if($type == 'csv'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="bibliotheque.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, array_keys($tab[0])); // Header
    foreach($tab as $row){
        fputcsv($output, $row);
    }
    fclose($output);
} elseif($type == 'json'){
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="bibliotheque.json"');
    echo json_encode($tab, JSON_PRETTY_PRINT);
} else {
    die("Type non supporté.");
}
