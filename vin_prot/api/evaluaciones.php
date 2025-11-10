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

// GET - Obtener evaluaciones
if ($method === 'GET') {
    $prototipo_id = isset($_GET['prototipo_id']) ? $_GET['prototipo_id'] : null;
    $juez_id = isset($_GET['juez_id']) ? $_GET['juez_id'] : null;
    
    if ($prototipo_id && $juez_id) {
        // Obtener evaluación específica de un juez para un prototipo
        $query = "SELECT e.*, u.nombre as juez_nombre
                  FROM evaluaciones e
                  INNER JOIN usuarios u ON e.juez_id = u.id
                  WHERE e.prototipo_id = :prototipo_id AND e.juez_id = :juez_id";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":prototipo_id", $prototipo_id);
        $stmt->bindParam(":juez_id", $juez_id);
        $stmt->execute();
        $evaluacion = $stmt->fetch(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode(["success" => true, "data" => $evaluacion]);
    } elseif ($prototipo_id) {
        // Obtener todas las evaluaciones de un prototipo
        $query = "SELECT e.*, u.nombre as juez_nombre
                  FROM evaluaciones e
                  INNER JOIN usuarios u ON e.juez_id = u.id
                  WHERE e.prototipo_id = :prototipo_id
                  ORDER BY e.fecha_evaluacion";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":prototipo_id", $prototipo_id);
        $stmt->execute();
        $evaluaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calcular promedio
        $query_avg = "SELECT AVG(puntaje) as promedio FROM evaluaciones WHERE prototipo_id = :prototipo_id";
        $stmt_avg = $db->prepare($query_avg);
        $stmt_avg->bindParam(":prototipo_id", $prototipo_id);
        $stmt_avg->execute();
        $promedio = $stmt_avg->fetch(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode([
            "success" => true, 
            "data" => $evaluaciones,
            "promedio" => round($promedio['promedio'], 2)
        ]);
    } elseif ($juez_id) {
        // Obtener prototipos asignados a un juez
        $query = "SELECT p.*, t.nombre as tipo_nombre, t.color as tipo_color,
                  e.puntaje, e.id as evaluacion_id,
                  (SELECT COUNT(*) FROM evaluaciones WHERE prototipo_id = p.id) as evaluaciones_completadas
                  FROM prototipos p
                  INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
                  INNER JOIN asignaciones a ON p.id = a.prototipo_id
                  LEFT JOIN evaluaciones e ON p.id = e.prototipo_id AND e.juez_id = :juez_id
                  WHERE a.juez_id = :juez_id2
                  ORDER BY p.nombre";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":juez_id", $juez_id);
        $stmt->bindParam(":juez_id2", $juez_id);
        $stmt->execute();
        $prototipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode(["success" => true, "data" => $prototipos]);
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Parámetros insuficientes"]);
    }
}

// POST - Guardar evaluación
if ($method === 'POST') {
    if (!empty($data->prototipo_id) && !empty($data->juez_id) && isset($data->puntaje)) {
        try {
            $query = "INSERT INTO evaluaciones (prototipo_id, juez_id, puntaje, comentarios)
                      VALUES (:prototipo_id, :juez_id, :puntaje, :comentarios)
                      ON DUPLICATE KEY UPDATE puntaje = :puntaje2, comentarios = :comentarios2";
            
            $stmt = $db->prepare($query);
            $comentarios = isset($data->comentarios) ? $data->comentarios : null;
            
            $stmt->bindParam(":prototipo_id", $data->prototipo_id);
            $stmt->bindParam(":juez_id", $data->juez_id);
            $stmt->bindParam(":puntaje", $data->puntaje);
            $stmt->bindParam(":comentarios", $comentarios);
            $stmt->bindParam(":puntaje2", $data->puntaje);
            $stmt->bindParam(":comentarios2", $comentarios);
            $stmt->execute();
            
            // Verificar si todos los jueces han evaluado (3 jueces)
            $query_check = "SELECT COUNT(DISTINCT juez_id) as jueces_evaluados 
                           FROM evaluaciones 
                           WHERE prototipo_id = :prototipo_id";
            $stmt_check = $db->prepare($query_check);
            $stmt_check->bindParam(":prototipo_id", $data->prototipo_id);
            $stmt_check->execute();
            $check = $stmt_check->fetch(PDO::FETCH_ASSOC);
            
            if ($check['jueces_evaluados'] >= 3) {
                $query_update = "UPDATE prototipos SET estado = 'evaluado' WHERE id = :prototipo_id";
                $stmt_update = $db->prepare($query_update);
                $stmt_update->bindParam(":prototipo_id", $data->prototipo_id);
                $stmt_update->execute();
            }
            
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Evaluación guardada exitosamente"]);
        } catch (Exception $e) {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al guardar evaluación: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    }
}
?>
