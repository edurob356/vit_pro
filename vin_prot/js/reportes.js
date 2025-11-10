// Funciones para reportes
async function loadReportes() {
    const container = document.getElementById('contenidoReportes');
    
    const html = `
        <div class="space-y-6">
            <!-- Selector de reportes -->
            <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-xl p-6 text-white">
                <h3 class="text-xl font-bold mb-4">Seleccione el tipo de reporte</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <button onclick="mostrarReporteGeneral()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-list-alt text-2xl mb-2"></i>
                        <p class="font-semibold">Resultados Generales</p>
                        <p class="text-sm opacity-90">Todos los prototipos con evaluaciones</p>
                    </button>
                    <button onclick="mostrarReportePorTipo()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-filter text-2xl mb-2"></i>
                        <p class="font-semibold">Top 5 por Tipo</p>
                        <p class="text-sm opacity-90">Mejores prototipos por categoría</p>
                    </button>
                    <button onclick="mostrarReporteGanadores()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-trophy text-2xl mb-2"></i>
                        <p class="font-semibold">Ganadores Generales</p>
                        <p class="text-sm opacity-90">Top 5 mejores prototipos</p>
                    </button>
                    <button onclick="mostrarReporteEvaluados()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-check-double text-2xl mb-2"></i>
                        <p class="font-semibold">Proyectos Evaluados</p>
                        <p class="text-sm opacity-90">Prototipos con 3 evaluaciones</p>
                    </button>
                    <button onclick="mostrarEstadisticas()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-chart-pie text-2xl mb-2"></i>
                        <p class="font-semibold">Estadísticas</p>
                        <p class="text-sm opacity-90">Resumen general del sistema</p>
                    </button>
                    <button onclick="exportarReportes()" class="bg-white bg-opacity-20 hover:bg-opacity-30 p-4 rounded-lg transition text-left">
                        <i class="fas fa-file-excel text-2xl mb-2"></i>
                        <p class="font-semibold">Exportar</p>
                        <p class="text-sm opacity-90">Descargar reportes</p>
                    </button>
                </div>
            </div>
            
            <!-- Contenedor de resultados -->
            <div id="resultadosReporte" class="bg-white rounded-xl shadow-md p-6">
                <div class="text-center py-12 text-gray-400">
                    <i class="fas fa-chart-bar text-6xl mb-4"></i>
                    <p class="text-lg">Seleccione un tipo de reporte para visualizar</p>
                </div>
            </div>
        </div>
    `;
    
    container.innerHTML = html;
}

