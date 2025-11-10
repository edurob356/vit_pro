// Global state
const state = {
    user: null,
    prototipos: [],
    jueces: [],
    tipos: [],
    currentTab: 'prototipos',
    selectedTipo: null
};

const API_URL = 'api/';

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    setupEventListeners();
});

function initializeApp() {
    loadTipos();
    loadPrototipos();
    loadJueces();
    updateStats();
}

function setupEventListeners() {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            switchTab(this.dataset.tab);
        });
    });
    
    document.getElementById('btnLogin').addEventListener('click', showLoginModal);
    document.getElementById('btnLogout').addEventListener('click', logout);
    document.getElementById('btnNuevoPrototipo').addEventListener('click', () => showPrototipoModal());
    document.getElementById('btnNuevoJuez').addEventListener('click', showJuezModal);
}

function switchTab(tabName) {
    state.currentTab = tabName;
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active', 'border-purple-500', 'text-purple-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
    activeBtn.classList.add('active', 'border-purple-500', 'text-purple-600');
    activeBtn.classList.remove('border-transparent', 'text-gray-500');
    
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    document.getElementById(`${tabName}Tab`).classList.remove('hidden');
    
    // Cargar contenido específico
    if (tabName === 'evaluaciones') {
        loadMisEvaluaciones();
    } else if (tabName === 'reportes') {
        loadReportes();
    }
}

async function apiCall(endpoint, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: { 'Content-Type': 'application/json' }
    };
    if (data) options.body = JSON.stringify(data);
    
    try {
        const response = await fetch(API_URL + endpoint, options);
        return await response.json();
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, message: 'Error de conexión' };
    }
}

async function loadTipos() {
    const response = await apiCall('tipos.php');
    if (response.success) {
        state.tipos = response.data;
        renderFiltroTipos();
    }
}

async function loadPrototipos(tipoId = null) {
    let endpoint = 'prototipos.php';
    if (tipoId) endpoint += `?tipo_id=${tipoId}`;
    const response = await apiCall(endpoint);
    if (response.success) {
        state.prototipos = response.data;
        renderPrototipos();
        updateStats();
    }
}

async function loadJueces() {
    const response = await apiCall('jueces.php');
    if (response.success) {
        state.jueces = response.data;
        renderJueces();
        updateStats();
    }
}

function renderFiltroTipos() {
    const container = document.getElementById('filtroTipos');
    let html = `<button class="px-4 py-2 rounded-lg border-2 ${!state.selectedTipo ? 'border-purple-500 bg-purple-50 text-purple-700' : 'border-gray-300 text-gray-700'} hover:border-purple-500 transition" onclick="filterByTipo(null)">Todos</button>`;
    state.tipos.forEach(tipo => {
        html += `<button class="px-4 py-2 rounded-lg border-2 ${state.selectedTipo === tipo.id ? 'border-purple-500 bg-purple-50 text-purple-700' : 'border-gray-300 text-gray-700'} hover:border-purple-500 transition" onclick="filterByTipo(${tipo.id})">${tipo.nombre} (${tipo.total_prototipos})</button>`;
    });
    container.innerHTML = html;
}

