<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$tipo_reporte = isset($_GET['tipo']) ? $_GET['tipo'] : null;

// REPORTE 1: Resultados de prototipos general
if ($tipo_reporte === 'general') {
    $query = "SELECT 
                p.id as id_proyecto,
                p.nombre,
                t.nombre as tipo_prototipo,
                GROUP_CONCAT(DISTINCT i.nombre ORDER BY i.nombre SEPARATOR ', ') as integrantes,
                MAX(CASE WHEN eval_num = 1 THEN juez_nombre END) as juez_1,
                MAX(CASE WHEN eval_num = 1 THEN puntaje END) as puntaje_juez_1,
                MAX(CASE WHEN eval_num = 2 THEN juez_nombre END) as juez_2,
                MAX(CASE WHEN eval_num = 2 THEN puntaje END) as puntaje_juez_2,
                MAX(CASE WHEN eval_num = 3 THEN juez_nombre END) as juez_3,
                MAX(CASE WHEN eval_num = 3 THEN puntaje END) as puntaje_juez_3,
                AVG(puntaje) as puntaje_promedio
              FROM prototipos p
              INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
              LEFT JOIN integrantes i ON p.id = i.prototipo_id
              LEFT JOIN (
                  SELECT 
                      e.*,
                      u.nombre as juez_nombre,
                      ROW_NUMBER() OVER (PARTITION BY e.prototipo_id ORDER BY e.fecha_evaluacion) as eval_num
                  FROM evaluaciones e
                  INNER JOIN usuarios u ON e.juez_id = u.id
              ) evaluaciones ON p.id = evaluaciones.prototipo_id
              GROUP BY p.id, p.nombre, t.nombre
              ORDER BY puntaje_promedio DESC";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "tipo" => "Resultados Generales",
        "data" => $resultados
    ]);
}

// REPORTE 2: Primeros 5 lugares por tipo de prototipo
elseif ($tipo_reporte === 'por_tipo') {
    $tipo_id = isset($_GET['tipo_id']) ? $_GET['tipo_id'] : null;
    
    if ($tipo_id) {
        $query = "SELECT 
                    p.id as id_proyecto,
                    p.nombre,
                    t.nombre as tipo_prototipo,
                    AVG(e.puntaje) as puntaje
                  FROM prototipos p
                  INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
                  LEFT JOIN evaluaciones e ON p.id = e.prototipo_id
                  WHERE p.tipo_id = :tipo_id
                  GROUP BY p.id, p.nombre, t.nombre
                  HAVING puntaje IS NOT NULL
                  ORDER BY puntaje DESC
                  LIMIT 5";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(":tipo_id", $tipo_id);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "tipo" => "Top 5 por Tipo",
            "data" => $resultados
        ]);
    } else {
        // Obtener top 5 de cada tipo
        $query = "SELECT 
                    t.id as tipo_id,
                    t.nombre as tipo_prototipo,
                    p.id as id_proyecto,
                    p.nombre,
                    AVG(e.puntaje) as puntaje,
                    ROW_NUMBER() OVER (PARTITION BY t.id ORDER BY AVG(e.puntaje) DESC) as ranking
                  FROM tipos_prototipos t
                  INNER JOIN prototipos p ON t.id = p.tipo_id
                  LEFT JOIN evaluaciones e ON p.id = e.prototipo_id
                  GROUP BY t.id, t.nombre, p.id, p.nombre
                  HAVING puntaje IS NOT NULL AND ranking <= 5
                  ORDER BY t.nombre, ranking";
        
        $stmt = $db->prepare($query);
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Agrupar por tipo
        $por_tipo = [];
        foreach ($resultados as $row) {
            $tipo = $row['tipo_prototipo'];
            if (!isset($por_tipo[$tipo])) {
                $por_tipo[$tipo] = [];
            }
            $por_tipo[$tipo][] = [
                'id_proyecto' => $row['id_proyecto'],
                'nombre' => $row['nombre'],
                'puntaje' => round($row['puntaje'], 2),
                'ranking' => $row['ranking']
            ];
        }
        
        http_response_code(200);
        echo json_encode([
            "success" => true,
            "tipo" => "Top 5 por Cada Tipo",
            "data" => $por_tipo
        ]);
    }
}

// REPORTE 3: Primeros 5 lugares generales (ganadores)
elseif ($tipo_reporte === 'ganadores') {
    $query = "SELECT 
                t.nombre as tipo_proyecto,
                p.id as id_proyecto,
                p.nombre,
                AVG(e.puntaje) as puntaje
              FROM prototipos p
              INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
              LEFT JOIN evaluaciones e ON p.id = e.prototipo_id
              GROUP BY p.id, p.nombre, t.nombre
              HAVING puntaje IS NOT NULL
              ORDER BY puntaje DESC
              LIMIT 5";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "tipo" => "Top 5 Ganadores Generales",
        "data" => $resultados
    ]);
}

