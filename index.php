<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/controllers/NaiveBayesController.php';

$controller = new NaiveBayesController();
$output = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [
        'Outlook' => $_POST['Outlook'],
        'Temperature' => $_POST['Temperature'],
        'Humidity' => $_POST['Humidity'],
        'Windy' => $_POST['Windy'] === 'true'
    ];
    $output = $controller->predict($input);
}

require __DIR__ . '/views/form.php';
