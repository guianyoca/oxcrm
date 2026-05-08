<div class="flex h-screen bg-ox-darker overflow-hidden font-sans text-slate-300">
    
    <!-- Sidebar -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-16 glass border-b border-slate-800 flex items-center justify-between px-8 z-10">
            <h1 class="text-xl font-semibold text-ox-accent flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                Agente IA: Prospección Diaria
            </h1>
            <div class="text-sm text-slate-400">
                Sugerencias basadas en el último análisis.
            </div>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-8 fade-in relative z-10">
            
            <div class="grid grid-cols-1 gap-6" id="prospects-container">
                <!-- Skeleton / Loading -->
                <div class="glass p-6 rounded-xl border border-slate-800 text-center text-slate-500 py-12">
                    Cargando recomendaciones de la IA...
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', loadProspects);

    async function loadProspects() {
        try {
            const res = await OXCRM.api.get('/api/ai/prospects');
            renderProspects(res.data);
        } catch (e) {
            document.getElementById('prospects-container').innerHTML = `
                <div class="glass p-6 rounded-xl border border-red-900/50 text-center text-red-400 py-12">
                    Error al cargar los datos.
                </div>
            `;
        }
    }

    function renderProspects(prospects) {
        const container = document.getElementById('prospects-container');
        
        if (!prospects || prospects.length === 0) {
            container.innerHTML = `
                <div class="glass p-6 rounded-xl border border-slate-800 text-center text-slate-500 py-12 flex flex-col items-center">
                    <svg class="w-12 h-12 text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <p>No hay sugerencias pendientes.</p>
                    <p class="text-sm mt-1">El agente IA está analizando nuevos datos y notificará pronto.</p>
                </div>
            `;
            return;
        }

        let html = '';
        prospects.forEach(p => {
            const isPending = p.status === 'pending';
            const borderClass = isPending ? 'border-ox-accent/50 bg-ox-accent/5' : 'border-slate-800 opacity-60';
            
            const scoreColor = p.probability_score >= 90 ? 'text-green-400' : (p.probability_score >= 70 ? 'text-yellow-400' : 'text-slate-400');
            
            let statusBadge = '';
            if (p.status === 'called') statusBadge = '<span class="px-2 py-1 bg-green-500/20 text-green-400 rounded text-xs font-medium ml-3">Convertido a Lead</span>';
            if (p.status === 'ignored') statusBadge = '<span class="px-2 py-1 bg-red-500/20 text-red-400 rounded text-xs font-medium ml-3">Ignorado</span>';

            html += `
                <div class="glass p-6 rounded-xl border ${borderClass} transition-all">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h2 class="text-xl font-bold text-white">${p.client_name}</h2>
                                ${statusBadge}
                            </div>
                            <p class="text-sm text-slate-400 mb-4">
                                <span class="font-medium text-slate-300">Contacto:</span> ${p.client_phone || 'No registrado'}
                            </p>
                            
                            <div class="bg-slate-900/50 rounded-lg p-4 border border-slate-800/50 mb-4">
                                <p class="text-sm font-medium text-ox-primary mb-1">Producto a Ofrecer:</p>
                                <p class="text-white">${p.product_name} <span class="text-slate-400">($${p.product_price})</span></p>
                            </div>

                            <div>
                                <p class="text-sm font-medium text-ox-accent mb-1 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    Estrategia Generada por IA:
                                </p>
                                <p class="text-slate-300 text-sm italic border-l-2 border-ox-accent/50 pl-3">${p.strategy}</p>
                            </div>
                        </div>

                        <div class="flex flex-col items-end min-w-[200px]">
                            <div class="text-right mb-6">
                                <p class="text-xs text-slate-400 uppercase tracking-wider mb-1">Probabilidad de Éxito</p>
                                <p class="text-4xl font-bold ${scoreColor}">${parseFloat(p.probability_score).toFixed(1)}%</p>
                            </div>

                            ${isPending ? `
                                <div class="flex gap-2 w-full">
                                    <button onclick="updateStatus(${p.id}, 'ignored')" class="flex-1 px-4 py-2 border border-slate-700 hover:bg-slate-800 text-slate-300 rounded-lg text-sm font-medium transition-colors">
                                        Ignorar
                                    </button>
                                    <button onclick="updateStatus(${p.id}, 'called', ${p.client_id}, ${p.suggested_product_id}, ${p.product_price})" class="flex-1 px-4 py-2 bg-ox-accent hover:bg-purple-600 text-white rounded-lg text-sm font-medium transition-colors shadow-lg shadow-purple-500/20">
                                        Aceptar y Crear Lead
                                    </button>
                                </div>
                            ` : ''}
                        </div>

                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
    }

    async function updateStatus(id, status, clientId = null, productId = null, price = null) {
        let msg = status === 'ignored' ? '¿Ignorar esta recomendación?' : '¿Contactar cliente y crear oportunidad en el Pipeline?';
        if (!confirm(msg)) return;

        const payload = { status: status };
        
        if (status === 'called') {
            payload.create_lead = true;
            payload.client_id = clientId;
            payload.product_id = productId;
            payload.product_price = price;
        }

        try {
            const res = await OXCRM.api.post(`/api/ai/prospects/${id}/status`, payload);
            OXCRM.ui.showToast(res.message, 'success');
            loadProspects(); // Recargar la lista
        } catch (e) {
            // error manejado por app.js
        }
    }
</script>