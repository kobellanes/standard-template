<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../../../conn/ControllerAPI.php';
require_once __DIR__ . '/../../../Helpers/Auth.php';

// Uncomment if you want authentication.
// requireLogin();

$db = (new ConnectionDatabase())->db();

$input = json_decode(file_get_contents('php://input'), true);

$itemId = (int)($_POST['id'] ?? 0);

// error_log("Deleting item with ID: $itemId");

if ($itemId <= 0) {

    header('Location: /standard-template/home');
    exit;

}

$stmt = $db->prepare("
    DELETE FROM items
    WHERE id = ?
");

$stmt->execute([$itemId]);


header('Location: /standard-template/home');
exit;