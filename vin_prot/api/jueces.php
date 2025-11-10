<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// GET - Obtener jueces
if ($method === 'GET') {
    $query = "SELECT id, nombre, email, especialidad, fecha_registro FROM usuarios WHERE rol = 'juez' AND activo = 1 ORDER BY nombre";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $jueces = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Contar asignaciones por juez
    foreach ($jueces as &$juez) {
        $query_count = "SELECT COUNT(*) as total FROM asignaciones WHERE juez_id = :juez_id";
        $stmt_count = $db->prepare($query_count);
        $stmt_count->bindParam(":juez_id", $juez['id']);
        $stmt_count->execute();
        $count = $stmt_count->fetch(PDO::FETCH_ASSOC);
        $juez['prototipos_asignados'] = $count['total'];
    }
    
    http_response_code(200);
    echo json_encode(["success" => true, "data" => $jueces]);
}

// POST - Asignar jueces a prototipo
if ($method === 'POST') {
    if (!empty($data->prototipo_id) && !empty($data->jueces) && is_array($data->jueces)) {
        // Verificar que se asignen exactamente 3 jueces
        if (count($data->jueces) !== 3) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Debe asignar exactamente 3 jueces por prototipo"]);
            exit;
        }
        
        $db->beginTransaction();
        
        try {
            // Eliminar asignaciones previas
            $query_delete = "DELETE FROM asignaciones WHERE prototipo_id = :prototipo_id";
            $stmt_delete = $db->prepare($query_delete);
            $stmt_delete->bindParam(":prototipo_id", $data->prototipo_id);
            $stmt_delete->execute();
            
            // Insertar nuevas asignaciones
            $query = "INSERT INTO asignaciones (prototipo_id, juez_id) VALUES (:prototipo_id, :juez_id)";
            $stmt = $db->prepare($query);
            
            foreach ($data->jueces as $juez_id) {
                $stmt->bindParam(":prototipo_id", $data->prototipo_id);
                $stmt->bindParam(":juez_id", $juez_id);
                $stmt->execute();
            }
            
            // Actualizar estado del prototipo
            $query_update = "UPDATE prototipos SET estado = 'en_evaluacion' WHERE id = :prototipo_id";
            $stmt_update = $db->prepare($query_update);
            $stmt_update->bindParam(":prototipo_id", $data->prototipo_id);
            $stmt_update->execute();
            
            $db->commit();
            
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Jueces asignados exitosamente"]);
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al asignar jueces: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    }
}
?>
