<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBTIS 258 - Sistema de Vinculación</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-hover { transition: all 0.3s ease; }
        .card-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="gradient-bg shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-white text-2xl mr-3"></i>
                    <span class="text-white text-xl font-bold">CBTIS 258 - Vinculación</span>
                </div>
                <div class="flex items-center space-x-4">
                    <button id="btnLogin" class="text-white hover:text-gray-200 transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
                    </button>
                    <button id="btnLogout" class="hidden text-white hover:text-gray-200 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Cerrar Sesión
                    </button>
                    <span id="userInfo" class="hidden text-white font-medium"></span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div id="mainContent" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Hero Section -->
        <div class="gradient-bg rounded-2xl shadow-2xl p-8 mb-8 text-white">
            <h1 class="text-4xl font-bold mb-4">Sistema de Evaluación de Prototipos</h1>
            <p class="text-lg opacity-90">Plataforma de gestión y evaluación de proyectos innovadores del CBTIS 258</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Prototipos</p>
                        <p id="statPrototipos" class="text-3xl font-bold text-gray-800">0</p>
                    </div>
                    <i class="fas fa-lightbulb text-4xl text-yellow-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Jueces Activos</p>
                        <p id="statJueces" class="text-3xl font-bold text-gray-800">0</p>
                    </div>
                    <i class="fas fa-users text-4xl text-blue-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">En Evaluación</p>
                        <p id="statEvaluacion" class="text-3xl font-bold text-gray-800">0</p>
                    </div>
                    <i class="fas fa-clipboard-check text-4xl text-purple-500"></i>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 card-hover">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Evaluados</p>
                        <p id="statEvaluados" class="text-3xl font-bold text-gray-800">0</p>
                    </div>
                    <i class="fas fa-check-circle text-4xl text-green-500"></i>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-xl shadow-md mb-6">
            <div class="border-b border-gray-200">
                <nav class="flex -mb-px">
                    <button class="tab-btn active px-6 py-4 text-sm font-medium border-b-2 border-purple-500 text-purple-600" data-tab="prototipos">
                        <i class="fas fa-project-diagram mr-2"></i>Prototipos
                    </button>
                    <button class="tab-btn px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="jueces">
                        <i class="fas fa-user-tie mr-2"></i>Jueces
                    </button>
                    <button class="tab-btn px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="evaluaciones">
                        <i class="fas fa-star mr-2"></i>Evaluaciones
                    </button>
                    <button class="tab-btn px-6 py-4 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="reportes">
                        <i class="fas fa-chart-bar mr-2"></i>Reportes
                    </button>
                </nav>
            </div>
        </div>

        <!-- Tab Content -->
        <div id="tabContent">
            <!-- Prototipos Tab -->
            <div id="prototiposTab" class="tab-content">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Gestión de Prototipos</h2>
                        <button id="btnNuevoPrototipo" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg transition">
                            <i class="fas fa-plus mr-2"></i>Nuevo Prototipo
                        </button>
                    </div>
                    
                    <!-- Filtros -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filtrar por tipo:</label>
                        <div id="filtroTipos" class="flex flex-wrap gap-2"></div>
                    </div>
                    
                    <div id="listaPrototipos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
                </div>
            </div>

            <!-- Jueces Tab -->
            <div id="juecesTab" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">Gestión de Jueces</h2>
                        <button id="btnNuevoJuez" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                            <i class="fas fa-user-plus mr-2"></i>Nuevo Juez
                        </button>
                    </div>
                    <div id="listaJueces" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>
                </div>
            </div>

            <!-- Evaluaciones Tab -->
            <div id="evaluacionesTab" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Mis Evaluaciones</h2>
                    <div id="listaEvaluaciones"></div>
                </div>
            </div>

            <!-- Reportes Tab -->
            <div id="reportesTab" class="tab-content hidden">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Reportes y Estadísticas</h2>
                    <div id="contenidoReportes"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <div id="modalContainer"></div>

    <script src="js/app.js"></script>
    <script src="js/reportes.js"></script>
</body>
</html>