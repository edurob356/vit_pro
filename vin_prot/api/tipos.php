<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

// GET - Obtener tipos de prototipos
if ($method === 'GET') {
    $query = "SELECT t.*, COUNT(p.id) as total_prototipos 
              FROM tipos_prototipos t
              LEFT JOIN prototipos p ON t.id = p.tipo_id
              WHERE t.activo = 1
              GROUP BY t.id
              ORDER BY t.nombre";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $tipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode(["success" => true, "data" => $tipos]);
}
?>
