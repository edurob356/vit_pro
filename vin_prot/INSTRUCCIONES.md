# SISTEMA DE VINCULACIÓN CBTIS 258
## CONCURSO DE PROTOTIPOS

---

## 📋 DESCRIPCIÓN DEL SISTEMA

Sistema web para la gestión y evaluación de prototipos del Departamento de Vinculación del CBTIS 258.

### Características Principales:

1. **Gestión de Prototipos** - 6 tipos de prototipos
2. **Sistema de Evaluación** - Cada prototipo evaluado por 3 jueces
3. **Interfaz Simplificada** - Formulario fácil de llenado para jueces
4. **Reportes Automáticos** - 5 tipos de reportes generados automáticamente

---

## 🚀 INSTALACIÓN

### Paso 1: Iniciar XAMPP
1. Abrir XAMPP Control Panel
2. Iniciar **Apache**
3. Iniciar **MySQL**

### Paso 2: Crear la Base de Datos
1. Abrir navegador y ir a: `http://localhost/phpmyadmin`
2. Clic en "Importar" en el menú superior
3. Seleccionar el archivo: `database/schema.sql`
4. Clic en "Continuar" - Esto creará automáticamente la base de datos `vin_prot`
5. OPCIONAL: Importar también `database/datos_ejemplo.sql` para datos de prueba

### Paso 3: Acceder al Sistema
1. Abrir navegador
2. Ir a: `http://localhost/vin_prot`
3. El sistema estará listo para usar

---

## 👤 CREDENCIALES DE ACCESO

**Administrador:**
- Email: `admin@cbtis258.edu.mx`
- Contraseña: `admin123`

---

## 📊 TIPOS DE PROTOTIPOS

El sistema maneja 6 categorías:

1. ✨ **Prototipo tecnológico**
2. 📚 **Prototipo didáctico**
3. 💻 **Prototipo desarrollo de software**
4. 🌱 **Emprendedor verde**
5. 🤝 **Emprendedor social**
6. 🚀 **Emprendedor en tecnologías**

---

## 🎯 INTERFAZ DE JUEZ

### Datos que captura el juez:
- ✓ ID del juez (automático)
- ✓ Nombre del juez (automático)
- ✓ ID del Proyecto (automático)
- ✓ Nombre del proyecto (automático)
- ✓ **Puntaje** (0-100) - Campo principal de evaluación
- ✓ Comentarios (opcional)

### Proceso de Evaluación:
1. Iniciar sesión como juez
2. Ir a pestaña "Evaluaciones"
3. Ver prototipos asignados
4. Clic en "Evaluar Ahora"
5. Ingresar puntaje (0-100)
6. Agregar comentarios (opcional)
7. Guardar evaluación

---

## 📈 REPORTES DISPONIBLES

### 1. **Resultados Generales**
Muestra todos los prototipos con:
- ID del proyecto
- Nombre
- Integrantes
- Juez 1, 2 y 3 (con puntajes)
- Puntaje promedio
- Ordenados por puntaje descendente

### 2. **Top 5 por Tipo de Prototipo**
Permite seleccionar tipo y muestra:
- ID del proyecto
- Nombre
- Puntaje
- Primeros 5 lugares de cada categoría

### 3. **Ganadores Generales (Top 5)**
Los 5 mejores prototipos generales:
- Tipo de proyecto
- ID del proyecto
- Nombre
- Puntaje
- Con medallas 🥇🥈🥉

### 4. **Proyectos Completamente Evaluados**
Prototipos con 3 evaluaciones completas:
- ID del proyecto
- Nombre del proyecto
- Juez 1, 2 y 3
- Estado de evaluación

### 5. **Estadísticas Generales**
Resumen del sistema:
- Total de prototipos
- Prototipos evaluados
- Total de jueces
- Distribución por tipo

---

## 🔧 USO DEL SISTEMA

### Para Administradores:

#### Registrar Prototipos:
1. Ir a pestaña "Prototipos"
2. Clic en "Nuevo Prototipo"
3. Llenar información:
   - Nombre del prototipo
   - Tipo de prototipo
   - Descripción
   - Objetivo
4. Guardar

#### Registrar Jueces:
1. Ir a pestaña "Jueces"
2. Clic en "Nuevo Juez"
3. Llenar datos:
   - Nombre completo
   - Email
   - Contraseña
   - Especialidad
4. Registrar

#### Asignar Jueces a Prototipos:
1. Ver detalles de un prototipo
2. Clic en "Asignar Jueces"
3. Seleccionar **exactamente 3 jueces**
4. Confirmar asignación

### Para Jueces:

#### Evaluar Prototipos:
1. Iniciar sesión con credenciales
2. Ir a pestaña "Evaluaciones"
3. Ver prototipos asignados
4. Clic en "Evaluar Ahora"
5. Ingresar puntaje (0-100)
6. Agregar comentarios
7. Guardar

#### Ver Reportes:
1. Ir a pestaña "Reportes"
2. Seleccionar tipo de reporte
3. Visualizar resultados
4. Opción de imprimir

---

## 📁 ESTRUCTURA DEL PROYECTO

```
vin_prot/
├── api/                      # APIs del sistema
│   ├── auth.php             # Autenticación
│   ├── prototipos.php       # CRUD prototipos
│   ├── jueces.php           # Gestión jueces
│   ├── evaluaciones.php     # Sistema evaluación
│   ├── tipos.php            # Tipos de prototipos
│   └── reportes.php         # Generación reportes
├── config/
│   └── database.php         # Conexión BD
├── database/
│   └── schema.sql           # Esquema BD
├── js/
│   ├── app.js              # Aplicación principal
│   └── reportes.js         # Módulo reportes
├── index.php               # Página principal
├── README.md               # Documentación técnica
└── INSTRUCCIONES.md        # Este archivo
```

---

## 🔍 CARACTERÍSTICAS TÉCNICAS

- **Frontend:** HTML5, TailwindCSS, JavaScript
- **Backend:** PHP 7.4+
- **Base de Datos:** MySQL
- **Diseño:** Responsive (móvil, tablet, desktop)
- **Arquitectura:** API RESTful
- **Seguridad:** Autenticación, validación de datos

---

## ⚠️ NOTAS IMPORTANTES

1. **Evaluación por 3 Jueces:** El sistema requiere exactamente 3 jueces por prototipo
2. **Puntaje:** Rango de 0 a 100 puntos
3. **Promedio Automático:** Se calcula automáticamente con las 3 evaluaciones
4. **Estado Automático:** El prototipo cambia a "Evaluado" cuando los 3 jueces completan su evaluación
5. **Reportes en Tiempo Real:** Los reportes se generan automáticamente con los datos actuales

---

## 📞 SOPORTE

Para soporte técnico o dudas sobre el sistema, contactar al administrador del Departamento de Vinculación.

---

## 📄 LICENCIA

Sistema desarrollado para CBTIS 258 - Departamento de Vinculación
Todos los derechos reservados © 2025
