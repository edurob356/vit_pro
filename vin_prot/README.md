# Sistema de Vinculación CBTIS 258
## CONCURSO DE PROTOTIPOS

Sistema web para la gestión y evaluación de prototipos del Departamento de Vinculación del CBTIS 258.

## Características Principales

### ✅ Gestión de Prototipos
Registro y seguimiento de 6 tipos de prototipos:
- ✨ Prototipo tecnológico
- 📚 Prototipo didáctico
- 💻 Prototipo desarrollo de software
- 🌱 Emprendedor verde
- 🤝 Emprendedor social
- 🚀 Emprendedor en tecnologías

### ✅ Sistema de Evaluación
- Cada prototipo evaluado por **exactamente 3 jueces**
- Interfaz simplificada para jueces
- Puntaje único (0-100) por juez
- Cálculo automático de promedios
- Comentarios opcionales

### ✅ Reportes Automáticos
5 tipos de reportes generados automáticamente:
1. **Resultados Generales** - Todos los prototipos con evaluaciones
2. **Top 5 por Tipo** - Mejores prototipos por categoría
3. **Ganadores Generales** - Top 5 mejores prototipos
4. **Proyectos Evaluados** - Prototipos con 3 evaluaciones completas
5. **Estadísticas** - Resumen general del sistema

### ✅ Gestión de Integrantes
- Registro de equipos de trabajo
- Información de contacto
- Roles en el proyecto

## Requisitos

- XAMPP (Apache + MySQL + PHP 7.4+)
- Navegador web moderno

## Instalación

1. **Copiar archivos**
   - Los archivos ya están en `c:\xampp\htdocs\vin_prot`

2. **Crear la base de datos**
   - Abrir phpMyAdmin: http://localhost/phpmyadmin
   - Importar el archivo `database/schema.sql` (crea la BD `vin_prot` automáticamente)
   - OPCIONAL: Importar `database/datos_ejemplo.sql` (datos de prueba)

3. **Configurar la base de datos** (opcional)
   - Editar `config/database.php` si necesita cambiar credenciales
   - Por defecto usa: 
     - Base de datos: `vin_prot`
     - Host: `localhost`
     - Usuario: `root`
     - Contraseña: vacío

4. **Iniciar XAMPP**
   - Iniciar Apache
   - Iniciar MySQL

5. **Acceder al sistema**
   - Abrir navegador: http://localhost/vin_prot

## Datos de Prueba

Si importó `datos_ejemplo.sql`, el sistema incluye:
- 6 jueces de ejemplo
- 12 prototipos (2 de cada tipo)
- Integrantes asignados
- Asignaciones de jueces
- Algunas evaluaciones de muestra

**Jueces de ejemplo:**
- juan.perez@cbtis258.edu.mx
- maria.lopez@cbtis258.edu.mx
- carlos.ramirez@cbtis258.edu.mx
- ana.martinez@cbtis258.edu.mx
- roberto.gonzalez@cbtis258.edu.mx
- laura.sanchez@cbtis258.edu.mx

Contraseña para todos: `admin123`

## Credenciales por Defecto

**Administrador:**
- Email: admin@cbtis258.edu.mx
- Contraseña: admin123

## Uso del Sistema

### Para Administradores

1. **Registrar Prototipos**
   - Ir a la pestaña "Prototipos"
   - Clic en "Nuevo Prototipo"
   - Llenar información y agregar integrantes

2. **Registrar Jueces**
   - Ir a la pestaña "Jueces"
   - Clic en "Nuevo Juez"
   - Registrar información del juez

3. **Asignar Jueces a Prototipos**
   - Ver detalles de un prototipo
   - Clic en "Asignar Jueces"
   - Seleccionar exactamente 3 jueces

### Para Jueces

1. **Iniciar Sesión**
   - Usar credenciales proporcionadas por el administrador
   - Email y contraseña personal

2. **Evaluar Prototipos**
   - Ir a la pestaña "Evaluaciones"
   - Ver lista de prototipos asignados
   - Clic en "Evaluar Ahora"
   - Ingresar puntaje (0-100)
   - Agregar comentarios (opcional)
   - Guardar evaluación

