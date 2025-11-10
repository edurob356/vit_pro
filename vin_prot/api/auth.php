<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"));

if ($method === 'POST') {
    if (isset($data->action)) {
        // Login
        if ($data->action === 'login') {
            if (!empty($data->email) && !empty($data->password)) {
                $query = "SELECT id, nombre, email, rol, especialidad FROM usuarios WHERE email = :email AND activo = 1";
                $stmt = $db->prepare($query);
                $stmt->bindParam(":email", $data->email);
                $stmt->execute();
                
                if ($stmt->rowCount() > 0) {
                    $row = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    // Verificar password (en producción usar password_verify)
                    $query_pass = "SELECT password FROM usuarios WHERE email = :email";
                    $stmt_pass = $db->prepare($query_pass);
                    $stmt_pass->bindParam(":email", $data->email);
                    $stmt_pass->execute();
                    $pass_row = $stmt_pass->fetch(PDO::FETCH_ASSOC);
                    
                    if (password_verify($data->password, $pass_row['password'])) {
                        session_start();
                        $_SESSION['user_id'] = $row['id'];
                        $_SESSION['user_rol'] = $row['rol'];
                        
                        http_response_code(200);
                        echo json_encode([
                            "success" => true,
                            "message" => "Login exitoso",
                            "data" => $row
                        ]);
                    } else {
                        http_response_code(401);
                        echo json_encode(["success" => false, "message" => "Credenciales incorrectas"]);
                    }
                } else {
                    http_response_code(401);
                    echo json_encode(["success" => false, "message" => "Usuario no encontrado"]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Datos incompletos"]);
            }
        }
        
        // Registro de nuevo usuario
        if ($data->action === 'register') {
            if (!empty($data->nombre) && !empty($data->email) && !empty($data->password)) {
                try {
                    // Verificar si el email ya existe
                    $query_check = "SELECT id FROM usuarios WHERE email = :email";
                    $stmt_check = $db->prepare($query_check);
                    $stmt_check->bindParam(":email", $data->email);
                    $stmt_check->execute();
                    
                    if ($stmt_check->rowCount() > 0) {
                        http_response_code(400);
                        echo json_encode(["success" => false, "message" => "El email ya está registrado"]);
                        exit;
                    }
                    
                    // Insertar nuevo usuario
                    $query = "INSERT INTO usuarios (nombre, email, password, rol, especialidad) VALUES (:nombre, :email, :password, :rol, :especialidad)";
                    $stmt = $db->prepare($query);
                    
                    $password_hash = password_hash($data->password, PASSWORD_BCRYPT);
                    $rol = isset($data->rol) ? $data->rol : 'juez';
                    $especialidad = isset($data->especialidad) ? $data->especialidad : null;
                    
                    $stmt->bindParam(":nombre", $data->nombre);
                    $stmt->bindParam(":email", $data->email);
                    $stmt->bindParam(":password", $password_hash);
                    $stmt->bindParam(":rol", $rol);
                    $stmt->bindParam(":especialidad", $especialidad);
                    
                    if ($stmt->execute()) {
                        http_response_code(201);
                        echo json_encode(["success" => true, "message" => "Juez registrado exitosamente"]);
                    } else {
                        http_response_code(503);
                        echo json_encode(["success" => false, "message" => "No se pudo registrar el juez"]);
                    }
                } catch (PDOException $e) {
                    http_response_code(500);
                    echo json_encode(["success" => false, "message" => "Error en la base de datos: " . $e->getMessage()]);
                }
            } else {
                http_response_code(400);
                echo json_encode(["success" => false, "message" => "Datos incompletos. Nombre, email y contraseña son obligatorios."]);
            }
        }
    }
}
?>