function renderPrototipos() {
    const container = document.getElementById('listaPrototipos');
    if (state.prototipos.length === 0) {
        container.innerHTML = '<div class="col-span-3 text-center py-12 text-gray-500"><i class="fas fa-inbox text-6xl mb-4"></i><p class="text-lg">No hay prototipos registrados</p></div>';
        return;
    }
    
    let html = '';
    state.prototipos.forEach(prototipo => {
        const estadoBadge = getEstadoBadge(prototipo.estado);
        html += `
            <div class="border rounded-xl p-6 card-hover cursor-pointer" onclick="viewPrototipo(${prototipo.id})">
                <div class="flex justify-between items-start mb-4">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: ${prototipo.tipo_color}20; color: ${prototipo.tipo_color}">${prototipo.tipo_nombre}</span>
                    ${estadoBadge}
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">${prototipo.nombre}</h3>
                <p class="text-gray-600 text-sm mb-4">${(prototipo.descripcion || 'Sin descripción').substring(0, 100)}...</p>
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <div><i class="fas fa-users mr-1"></i>${prototipo.integrantes.length} integrantes</div>
                    <div><i class="fas fa-gavel mr-1"></i>${prototipo.jueces_evaluados}/${prototipo.jueces_asignados} jueces</div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function renderJueces() {
    const container = document.getElementById('listaJueces');
    if (state.jueces.length === 0) {
        container.innerHTML = '<div class="col-span-3 text-center py-12 text-gray-500"><i class="fas fa-user-slash text-6xl mb-4"></i><p class="text-lg">No hay jueces registrados</p></div>';
        return;
    }
    
    let html = '';
    state.jueces.forEach(juez => {
        html += `
            <div class="border rounded-xl p-6 card-hover">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-full bg-blue-500 flex items-center justify-center text-white text-xl font-bold mr-4">${juez.nombre.charAt(0)}</div>
                    <div>
                        <h3 class="font-bold text-gray-800">${juez.nombre}</h3>
                        <p class="text-sm text-gray-500">${juez.especialidad || 'Sin especialidad'}</p>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center text-gray-600"><i class="fas fa-envelope w-5"></i><span class="ml-2">${juez.email}</span></div>
                    <div class="flex items-center text-gray-600"><i class="fas fa-clipboard-list w-5"></i><span class="ml-2">${juez.prototipos_asignados} prototipos asignados</span></div>
                </div>
            </div>
        `;
    });
    container.innerHTML = html;
}

function getEstadoBadge(estado) {
    const badges = {
        'pendiente': '<span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded-full">Pendiente</span>',
        'en_evaluacion': '<span class="px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded-full">En Evaluación</span>',
        'evaluado': '<span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">Evaluado</span>',
        'finalizado': '<span class="px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">Finalizado</span>'
    };
    return badges[estado] || '';
}

function updateStats() {
    document.getElementById('statPrototipos').textContent = state.prototipos.length;
    document.getElementById('statJueces').textContent = state.jueces.length;
    document.getElementById('statEvaluacion').textContent = state.prototipos.filter(p => p.estado === 'en_evaluacion').length;
    document.getElementById('statEvaluados').textContent = state.prototipos.filter(p => p.estado === 'evaluado').length;
}

function filterByTipo(tipoId) {
    state.selectedTipo = tipoId;
    loadPrototipos(tipoId);
}

function showLoginModal() {
    const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeModal(event)">
            <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4" onclick="event.stopPropagation()">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Iniciar Sesión</h2>
                <form id="loginForm" onsubmit="handleLogin(event)">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Contraseña</label>
                        <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg transition">Iniciar Sesión</button>
                        <button type="button" onclick="closeModal()" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancelar</button>
                    </div>
                </form>
                <p class="mt-4 text-sm text-gray-600 text-center">Usuario de prueba: admin@cbtis258.edu.mx / admin123</p>
            </div>
        </div>
    `;
    document.getElementById('modalContainer').innerHTML = modal;
}

async function handleLogin(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const data = {
        action: 'login',
        email: formData.get('email'),
        password: formData.get('password')
    };
    
    const response = await apiCall('auth.php', 'POST', data);
    if (response.success) {
        state.user = response.data;
        document.getElementById('btnLogin').classList.add('hidden');
        document.getElementById('btnLogout').classList.remove('hidden');
        document.getElementById('userInfo').classList.remove('hidden');
        document.getElementById('userInfo').textContent = response.data.nombre;
        closeModal();
        alert('Sesión iniciada correctamente');
    } else {
        alert(response.message || 'Error al iniciar sesión');
    }
}

function logout() {
    state.user = null;
    document.getElementById('btnLogin').classList.remove('hidden');
    document.getElementById('btnLogout').classList.add('hidden');
    document.getElementById('userInfo').classList.add('hidden');
    alert('Sesión cerrada');
}

function showPrototipoModal() {
    const tipos = state.tipos.map(t => `<option value="${t.id}">${t.nombre}</option>`).join('');
    const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto" onclick="closeModal(event)">
            <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 my-8" onclick="event.stopPropagation()">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Nuevo Prototipo</h2>
                <form id="prototipoForm" onsubmit="handlePrototipo(event)">
                    <div class="space-y-4">
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Nombre</label><input type="text" name="nombre" required class="w-full px-4 py-2 border border-gray-300 rounded-lg"></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label><select name="tipo_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg"><option value="">Seleccione</option>${tipos}</select></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Descripción</label><textarea name="descripcion" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Objetivo</label><textarea name="objetivo" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg"></textarea></div>
                    </div>
                    <div class="flex gap-3 mt-6">
                        <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg">Crear</button>
                        <button type="button" onclick="closeModal()" class="px-6 py-2 border border-gray-300 rounded-lg">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    `;
    document.getElementById('modalContainer').innerHTML = modal;
}

async function handlePrototipo(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const data = {
        nombre: formData.get('nombre'),
        tipo_id: formData.get('tipo_id'),
        descripcion: formData.get('descripcion'),
        objetivo: formData.get('objetivo'),
        integrantes: []
    };
    
    const response = await apiCall('prototipos.php', 'POST', data);
    if (response.success) {
        closeModal();
        loadPrototipos();
        alert('Prototipo creado exitosamente');
    } else {
        alert(response.message || 'Error al crear prototipo');
    }
}

function showJuezModal() {
    const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" onclick="closeModal(event)">
            <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4" onclick="event.stopPropagation()">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Registrar Nuevo Juez</h2>
                <form id="juezForm" onsubmit="handleJuez(event)">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user mr-1"></i>Nombre Completo *
                            </label>
                            <input type="text" name="nombre" required minlength="3" 
                                   placeholder="Ej: Dr. Juan Pérez García"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-1"></i>Email *
                            </label>
                            <input type="email" name="email" required 
                                   placeholder="ejemplo@cbtis258.edu.mx"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock mr-1"></i>Contraseña *
                            </label>
                            <input type="password" name="password" required minlength="6"
                                   placeholder="Mínimo 6 caracteres"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Mínimo 6 caracteres</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-briefcase mr-1"></i>Especialidad (Opcional)
                            </label>
                            <input type="text" name="especialidad" 
                                   placeholder="Ej: Tecnología e Innovación"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">* Campos obligatorios</p>
                    <div class="flex gap-3 mt-6">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition">
                            <i class="fas fa-user-plus mr-2"></i>Registrar Juez
                        </button>
                        <button type="button" onclick="closeModal()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    `;
    document.getElementById('modalContainer').innerHTML = modal;
}

async function handleJuez(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    
    // Validar campos
    const nombre = formData.get('nombre');
    const email = formData.get('email');
    const password = formData.get('password');
    
    if (!nombre || !email || !password) {
        alert('Por favor complete todos los campos obligatorios');
        return;
    }
    
    // Validar formato de email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Por favor ingrese un email válido');
        return;
    }
    
    // Validar longitud de contraseña
    if (password.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres');
        return;
    }
    
    const data = {
        action: 'register',
        nombre: nombre,
        email: email,
        password: password,
        especialidad: formData.get('especialidad') || '',
        rol: 'juez'
    };
    
    const response = await apiCall('auth.php', 'POST', data);
    if (response.success) {
        closeModal();
        loadJueces();
        alert('✅ Juez registrado exitosamente');
    } else {
        alert('❌ Error: ' + (response.message || 'No se pudo registrar el juez'));
    }
}

function viewPrototipo(id) {
    const prototipo = state.prototipos.find(p => p.id == id);
    if (!prototipo) return;
    
    const integrantes = prototipo.integrantes.map(i => `
        <div class="flex items-center py-2 border-b">
            <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-semibold mr-3">${i.nombre.charAt(0)}</div>
            <div class="flex-1">
                <p class="font-medium text-gray-800">${i.nombre}</p>
                <p class="text-sm text-gray-500">${i.rol || 'Sin rol'}</p>
            </div>
        </div>
    `).join('');
    
    const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto" onclick="closeModal(event)">
            <div class="bg-white rounded-2xl p-8 max-w-3xl w-full mx-4 my-8" onclick="event.stopPropagation()">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-2">${prototipo.nombre}</h2>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: ${prototipo.tipo_color}20; color: ${prototipo.tipo_color}">${prototipo.tipo_nombre}</span>
                    </div>
                    ${getEstadoBadge(prototipo.estado)}
                </div>
                <div class="space-y-6">
                    <div><h3 class="font-semibold text-gray-700 mb-2">Descripción</h3><p class="text-gray-600">${prototipo.descripcion || 'Sin descripción'}</p></div>
                    <div><h3 class="font-semibold text-gray-700 mb-3">Integrantes</h3>${integrantes || '<p class="text-gray-500">No hay integrantes</p>'}</div>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div><p class="text-sm text-gray-600">Jueces asignados</p><p class="text-2xl font-bold">${prototipo.jueces_asignados}</p></div>
                        <div><p class="text-sm text-gray-600">Evaluaciones</p><p class="text-2xl font-bold">${prototipo.jueces_evaluados}</p></div>
                    </div>
                </div>
                <button onclick="closeModal()" class="mt-6 w-full py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cerrar</button>
            </div>
        </div>
    `;
    document.getElementById('modalContainer').innerHTML = modal;
}

function closeModal(event) {
    if (!event || event.target === event.currentTarget) {
        document.getElementById('modalContainer').innerHTML = '';
    }
}

// Funciones para evaluaciones de jueces
async function loadMisEvaluaciones() {
    const container = document.getElementById('listaEvaluaciones');
    
    if (!state.user || state.user.rol !== 'juez') {
        container.innerHTML = `
            <div class="text-center py-12 text-gray-500">
                <i class="fas fa-lock text-6xl mb-4"></i>
                <p class="text-lg">Debe iniciar sesión como juez para evaluar prototipos</p>
            </div>
        `;
        return;
    }
    
    const response = await apiCall(`evaluaciones.php?juez_id=${state.user.id}`);
    if (response.success) {
        if (response.data.length === 0) {
            container.innerHTML = `
                <div class="text-center py-12 text-gray-500">
                    <i class="fas fa-clipboard-list text-6xl mb-4"></i>
                    <p class="text-lg">No tiene prototipos asignados para evaluar</p>
                </div>
            `;
            return;
        }
        
        let html = '<div class="space-y-4">';
        response.data.forEach(prototipo => {
            const evaluado = prototipo.evaluacion_id !== null;
            const puntaje = prototipo.puntaje || 0;
            
            html += `
                <div class="border rounded-lg p-6 hover:shadow-lg transition">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-2">
                                <h3 class="text-lg font-bold text-gray-800">${prototipo.nombre}</h3>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold" style="background-color: ${prototipo.tipo_color}20; color: ${prototipo.tipo_color}">
                                    ${prototipo.tipo_nombre}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mb-3">${prototipo.descripcion || 'Sin descripción'}</p>
                            <div class="flex items-center gap-4 text-sm text-gray-500">
                                <span><i class="fas fa-hashtag mr-1"></i>ID: ${prototipo.id}</span>
                                <span><i class="fas fa-check-circle mr-1"></i>${prototipo.evaluaciones_completadas}/3 evaluaciones</span>
                                ${evaluado ? `<span class="text-green-600 font-semibold"><i class="fas fa-star mr-1"></i>Puntaje: ${puntaje}</span>` : ''}
                            </div>
                        </div>
                        <button class="ml-4 px-6 py-3 ${evaluado ? 'bg-green-600 hover:bg-green-700' : 'bg-purple-600 hover:bg-purple-700'} text-white rounded-lg transition font-semibold" onclick="evaluarPrototipo(${prototipo.id})">
                            <i class="fas ${evaluado ? 'fa-edit' : 'fa-star'} mr-2"></i>
                            ${evaluado ? 'Editar Evaluación' : 'Evaluar Ahora'}
                        </button>
                    </div>
                </div>
            `;
        });
        html += '</div>';
        container.innerHTML = html;
    }
}

async function evaluarPrototipo(prototipoId) {
    if (!state.user || state.user.rol !== 'juez') {
        alert('Debe iniciar sesión como juez');
        return;
    }
    
    // Obtener datos del prototipo
    const prototipo = state.prototipos.find(p => p.id == prototipoId);
    if (!prototipo) {
        // Cargar prototipo si no está en el estado
        const response = await apiCall(`prototipos.php`);
        if (response.success) {
            const proto = response.data.find(p => p.id == prototipoId);
            if (proto) {
                showEvaluacionModal(proto);
            }
        }
    } else {
        showEvaluacionModal(prototipo);
    }
}

async function showEvaluacionModal(prototipo) {
    // Obtener evaluación existente si la hay
    const response = await apiCall(`evaluaciones.php?prototipo_id=${prototipo.id}&juez_id=${state.user.id}`);
    const evaluacionExistente = response.success && response.data ? response.data : null;
    
    const puntajeActual = evaluacionExistente ? evaluacionExistente.puntaje : '';
    const comentariosActuales = evaluacionExistente ? evaluacionExistente.comentarios || '' : '';
    
    const modal = `
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto" onclick="closeModal(event)">
            <div class="bg-white rounded-2xl p-8 max-w-2xl w-full mx-4 my-8" onclick="event.stopPropagation()">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Evaluación de Prototipo</h2>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: ${prototipo.tipo_color}20; color: ${prototipo.tipo_color}">
                            ${prototipo.tipo_nombre}
                        </span>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-gray-800 mb-2">${prototipo.nombre}</h3>
                    <p class="text-sm text-gray-600 mb-2">${prototipo.descripcion || 'Sin descripción'}</p>
                    <p class="text-xs text-gray-500"><strong>ID del Proyecto:</strong> ${prototipo.id}</p>
                </div>
                
                <form id="evaluacionForm" onsubmit="guardarEvaluacion(event, ${prototipo.id})">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-user-tie mr-2"></i>Juez
                        </label>
                        <input type="text" value="${state.user.nombre} (ID: ${state.user.id})" disabled class="w-full px-4 py-2 bg-gray-100 border border-gray-300 rounded-lg">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-star mr-2"></i>Puntaje (0-100)
                        </label>
                        <input type="number" name="puntaje" min="0" max="100" step="0.01" required value="${puntajeActual}" 
                               class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-2xl font-bold text-center"
                               placeholder="Ingrese el puntaje">
                        <p class="text-xs text-gray-500 mt-1 text-center">Ingrese un valor entre 0 y 100</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-comment mr-2"></i>Comentarios (Opcional)
                        </label>
                        <textarea name="comentarios" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500" placeholder="Observaciones sobre el prototipo...">${comentariosActuales}</textarea>
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 rounded-lg transition font-semibold">
                            <i class="fas fa-save mr-2"></i>Guardar Evaluación
                        </button>
                        <button type="button" onclick="closeModal()" class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                            Cancelar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    `;
    
    document.getElementById('modalContainer').innerHTML = modal;
}

async function guardarEvaluacion(event, prototipoId) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const puntaje = parseFloat(formData.get('puntaje'));
    
    if (puntaje < 0 || puntaje > 100) {
        alert('El puntaje debe estar entre 0 y 100');
        return;
    }
    
    const data = {
        prototipo_id: prototipoId,
        juez_id: state.user.id,
        puntaje: puntaje,
        comentarios: formData.get('comentarios')
    };
    
    const response = await apiCall('evaluaciones.php', 'POST', data);
    if (response.success) {
        closeModal();
        loadMisEvaluaciones();
        alert('Evaluación guardada exitosamente');
    } else {
        alert(response.message || 'Error al guardar la evaluación');
    }
}
