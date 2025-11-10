<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

// GET - Obtener prototipos
if ($method === 'GET') {
    $tipo_id = isset($_GET['tipo_id']) ? $_GET['tipo_id'] : null;
    $estado = isset($_GET['estado']) ? $_GET['estado'] : null;
    
    $query = "SELECT p.*, t.nombre as tipo_nombre, t.color as tipo_color,
              (SELECT COUNT(*) FROM asignaciones WHERE prototipo_id = p.id) as jueces_asignados,
              (SELECT COUNT(DISTINCT juez_id) FROM evaluaciones WHERE prototipo_id = p.id) as jueces_evaluados
              FROM prototipos p
              INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
              WHERE 1=1";
    
    if ($tipo_id) {
        $query .= " AND p.tipo_id = :tipo_id";
    }
    if ($estado) {
        $query .= " AND p.estado = :estado";
    }
    
    $query .= " ORDER BY p.fecha_registro DESC";
    
    $stmt = $db->prepare($query);
    
    if ($tipo_id) {
        $stmt->bindParam(":tipo_id", $tipo_id);
    }
    if ($estado) {
        $stmt->bindParam(":estado", $estado);
    }
    
    $stmt->execute();
    $prototipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Obtener integrantes para cada prototipo
    foreach ($prototipos as &$prototipo) {
        $query_int = "SELECT * FROM integrantes WHERE prototipo_id = :prototipo_id";
        $stmt_int = $db->prepare($query_int);
        $stmt_int->bindParam(":prototipo_id", $prototipo['id']);
        $stmt_int->execute();
        $prototipo['integrantes'] = $stmt_int->fetchAll(PDO::FETCH_ASSOC);
    }
    
    http_response_code(200);
    echo json_encode(["success" => true, "data" => $prototipos]);
}

// POST - Crear nuevo prototipo
if ($method === 'POST') {
    if (!empty($data->nombre) && !empty($data->tipo_id)) {
        $db->beginTransaction();
        
        try {
            $query = "INSERT INTO prototipos (nombre, descripcion, tipo_id, objetivo) VALUES (:nombre, :descripcion, :tipo_id, :objetivo)";
            $stmt = $db->prepare($query);
            
            $descripcion = isset($data->descripcion) ? $data->descripcion : null;
            $objetivo = isset($data->objetivo) ? $data->objetivo : null;
            
            $stmt->bindParam(":nombre", $data->nombre);
            $stmt->bindParam(":descripcion", $descripcion);
            $stmt->bindParam(":tipo_id", $data->tipo_id);
            $stmt->bindParam(":objetivo", $objetivo);
            
            $stmt->execute();
            $prototipo_id = $db->lastInsertId();
            
            // Insertar integrantes
            if (isset($data->integrantes) && is_array($data->integrantes)) {
                $query_int = "INSERT INTO integrantes (prototipo_id, nombre, rol, email, telefono) VALUES (:prototipo_id, :nombre, :rol, :email, :telefono)";
                $stmt_int = $db->prepare($query_int);
                
                foreach ($data->integrantes as $integrante) {
                    $stmt_int->bindParam(":prototipo_id", $prototipo_id);
                    $stmt_int->bindParam(":nombre", $integrante->nombre);
                    $stmt_int->bindParam(":rol", $integrante->rol);
                    $stmt_int->bindParam(":email", $integrante->email);
                    $stmt_int->bindParam(":telefono", $integrante->telefono);
                    $stmt_int->execute();
                }
            }
            
            $db->commit();
            
            http_response_code(201);
            echo json_encode(["success" => true, "message" => "Prototipo creado exitosamente", "id" => $prototipo_id]);
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Error al crear prototipo: " . $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    }
}

// PUT - Actualizar prototipo
if ($method === 'PUT') {
    if (!empty($data->id)) {
        $query = "UPDATE prototipos SET nombre = :nombre, descripcion = :descripcion, tipo_id = :tipo_id, objetivo = :objetivo, estado = :estado WHERE id = :id";
        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":id", $data->id);
        $stmt->bindParam(":nombre", $data->nombre);
        $stmt->bindParam(":descripcion", $data->descripcion);
        $stmt->bindParam(":tipo_id", $data->tipo_id);
        $stmt->bindParam(":objetivo", $data->objetivo);
        $stmt->bindParam(":estado", $data->estado);
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Prototipo actualizado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "No se pudo actualizar el prototipo"]);
        }
    }
}

// DELETE - Eliminar prototipo
if ($method === 'DELETE') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM prototipos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(":id", $id);
        
        if ($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "Prototipo eliminado exitosamente"]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "No se pudo eliminar el prototipo"]);
        }
    }
}
?>
