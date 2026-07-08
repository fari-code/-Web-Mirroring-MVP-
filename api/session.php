<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "message" => "Méthode non autorisée"
    ]);

    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'generate') {

    $sessionId = 'iwaju-api-' . random_int(10000, 99999);

    echo json_encode([
        "status" => "success",
        "data" => [
            "room" => $sessionId
        ]
    ]);

    exit;
}

http_response_code(400);

echo json_encode([
    "status" => "error",
    "message" => "Action inconnue"
]);