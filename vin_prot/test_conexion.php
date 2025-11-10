<?php
/**
 * ARCHIVO DE PRUEBA DE CONEXIÓN A BASE DE DATOS
 * Ejecutar este archivo para verificar que la conexión funciona correctamente
 * URL: http://localhost/vin_prot/test_conexion.php
 */

echo "<h1>🔍 Prueba de Conexión - Sistema CBTIS 258</h1>";
echo "<hr>";

// Incluir archivo de configuración
include_once 'config/database.php';

echo "<h2>1. Verificando archivo de configuración...</h2>";
echo "✅ Archivo config/database.php cargado correctamente<br><br>";

// Intentar conexión
echo "<h2>2. Intentando conectar a la base de datos...</h2>";
echo "Base de datos: <strong>vin_prot</strong><br>";
echo "Host: <strong>localhost</strong><br>";
echo "Usuario: <strong>root</strong><br><br>";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<div style='background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; color: #155724;'>";
        echo "<h3>✅ CONEXIÓN EXITOSA</h3>";
        echo "La conexión a la base de datos <strong>vin_prot</strong> se estableció correctamente.";
        echo "</div><br>";
        
        // Verificar tablas
        echo "<h2>3. Verificando estructura de la base de datos...</h2>";
        
        $tablas_requeridas = [
            'usuarios',
            'tipos_prototipos',
            'prototipos',
            'integrantes',
            'asignaciones',
            'evaluaciones'
        ];
        
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background-color: #f8f9fa;'><th>Tabla</th><th>Estado</th><th>Registros</th></tr>";
        
        $todas_ok = true;
        foreach ($tablas_requeridas as $tabla) {
            try {
                $query = "SELECT COUNT(*) as total FROM $tabla";
                $stmt = $db->prepare($query);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                
                echo "<tr>";
                echo "<td><strong>$tabla</strong></td>";
                echo "<td style='color: green;'>✅ Existe</td>";
                echo "<td>" . $result['total'] . " registros</td>";
                echo "</tr>";
            } catch (PDOException $e) {
                echo "<tr>";
                echo "<td><strong>$tabla</strong></td>";
                echo "<td style='color: red;'>❌ No existe</td>";
                echo "<td>-</td>";
                echo "</tr>";
                $todas_ok = false;
            }
        }
        echo "</table><br>";
        
        if ($todas_ok) {
            echo "<div style='background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 5px; color: #155724;'>";
            echo "<h3>✅ TODAS LAS TABLAS ESTÁN CREADAS</h3>";
            echo "</div><br>";
        } else {
            echo "<div style='background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; color: #721c24;'>";
            echo "<h3>⚠️ FALTAN TABLAS</h3>";
            echo "Por favor, importa el archivo <strong>database/schema.sql</strong> en phpMyAdmin";
            echo "</div><br>";
        }
        
        // Verificar datos iniciales
        echo "<h2>4. Verificando datos iniciales...</h2>";
        
        // Verificar tipos de prototipos
        $query = "SELECT COUNT(*) as total FROM tipos_prototipos";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $tipos = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "📊 Tipos de prototipos: <strong>" . $tipos['total'] . "</strong> ";
        echo ($tipos['total'] == 6) ? "✅" : "⚠️ (Se esperan 6)";
        echo "<br>";
        
        // Verificar usuario administrador
        $query = "SELECT COUNT(*) as total FROM usuarios WHERE rol = 'admin'";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "👤 Usuarios administradores: <strong>" . $admin['total'] . "</strong> ";
        echo ($admin['total'] >= 1) ? "✅" : "⚠️ (Se espera al menos 1)";
        echo "<br><br>";
        
        // Mostrar tipos de prototipos
        if ($tipos['total'] > 0) {
            echo "<h3>Tipos de Prototipos Registrados:</h3>";
            $query = "SELECT nombre, color FROM tipos_prototipos ORDER BY id";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $lista_tipos = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<ul>";
            foreach ($lista_tipos as $tipo) {
                echo "<li style='color: " . $tipo['color'] . ";'><strong>" . $tipo['nombre'] . "</strong></li>";
            }
            echo "</ul>";
        }
        
        // Resumen final
        echo "<hr>";
        echo "<h2>📋 RESUMEN</h2>";
        echo "<div style='background-color: #d1ecf1; border: 1px solid #bee5eb; padding: 15px; border-radius: 5px; color: #0c5460;'>";
        echo "<p>✅ Conexión a base de datos: <strong>OK</strong></p>";
        echo "<p>✅ Tablas de la base de datos: <strong>" . ($todas_ok ? "OK" : "INCOMPLETAS") . "</strong></p>";
        echo "<p>✅ Datos iniciales: <strong>" . (($tipos['total'] == 6 && $admin['total'] >= 1) ? "OK" : "INCOMPLETOS") . "</strong></p>";
        echo "</div><br>";
        
        if ($todas_ok && $tipos['total'] == 6 && $admin['total'] >= 1) {
            echo "<div style='background-color: #d4edda; border: 1px solid #c3e6cb; padding: 20px; border-radius: 5px; color: #155724; text-align: center;'>";
            echo "<h2>🎉 ¡SISTEMA LISTO PARA USAR!</h2>";
            echo "<p>Puedes acceder al sistema en: <a href='index.php' style='color: #155724;'><strong>http://localhost/vin_prot/index.php</strong></a></p>";
            echo "<p>Usuario: <strong>admin@cbtis258.edu.mx</strong> | Contraseña: <strong>admin123</strong></p>";
            echo "</div>";
        } else {
            echo "<div style='background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 20px; border-radius: 5px; color: #856404;'>";
            echo "<h3>⚠️ Acción Requerida</h3>";
            echo "<p>Por favor, importa el archivo <strong>database/schema.sql</strong> en phpMyAdmin para completar la instalación.</p>";
            echo "</div>";
        }
        
    } else {
        echo "<div style='background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; color: #721c24;'>";
        echo "<h3>❌ ERROR DE CONEXIÓN</h3>";
        echo "No se pudo establecer conexión con la base de datos.";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 5px; color: #721c24;'>";
    echo "<h3>❌ ERROR</h3>";
    echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
    echo "<h4>Posibles soluciones:</h4>";
    echo "<ul>";
    echo "<li>Verifica que MySQL esté iniciado en XAMPP</li>";
    echo "<li>Verifica que la base de datos 'vin_prot' exista en phpMyAdmin</li>";
    echo "<li>Importa el archivo database/schema.sql en phpMyAdmin</li>";
    echo "<li>Verifica las credenciales en config/database.php</li>";
    echo "</ul>";
    echo "</div>";
}

echo "<hr>";
echo "<p style='text-align: center; color: #6c757d;'>";
echo "Sistema de Vinculación CBTIS 258 © 2025<br>";
echo "<small>Archivo de prueba - Puedes eliminar test_conexion.php después de verificar</small>";
echo "</p>";
?>