// REPORTE 4: Proyectos completamente evaluados
elseif ($tipo_reporte === 'evaluados') {
    $query = "SELECT 
                p.id as id_proyecto,
                p.nombre as nombre_proyecto,
                t.nombre as tipo_prototipo,
                MAX(CASE WHEN eval_num = 1 THEN juez_nombre END) as juez_1,
                MAX(CASE WHEN eval_num = 1 THEN puntaje END) as puntaje_juez_1,
                MAX(CASE WHEN eval_num = 2 THEN juez_nombre END) as juez_2,
                MAX(CASE WHEN eval_num = 2 THEN puntaje END) as puntaje_juez_2,
                MAX(CASE WHEN eval_num = 3 THEN juez_nombre END) as juez_3,
                MAX(CASE WHEN eval_num = 3 THEN puntaje END) as puntaje_juez_3,
                COUNT(DISTINCT evaluaciones.juez_id) as total_evaluaciones
              FROM prototipos p
              INNER JOIN tipos_prototipos t ON p.tipo_id = t.id
              LEFT JOIN (
                  SELECT 
                      e.*,
                      u.nombre as juez_nombre,
                      ROW_NUMBER() OVER (PARTITION BY e.prototipo_id ORDER BY e.fecha_evaluacion) as eval_num
                  FROM evaluaciones e
                  INNER JOIN usuarios u ON e.juez_id = u.id
              ) evaluaciones ON p.id = evaluaciones.prototipo_id
              GROUP BY p.id, p.nombre, t.nombre
              HAVING total_evaluaciones = 3
              ORDER BY p.nombre";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "tipo" => "Proyectos Completamente Evaluados",
        "data" => $resultados
    ]);
}

// REPORTE 5: Estadísticas generales
elseif ($tipo_reporte === 'estadisticas') {
    // Total de prototipos
    $query_total = "SELECT COUNT(*) as total FROM prototipos";
    $stmt_total = $db->prepare($query_total);
    $stmt_total->execute();
    $total = $stmt_total->fetch(PDO::FETCH_ASSOC);
    
    // Prototipos evaluados completamente
    $query_evaluados = "SELECT COUNT(DISTINCT prototipo_id) as total 
                        FROM evaluaciones 
                        GROUP BY prototipo_id 
                        HAVING COUNT(DISTINCT juez_id) = 3";
    $stmt_evaluados = $db->prepare($query_evaluados);
    $stmt_evaluados->execute();
    $evaluados = $stmt_evaluados->rowCount();
    
    // Prototipos por tipo
    $query_tipos = "SELECT t.nombre, COUNT(p.id) as total
                    FROM tipos_prototipos t
                    LEFT JOIN prototipos p ON t.id = p.tipo_id
                    GROUP BY t.id, t.nombre
                    ORDER BY total DESC";
    $stmt_tipos = $db->prepare($query_tipos);
    $stmt_tipos->execute();
    $por_tipo = $stmt_tipos->fetchAll(PDO::FETCH_ASSOC);
    
    // Total de jueces
    $query_jueces = "SELECT COUNT(*) as total FROM usuarios WHERE rol = 'juez' AND activo = 1";
    $stmt_jueces = $db->prepare($query_jueces);
    $stmt_jueces->execute();
    $jueces = $stmt_jueces->fetch(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "tipo" => "Estadísticas Generales",
        "data" => [
            "total_prototipos" => $total['total'],
            "prototipos_evaluados" => $evaluados,
            "total_jueces" => $jueces['total'],
            "por_tipo" => $por_tipo
        ]
    ]);
}

// Lista de tipos de reportes disponibles
else {
    http_response_code(200);
    echo json_encode([
        "success" => true,
        "message" => "Tipos de reportes disponibles",
        "reportes" => [
            ["tipo" => "general", "descripcion" => "Resultados generales con todos los prototipos"],
            ["tipo" => "por_tipo", "descripcion" => "Top 5 por tipo de prototipo (usar tipo_id para filtrar)"],
            ["tipo" => "ganadores", "descripcion" => "Top 5 ganadores generales"],
            ["tipo" => "evaluados", "descripcion" => "Proyectos completamente evaluados (3 jueces)"],
            ["tipo" => "estadisticas", "descripcion" => "Estadísticas generales del sistema"]
        ]
    ]);
}
?>
