# 🔧 SOLUCIÓN DE ERRORES - Registro de Jueces

## ✅ Mejoras Implementadas

### 1. **Validación Mejorada en Backend** (`api/auth.php`)
- ✅ Verifica si el email ya está registrado
- ✅ Manejo de errores con try-catch
- ✅ Mensajes de error más descriptivos
- ✅ Validación de datos obligatorios

### 2. **Validación Mejorada en Frontend** (`js/app.js`)
- ✅ Validación de campos vacíos
- ✅ Validación de formato de email
- ✅ Validación de longitud de contraseña (mínimo 6 caracteres)
- ✅ Mensajes de error claros

### 3. **Formulario Mejorado**
- ✅ Campos con placeholders
- ✅ Validación HTML5
- ✅ Iconos visuales
- ✅ Indicadores de campos obligatorios

---

## 🐛 Errores Comunes y Soluciones

### ❌ Error: "El email ya está registrado"
**Causa:** Intentas registrar un email que ya existe en la base de datos

**Solución:**
1. Usa un email diferente
2. O elimina el usuario existente desde phpMyAdmin

---

### ❌ Error: "Datos incompletos"
**Causa:** Faltan campos obligatorios (nombre, email o contraseña)

**Solución:**
1. Completa todos los campos marcados con *
2. Verifica que no haya espacios en blanco

---

### ❌ Error: "Por favor ingrese un email válido"
**Causa:** El formato del email no es correcto

**Solución:**
Usa un formato válido: `nombre@dominio.com`

**Ejemplos válidos:**
- ✅ `juan.perez@cbtis258.edu.mx`
- ✅ `maria.lopez@gmail.com`

**Ejemplos inválidos:**
- ❌ `juan.perez` (falta @dominio)
- ❌ `@cbtis258.edu.mx` (falta nombre)
- ❌ `juan@` (falta dominio)

---

### ❌ Error: "La contraseña debe tener al menos 6 caracteres"
**Causa:** La contraseña es muy corta

**Solución:**
Usa una contraseña de 6 o más caracteres

**Ejemplos:**
- ✅ `admin123` (8 caracteres)
- ✅ `juez2024` (8 caracteres)
- ❌ `123` (muy corta)

---

### ❌ Error: "Error en la base de datos"
**Causa:** Problema de conexión o tabla no existe

**Solución:**
1. Verifica que MySQL esté iniciado en XAMPP
2. Verifica que la base de datos `vin_prot` exista
3. Importa `database/schema.sql` si no lo has hecho
4. Ejecuta `test_conexion.php` para diagnosticar

---

### ❌ Error: "No se pudo registrar el juez"
**Causa:** Error general en la inserción

**Solución:**
1. Verifica la conexión a la base de datos
2. Revisa que la tabla `usuarios` exista
3. Verifica los permisos de la base de datos

---

## 🧪 Cómo Probar el Registro

### Paso 1: Verificar Conexión
```
http://localhost/vin_prot/test_conexion.php
```
Debe mostrar: ✅ CONEXIÓN EXITOSA

### Paso 2: Abrir el Sistema
```
http://localhost/vin_prot
```

### Paso 3: Iniciar Sesión como Admin
```
Email: admin@cbtis258.edu.mx
Contraseña: admin123
```

### Paso 4: Registrar Juez
1. Ir a pestaña "Jueces"
2. Clic en "Nuevo Juez"
3. Llenar formulario:
   - **Nombre:** Dr. Juan Pérez García
   - **Email:** juan.perez@cbtis258.edu.mx
   - **Contraseña:** juez123
   - **Especialidad:** Tecnología e Innovación
4. Clic en "Registrar Juez"

### Paso 5: Verificar Registro
- Debe aparecer mensaje: ✅ Juez registrado exitosamente
- El juez debe aparecer en la lista
- Puedes cerrar sesión e iniciar con el nuevo juez

---

## 📋 Checklist de Verificación

Antes de registrar un juez, verifica:

- [ ] XAMPP está iniciado (Apache + MySQL)
- [ ] Base de datos `vin_prot` existe
- [ ] Tabla `usuarios` existe
- [ ] Estás logueado como administrador
- [ ] El email que vas a usar NO está registrado
- [ ] El nombre tiene al menos 3 caracteres
- [ ] El email tiene formato válido
- [ ] La contraseña tiene al menos 6 caracteres

---

## 🔍 Verificar en phpMyAdmin

### Ver Jueces Registrados:
```sql
SELECT id, nombre, email, rol, especialidad 
FROM usuarios 
WHERE rol = 'juez';
```

### Verificar si un Email Existe:
```sql
SELECT * FROM usuarios 
WHERE email = 'juan.perez@cbtis258.edu.mx';
```

### Eliminar un Juez (si es necesario):
```sql
DELETE FROM usuarios 
WHERE email = 'juan.perez@cbtis258.edu.mx';
```

---

## 🎯 Validaciones Implementadas

### Backend (PHP):
```php
✓ Email no duplicado
✓ Campos obligatorios (nombre, email, password)
✓ Hash seguro de contraseña (bcrypt)
✓ Try-catch para errores de BD
✓ Mensajes descriptivos
```

### Frontend (JavaScript):
```javascript
✓ Campos no vacíos
✓ Formato de email válido (regex)
✓ Contraseña mínimo 6 caracteres
✓ Validación antes de enviar
✓ Mensajes de error claros
```

### HTML5:
```html
✓ required (campos obligatorios)
✓ type="email" (formato email)
✓ minlength="6" (contraseña)
✓ minlength="3" (nombre)
✓ placeholder (ejemplos)
```

---

## 📞 Si el Error Persiste

### 1. Revisa la Consola del Navegador
```
F12 → Pestaña "Console"
Busca errores en rojo
```

### 2. Revisa la Consola de PHP
```
Abre: c:\xampp\apache\logs\error.log
Busca errores recientes
```

### 3. Prueba Manualmente en phpMyAdmin
```sql
INSERT INTO usuarios (nombre, email, password, rol, especialidad) 
VALUES ('Prueba', 'prueba@test.com', 'hash', 'juez', 'Test');
```

### 4. Verifica Permisos
```
Usuario MySQL: root
Contraseña: (vacío)
Permisos: ALL PRIVILEGES
```

---

## ✅ Ejemplo de Registro Exitoso

**Datos de entrada:**
```
Nombre: Dr. Juan Pérez García
Email: juan.perez@cbtis258.edu.mx
Contraseña: juez123
Especialidad: Tecnología e Innovación
```

**Respuesta esperada:**
```
✅ Juez registrado exitosamente
```

**Verificación en BD:**
```sql
SELECT * FROM usuarios WHERE email = 'juan.perez@cbtis258.edu.mx';
```

**Resultado:**
```
id: 2
nombre: Dr. Juan Pérez García
email: juan.perez@cbtis258.edu.mx
password: $2y$10$... (hash)
rol: juez
especialidad: Tecnología e Innovación
activo: 1
```

---

## 🚀 Sistema Actualizado

**Archivos modificados:**
1. ✅ `api/auth.php` - Mejor manejo de errores
2. ✅ `js/app.js` - Validación mejorada
3. ✅ Formulario con validación HTML5

**Ahora el sistema:**
- ✅ Valida datos antes de enviar
- ✅ Muestra mensajes de error claros
- ✅ Previene emails duplicados
- ✅ Requiere contraseñas seguras
- ✅ Maneja errores correctamente

---

Sistema de Vinculación CBTIS 258 © 2025
