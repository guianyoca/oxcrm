<div class="flex h-screen bg-ox-darker overflow-hidden font-sans text-slate-300">
    
    <!-- Sidebar Modularizado (En un proyecto real lo extraeríamos a un partial layout) -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-16 glass border-b border-slate-800 flex items-center justify-between px-8 z-10">
            <h1 class="text-xl font-semibold text-white">Gestión de Clientes</h1>
            <button onclick="openClientModal()" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-lg shadow-blue-500/20">
                + Nuevo Cliente
            </button>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-8 fade-in relative z-10">
            
            <div class="glass rounded-xl border border-slate-800 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="text-xs uppercase bg-slate-900/50 text-slate-300 border-b border-slate-800">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-medium">Nombre</th>
                                <th scope="col" class="px-6 py-4 font-medium">Contacto</th>
                                <th scope="col" class="px-6 py-4 font-medium">Origen</th>
                                <th scope="col" class="px-6 py-4 font-medium">Registro</th>
                                <th scope="col" class="px-6 py-4 font-medium text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="clientsTableBody" class="divide-y divide-slate-800/50">
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                    Cargando clientes...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Nuevo Cliente -->
    <div id="clientModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center">
        <div class="glass w-full max-w-md p-6 rounded-2xl border border-slate-700 fade-in m-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white">Registrar Cliente</h2>
                <button onclick="closeClientModal()" class="text-slate-400 hover:text-white transition-colors">✕</button>
            </div>
            
            <form id="clientForm" onsubmit="saveClient(event)" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Nombre Completo</label>
                    <input type="text" id="c_name" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Correo Electrónico</label>
                    <input type="email" id="c_email" class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Teléfono (WhatsApp)</label>
                    <input type="text" id="c_phone" class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Origen</label>
                    <select id="c_source" class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                        <option value="manual">Manual</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="instagram">Instagram</option>
                        <option value="facebook">Facebook</option>
                    </select>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-800">
                    <button type="button" onclick="closeClientModal()" class="px-4 py-2 text-slate-300 hover:text-white transition-colors">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg shadow-lg shadow-blue-500/20 transition-all">Guardar Cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Variables globales
    const modal = document.getElementById('clientModal');
    const tbody = document.getElementById('clientsTableBody');

    // Inicialización
    document.addEventListener('DOMContentLoaded', loadClients);

    // Cargar clientes asincrónicamente
    async function loadClients() {
        try {
            const response = await OXCRM.api.get('/api/clients');
            renderTable(response.data);
        } catch (e) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-red-400">Error al cargar datos.</td></tr>`;
        }
    }

    // Renderizar tabla
    function renderTable(clients) {
        if (!clients || clients.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">No hay clientes registrados.</td></tr>`;
            return;
        }

        let html = '';
        clients.forEach(c => {
            const sourceColor = c.source === 'whatsapp' ? 'text-green-400' : (c.source === 'instagram' ? 'text-pink-400' : 'text-blue-400');
            const date = new Date(c.created_at).toLocaleDateString('es-ES');
            
            html += `
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">${c.name}</td>
                    <td class="px-6 py-4">
                        <div class="text-xs">${c.email || '-'}</div>
                        <div class="text-xs text-slate-500">${c.phone || '-'}</div>
                    </td>
                    <td class="px-6 py-4 uppercase text-xs font-semibold ${sourceColor}">${c.source}</td>
                    <td class="px-6 py-4 text-xs">${date}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="deleteClient(${c.id})" class="text-slate-400 hover:text-red-400 transition-colors" title="Eliminar">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    // Guardar cliente (Crear)
    async function saveClient(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;

        const data = {
            name: document.getElementById('c_name').value,
            email: document.getElementById('c_email').value,
            phone: document.getElementById('c_phone').value,
            source: document.getElementById('c_source').value
        };

        try {
            const res = await OXCRM.api.post('/api/clients', data);
            OXCRM.ui.showToast(res.message, 'success');
            closeClientModal();
            loadClients(); // Recargar tabla
        } catch (error) {
            // Error handled by API wrapper
        } finally {
            btn.disabled = false;
        }
    }

    // Eliminar Cliente
    async function deleteClient(id) {
        if (!confirm('¿Estás seguro de eliminar este cliente?')) return;
        
        try {
            const res = await OXCRM.api.delete(`/api/clients/${id}`);
            OXCRM.ui.showToast(res.message, 'success');
            loadClients();
        } catch (error) {}
    }

    // Modales
    function openClientModal() {
        document.getElementById('clientForm').reset();
        modal.classList.remove('hidden');
    }
    function closeClientModal() {
        modal.classList.add('hidden');
    }
</script>