3. **Ver Reportes**
   - Acceder a la pestaña "Reportes"
   - Seleccionar tipo de reporte
   - Ver estadísticas y rankings
   - Opción de imprimir

## Interfaz de Evaluación del Juez

La interfaz muestra automáticamente:
- ✓ ID del juez
- ✓ Nombre del juez
- ✓ ID del proyecto
- ✓ Nombre del proyecto

El juez solo necesita ingresar:
- **Puntaje** (0-100) - Campo obligatorio
- **Comentarios** - Campo opcional

## Estructura del Proyecto

```
vin_prot/
├── api/                      # Endpoints de la API
│   ├── auth.php             # Autenticación de usuarios
│   ├── prototipos.php       # CRUD de prototipos
│   ├── jueces.php           # Gestión de jueces
│   ├── evaluaciones.php     # Sistema de evaluación
│   ├── tipos.php            # Tipos de prototipos
│   └── reportes.php         # Generación de reportes
├── config/                  # Configuración
│   └── database.php         # Conexión a base de datos
├── database/                # Scripts de base de datos
│   ├── schema.sql           # Estructura de BD
│   └── datos_ejemplo.sql    # Datos de prueba
├── js/                      # JavaScript
│   ├── app.js              # Aplicación principal
│   └── reportes.js         # Módulo de reportes
├── index.php               # Página principal
├── README.md               # Documentación técnica
└── INSTRUCCIONES.md        # Guía de usuario
```

## Tecnologías Utilizadas

- **Frontend**: HTML5, TailwindCSS, JavaScript (Vanilla)
- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL
- **Iconos**: Font Awesome 6
- **Fuentes**: Google Fonts (Inter)

## Características Técnicas

- ✅ Diseño responsive (móvil, tablet, desktop)
- ✅ API RESTful con PHP
- ✅ Interfaz moderna con TailwindCSS
- ✅ Sistema de tabs para navegación
- ✅ Modales para formularios
- ✅ Validación de datos en cliente y servidor
- ✅ Cálculo automático de promedios
- ✅ Reportes en tiempo real
- ✅ Sistema de autenticación
- ✅ Gestión de sesiones

## Reportes Disponibles

### 1. Resultados Generales
- Todos los prototipos con sus evaluaciones
- Muestra: ID, Nombre, Integrantes, 3 Jueces con puntajes, Promedio
- Ordenados por puntaje descendente

### 2. Top 5 por Tipo de Prototipo
- Filtra por categoría de prototipo
- Muestra los 5 mejores de cada tipo
- Incluye: ID, Nombre, Puntaje

### 3. Ganadores Generales (Top 5)
- Los 5 mejores prototipos del concurso
- Muestra: Tipo, ID, Nombre, Puntaje
- Con medallas visuales 🥇🥈🥉

### 4. Proyectos Completamente Evaluados
- Solo prototipos con 3 evaluaciones
- Muestra: ID, Nombre, 3 Jueces
- Indica estado completo

### 5. Estadísticas Generales
- Total de prototipos
- Prototipos evaluados
- Total de jueces
- Distribución por tipo

## Notas Importantes

⚠️ **Requisitos de Evaluación:**
- Cada prototipo DEBE ser evaluado por exactamente 3 jueces
- El puntaje debe estar entre 0 y 100
- El promedio se calcula automáticamente
- El estado cambia a "Evaluado" cuando los 3 jueces completan su evaluación

⚠️ **Seguridad:**
- Las contraseñas se almacenan con hash bcrypt
- Validación de datos en cliente y servidor
- Protección contra SQL injection con PDO

## Soporte

Para soporte técnico o preguntas, contactar al Departamento de Vinculación del CBTIS 258.

## Documentación Adicional

- **INSTRUCCIONES.md** - Guía completa de usuario
- **database/schema.sql** - Estructura de base de datos
- **database/datos_ejemplo.sql** - Datos de prueba

## Licencia

Sistema desarrollado para CBTIS 258 - Departamento de Vinculación  
Todos los derechos reservados © 2025
