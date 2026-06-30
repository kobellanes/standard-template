<?php
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', 1);

require __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/ControllerAPI.php';

header('Content-Type: application/json');

// main function
try{
    $input = json_decode(file_get_contents('php://input'), true);
    $method = $_SERVER['REQUEST_METHOD'];

    // ADD AND UPDATE FUNCTIONS
    if ($method === 'POST') {
        
    }   

    // DELETE FUNCTION
    if ($method === 'DELETE') {
       
    } 

    // FETCH FUNCTION
    if ($method === 'GET') {
        
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
    exit;
}

?>
