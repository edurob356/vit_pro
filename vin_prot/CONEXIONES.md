# 🔌 ESTADO DE CONEXIONES - Sistema CBTIS 258

## ✅ Todos los archivos están conectados a la base de datos `vin_prot`

---

## 📁 Archivo de Configuración

### `config/database.php`
```php
Base de datos: vin_prot
Host: localhost
Usuario: root
Contraseña: (vacío)
```

✅ **Estado:** Configurado correctamente

---

## 🔗 Archivos API Conectados

### 1. `api/auth.php` - Autenticación
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - Maneja login y registro de usuarios

---

### 2. `api/prototipos.php` - Gestión de Prototipos
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - CRUD completo de prototipos

---

### 3. `api/jueces.php` - Gestión de Jueces
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - Gestión y asignación de jueces

---

### 4. `api/evaluaciones.php` - Sistema de Evaluación
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - Evaluaciones de prototipos

---

### 5. `api/tipos.php` - Tipos de Prototipos
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - Catálogo de tipos

---

### 6. `api/reportes.php` - Generación de Reportes
```php
include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();
```
✅ **Conectado** - 5 tipos de reportes automáticos

---

## 🗄️ Estructura de Base de Datos

### Tablas Creadas:

1. ✅ **usuarios** - Jueces y administradores
2. ✅ **tipos_prototipos** - 6 categorías de prototipos
3. ✅ **prototipos** - Proyectos registrados
4. ✅ **integrantes** - Miembros de equipos
5. ✅ **asignaciones** - Jueces asignados a prototipos
6. ✅ **evaluaciones** - Puntajes y comentarios

---

## 🧪 Verificar Conexión

### Opción 1: Archivo de Prueba
Accede a: **http://localhost/vin_prot/test_conexion.php**

Este archivo verifica:
- ✓ Conexión a la base de datos
- ✓ Existencia de todas las tablas
- ✓ Datos iniciales (tipos y admin)
- ✓ Estado general del sistema

### Opción 2: Verificación Manual en phpMyAdmin
1. Ir a: http://localhost/phpmyadmin
2. Seleccionar base de datos: `vin_prot`
3. Verificar que existan 6 tablas
4. Verificar datos en `tipos_prototipos` (6 registros)
5. Verificar datos en `usuarios` (1 admin mínimo)

---

## 📊 Flujo de Datos

```
Frontend (index.php)
    ↓
JavaScript (app.js, reportes.js)
    ↓
APIs (auth, prototipos, jueces, evaluaciones, tipos, reportes)
    ↓
config/database.php
    ↓
Base de Datos: vin_prot (MySQL)
```

---

## 🔐 Credenciales de Acceso

**Administrador:**
- Email: `admin@cbtis258.edu.mx`
- Contraseña: `admin123`

**Base de Datos:**
- Nombre: `vin_prot`
- Usuario: `root`
- Contraseña: (vacío)

---

## ✅ Checklist de Instalación

- [x] Archivos copiados en `c:\xampp\htdocs\vin_prot`
- [x] Configuración de BD en `config/database.php`
- [x] Todos los APIs conectados
- [ ] **PENDIENTE:** Importar `database/schema.sql` en phpMyAdmin
- [ ] **PENDIENTE:** Verificar conexión en `test_conexion.php`
- [ ] **OPCIONAL:** Importar `database/datos_ejemplo.sql` para pruebas

---

## 🚀 Pasos para Completar la Instalación

### 1. Iniciar XAMPP
```
✓ Apache: Iniciado
✓ MySQL: Iniciado
```

### 2. Crear Base de Datos
```
1. Ir a: http://localhost/phpmyadmin
2. Clic en "Importar"
3. Seleccionar: database/schema.sql
4. Clic en "Continuar"
```

### 3. Verificar Conexión
```
Acceder a: http://localhost/vin_prot/test_conexion.php
```

### 4. Acceder al Sistema
```
URL: http://localhost/vin_prot
Login: admin@cbtis258.edu.mx / admin123
```

---

## 🆘 Solución de Problemas

### ❌ Error: "Base de datos no encontrada"
**Solución:** Importar `database/schema.sql` en phpMyAdmin

### ❌ Error: "No se puede conectar"
**Solución:** 
1. Verificar que MySQL esté iniciado en XAMPP
2. Verificar credenciales en `config/database.php`

### ❌ Error: "Tabla no existe"
**Solución:** Importar `database/schema.sql` completo

### ❌ Error: "No hay tipos de prototipos"
**Solución:** El archivo `schema.sql` los inserta automáticamente

---

## 📝 Notas Importantes

1. **Todos los archivos PHP ya están conectados** - No necesitas modificar nada
2. **Solo falta importar la base de datos** - Usa `schema.sql`
3. **El sistema usa PDO** - Protección contra SQL injection
4. **Conexión centralizada** - Un solo archivo de configuración
5. **Manejo de errores** - Todos los APIs tienen try-catch

---

## ✨ Estado Final

```
✅ Configuración: COMPLETA
✅ APIs: CONECTADAS (6/6)
✅ Frontend: LISTO
⏳ Base de Datos: PENDIENTE DE IMPORTAR
```

**Siguiente paso:** Importar `database/schema.sql` en phpMyAdmin

---

Sistema de Vinculación CBTIS 258 © 2025