async function mostrarReporteGeneral() {
    const response = await apiCall('reportes.php?tipo=general');
    if (response.success) {
        const container = document.getElementById('resultadosReporte');
        
        let html = `
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Resultados Generales de Prototipos</h3>
                <button onclick="imprimirReporte('general')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-print mr-2"></i>Imprimir
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Integrantes</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 1</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 2</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 3</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Promedio</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
        `;
        
        response.data.forEach((row, index) => {
            const bgClass = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
            html += `
                <tr class="${bgClass}">
                    <td class="px-4 py-3 text-sm">${row.id_proyecto}</td>
                    <td class="px-4 py-3 text-sm font-medium">${row.nombre}</td>
                    <td class="px-4 py-3 text-sm">${row.tipo_prototipo}</td>
                    <td class="px-4 py-3 text-sm">${row.integrantes || 'Sin integrantes'}</td>
                    <td class="px-4 py-3 text-sm">${row.juez_1 || '-'}<br><span class="text-xs text-gray-500">${row.puntaje_juez_1 ? row.puntaje_juez_1 + ' pts' : ''}</span></td>
                    <td class="px-4 py-3 text-sm">${row.juez_2 || '-'}<br><span class="text-xs text-gray-500">${row.puntaje_juez_2 ? row.puntaje_juez_2 + ' pts' : ''}</span></td>
                    <td class="px-4 py-3 text-sm">${row.juez_3 || '-'}<br><span class="text-xs text-gray-500">${row.puntaje_juez_3 ? row.puntaje_juez_3 + ' pts' : ''}</span></td>
                    <td class="px-4 py-3 text-sm font-bold text-purple-600">${row.puntaje_promedio ? parseFloat(row.puntaje_promedio).toFixed(2) : 'N/A'}</td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        container.innerHTML = html;
    }
}

async function mostrarReportePorTipo() {
    const response = await apiCall('reportes.php?tipo=por_tipo');
    if (response.success) {
        const container = document.getElementById('resultadosReporte');
        
        let html = `
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Top 5 por Tipo de Prototipo</h3>
                <button onclick="imprimirReporte('por_tipo')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-print mr-2"></i>Imprimir
                </button>
            </div>
            <div class="space-y-6">
        `;
        
        for (const [tipo, prototipos] of Object.entries(response.data)) {
            html += `
                <div class="border rounded-lg p-4">
                    <h4 class="text-lg font-semibold text-gray-800 mb-3">${tipo}</h4>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Lugar</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Puntaje</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
            `;
            
            prototipos.forEach((p, index) => {
                const medalla = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '';
                html += `
                    <tr>
                        <td class="px-4 py-2 text-sm">${medalla} ${p.ranking}°</td>
                        <td class="px-4 py-2 text-sm">${p.id_proyecto}</td>
                        <td class="px-4 py-2 text-sm font-medium">${p.nombre}</td>
                        <td class="px-4 py-2 text-sm font-bold text-purple-600">${p.puntaje}</td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
        }
        
        html += '</div>';
        container.innerHTML = html;
    }
}

async function mostrarReporteGanadores() {
    const response = await apiCall('reportes.php?tipo=ganadores');
    if (response.success) {
        const container = document.getElementById('resultadosReporte');
        
        let html = `
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">🏆 Top 5 Ganadores Generales</h3>
                <button onclick="imprimirReporte('ganadores')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-print mr-2"></i>Imprimir
                </button>
            </div>
            <div class="grid grid-cols-1 gap-4">
        `;
        
        response.data.forEach((proyecto, index) => {
            const medalla = index === 0 ? '🥇' : index === 1 ? '🥈' : index === 2 ? '🥉' : '🏅';
            const bgColor = index === 0 ? 'bg-yellow-50 border-yellow-300' : index === 1 ? 'bg-gray-50 border-gray-300' : index === 2 ? 'bg-orange-50 border-orange-300' : 'bg-white border-gray-200';
            
            html += `
                <div class="border-2 ${bgColor} rounded-lg p-6 flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="text-5xl mr-4">${medalla}</div>
                        <div>
                            <p class="text-2xl font-bold text-gray-800">${index + 1}° Lugar</p>
                            <p class="text-lg font-semibold text-gray-700">${proyecto.nombre}</p>
                            <p class="text-sm text-gray-500">ID: ${proyecto.id_proyecto} | ${proyecto.tipo_proyecto}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Puntaje</p>
                        <p class="text-4xl font-bold text-purple-600">${parseFloat(proyecto.puntaje).toFixed(2)}</p>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        container.innerHTML = html;
    }
}

async function mostrarReporteEvaluados() {
    const response = await apiCall('reportes.php?tipo=evaluados');
    if (response.success) {
        const container = document.getElementById('resultadosReporte');
        
        let html = `
            <div class="mb-4 flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Proyectos Completamente Evaluados</h3>
                <button onclick="imprimirReporte('evaluados')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-print mr-2"></i>Imprimir
                </button>
            </div>
            <p class="text-sm text-gray-600 mb-4">Total de proyectos evaluados: <strong>${response.data.length}</strong></p>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre del Proyecto</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 1</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 2</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Juez 3</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Estado</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
        `;
        
        response.data.forEach((row, index) => {
            const bgClass = index % 2 === 0 ? 'bg-white' : 'bg-gray-50';
            html += `
                <tr class="${bgClass}">
                    <td class="px-4 py-3 text-sm">${row.id_proyecto}</td>
                    <td class="px-4 py-3 text-sm font-medium">${row.nombre_proyecto}</td>
                    <td class="px-4 py-3 text-sm">${row.tipo_prototipo}</td>
                    <td class="px-4 py-3 text-sm">${row.juez_1}<br><span class="text-xs text-gray-500">${row.puntaje_juez_1} pts</span></td>
                    <td class="px-4 py-3 text-sm">${row.juez_2}<br><span class="text-xs text-gray-500">${row.puntaje_juez_2} pts</span></td>
                    <td class="px-4 py-3 text-sm">${row.juez_3}<br><span class="text-xs text-gray-500">${row.puntaje_juez_3} pts</span></td>
                    <td class="px-4 py-3 text-center"><span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">✓ Completo</span></td>
                </tr>
            `;
        });
        
        html += `
                    </tbody>
                </table>
            </div>
        `;
        
        container.innerHTML = html;
    }
}

async function mostrarEstadisticas() {
    const response = await apiCall('reportes.php?tipo=estadisticas');
    if (response.success) {
        const container = document.getElementById('resultadosReporte');
        const data = response.data;
        
        let html = `
            <h3 class="text-xl font-bold text-gray-800 mb-6">Estadísticas Generales del Sistema</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-6 text-white">
                    <i class="fas fa-project-diagram text-4xl mb-3 opacity-80"></i>
                    <p class="text-sm opacity-90">Total de Prototipos</p>
                    <p class="text-4xl font-bold">${data.total_prototipos}</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-6 text-white">
                    <i class="fas fa-check-circle text-4xl mb-3 opacity-80"></i>
                    <p class="text-sm opacity-90">Prototipos Evaluados</p>
                    <p class="text-4xl font-bold">${data.prototipos_evaluados}</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-6 text-white">
                    <i class="fas fa-users text-4xl mb-3 opacity-80"></i>
                    <p class="text-sm opacity-90">Total de Jueces</p>
                    <p class="text-4xl font-bold">${data.total_jueces}</p>
                </div>
            </div>
            
            <div class="bg-white border rounded-xl p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">Distribución por Tipo de Prototipo</h4>
                <div class="space-y-3">
        `;
        
        const total = data.total_prototipos;
        data.por_tipo.forEach(tipo => {
            const porcentaje = total > 0 ? (tipo.total / total * 100).toFixed(1) : 0;
            html += `
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="font-medium">${tipo.nombre}</span>
                        <span class="text-gray-600">${tipo.total} (${porcentaje}%)</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-gradient-to-r from-purple-500 to-blue-500 h-3 rounded-full transition-all" style="width: ${porcentaje}%"></div>
                    </div>
                </div>
            `;
        });
        
        html += `
                </div>
            </div>
        `;
        
        container.innerHTML = html;
    }
}

function imprimirReporte(tipo) {
    window.print();
}

function exportarReportes() {
    alert('Función de exportación en desarrollo. Los reportes se pueden imprimir usando el botón de imprimir en cada reporte.');
}
