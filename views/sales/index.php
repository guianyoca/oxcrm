<div class="flex h-screen bg-ox-darker overflow-hidden font-sans text-slate-300">
    
    <!-- Sidebar -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-16 glass border-b border-slate-800 flex items-center justify-between px-8 z-10">
            <h1 class="text-xl font-semibold text-white">Pipeline de Ventas</h1>
            <button onclick="openSaleModal()" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-lg shadow-blue-500/20">
                + Nueva Oportunidad
            </button>
        </header>

        <!-- Kanban Board Content -->
        <div class="flex-1 overflow-x-auto overflow-y-hidden p-6 fade-in relative z-10">
            
            <div class="flex h-full space-x-6 min-w-max pb-4">
                
                <!-- Columna Lead -->
                <div class="w-80 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4 px-1">
                        <h3 class="font-medium text-slate-400 uppercase text-sm tracking-wider">Leads</h3>
                        <span class="bg-slate-800 text-xs px-2 py-1 rounded-full text-slate-400" id="count-lead">0</span>
                    </div>
                    <div class="flex-1 glass rounded-xl border border-slate-800 p-3 overflow-y-auto space-y-3 kanban-col" data-status="lead" ondragover="allowDrop(event)" ondrop="drop(event)">
                        <!-- Tarjetas inyectadas por JS -->
                    </div>
                </div>

                <!-- Columna Negociación -->
                <div class="w-80 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4 px-1">
                        <h3 class="font-medium text-ox-primary uppercase text-sm tracking-wider">Negociación</h3>
                        <span class="bg-blue-900/50 text-xs px-2 py-1 rounded-full text-blue-400" id="count-negotiation">0</span>
                    </div>
                    <div class="flex-1 glass rounded-xl border border-slate-800 p-3 overflow-y-auto space-y-3 kanban-col" data-status="negotiation" ondragover="allowDrop(event)" ondrop="drop(event)">
                    </div>
                </div>

                <!-- Columna Ganadas -->
                <div class="w-80 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4 px-1">
                        <h3 class="font-medium text-green-500 uppercase text-sm tracking-wider">Ganadas</h3>
                        <span class="bg-green-900/50 text-xs px-2 py-1 rounded-full text-green-400" id="count-won">0</span>
                    </div>
                    <div class="flex-1 glass rounded-xl border border-slate-800 border-t-2 border-t-green-500/50 p-3 overflow-y-auto space-y-3 kanban-col" data-status="won" ondragover="allowDrop(event)" ondrop="drop(event)">
                    </div>
                </div>

                <!-- Columna Perdidas -->
                <div class="w-80 flex flex-col h-full">
                    <div class="flex items-center justify-between mb-4 px-1">
                        <h3 class="font-medium text-red-500 uppercase text-sm tracking-wider">Perdidas</h3>
                        <span class="bg-red-900/50 text-xs px-2 py-1 rounded-full text-red-400" id="count-lost">0</span>
                    </div>
                    <div class="flex-1 glass rounded-xl border border-slate-800 border-t-2 border-t-red-500/50 p-3 overflow-y-auto space-y-3 kanban-col" data-status="lost" ondragover="allowDrop(event)" ondrop="drop(event)">
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Modal Nueva Oportunidad -->
    <div id="saleModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center">
        <div class="glass w-full max-w-md p-6 rounded-2xl border border-slate-700 fade-in m-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white">Nueva Oportunidad</h2>
                <button onclick="closeSaleModal()" class="text-slate-400 hover:text-white transition-colors">✕</button>
            </div>
            
            <form id="saleForm" onsubmit="saveSale(event)" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Cliente</label>
                    <select id="s_client" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                        <option value="">Seleccione un cliente...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Producto / Servicio</label>
                    <select id="s_product" required onchange="updatePriceHint()" class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                        <option value="">Seleccione un producto...</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Monto Acordado ($)</label>
                    <input type="number" step="0.01" id="s_amount" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-800">
                    <button type="button" onclick="closeSaleModal()" class="px-4 py-2 text-slate-300 hover:text-white transition-colors">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg shadow-lg shadow-blue-500/20 transition-all">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let globalProducts = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadSales();
        loadSelectData();
    });

    async function loadSelectData() {
        try {
            const [clientsRes, productsRes] = await Promise.all([
                OXCRM.api.get('/api/clients'),
                OXCRM.api.get('/api/products')
            ]);
            
            const clientSelect = document.getElementById('s_client');
            clientsRes.data.forEach(c => {
                clientSelect.innerHTML += `<option value="${c.id}">${c.name}</option>`;
            });

            globalProducts = productsRes.data;
            const productSelect = document.getElementById('s_product');
            globalProducts.forEach(p => {
                productSelect.innerHTML += `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`;
            });
        } catch (e) {
            console.error('Error loading selects', e);
        }
    }

    function updatePriceHint() {
        const select = document.getElementById('s_product');
        const price = select.options[select.selectedIndex]?.dataset.price;
        if (price) {
            document.getElementById('s_amount').value = price;
        }
    }

    async function loadSales() {
        try {
            const response = await OXCRM.api.get('/api/sales');
            renderKanban(response.data);
        } catch (e) {
            OXCRM.ui.showToast('Error al cargar pipeline', 'error');
        }
    }

    function renderKanban(sales) {
        // Limpiar columnas
        document.querySelectorAll('.kanban-col').forEach(col => col.innerHTML = '');
        let counts = { lead: 0, negotiation: 0, won: 0, lost: 0 };

        sales.forEach(sale => {
            const col = document.querySelector(`.kanban-col[data-status="${sale.status}"]`);
            if (col) {
                counts[sale.status]++;
                
                const date = new Date(sale.created_at).toLocaleDateString('es-ES', {month: 'short', day: 'numeric'});
                const isWon = sale.status === 'won';
                const colorBorder = isWon ? 'border-l-4 border-l-green-500' : 'border border-slate-700';

                col.innerHTML += `
                    <div class="bg-slate-900/80 p-4 rounded-lg shadow-sm cursor-grab active:cursor-grabbing hover:bg-slate-800 transition-colors ${colorBorder}" 
                         draggable="true" ondragstart="drag(event)" data-id="${sale.id}">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="font-medium text-white text-sm truncate pr-2">${sale.client_name}</h4>
                            <span class="text-xs text-slate-500 whitespace-nowrap">${date}</span>
                        </div>
                        <p class="text-xs text-slate-400 truncate mb-3">${sale.product_name}</p>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-ox-primary text-sm">$${parseFloat(sale.amount).toFixed(2)}</span>
                            <div class="w-6 h-6 rounded-full bg-slate-800 flex items-center justify-center text-[10px] text-slate-400 font-bold border border-slate-700">
                                ${sale.client_name.substring(0,2).toUpperCase()}
                            </div>
                        </div>
                    </div>
                `;
            }
        });

        // Actualizar contadores
        Object.keys(counts).forEach(key => {
            document.getElementById(`count-${key}`).innerText = counts[key];
        });
    }

    async function saveSale(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;

        const data = {
            client_id: document.getElementById('s_client').value,
            product_id: document.getElementById('s_product').value,
            amount: document.getElementById('s_amount').value
        };

        try {
            const res = await OXCRM.api.post('/api/sales', data);
            OXCRM.ui.showToast(res.message, 'success');
            closeSaleModal();
            loadSales();
        } catch (error) {} finally {
            btn.disabled = false;
        }
    }

    function openSaleModal() {
        document.getElementById('saleForm').reset();
        document.getElementById('saleModal').classList.remove('hidden');
    }
    function closeSaleModal() {
        document.getElementById('saleModal').classList.add('hidden');
    }

    // Drag and Drop Logic
    function drag(ev) {
        ev.dataTransfer.setData("sale_id", ev.target.dataset.id);
        ev.target.classList.add('opacity-50');
    }

    function allowDrop(ev) {
        ev.preventDefault();
        const col = ev.target.closest('.kanban-col');
        if(col) col.classList.add('bg-slate-800/50');
    }

    async function drop(ev) {
        ev.preventDefault();
        const col = ev.target.closest('.kanban-col');
        
        document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('bg-slate-800/50'));
        document.querySelectorAll('[draggable]').forEach(el => el.classList.remove('opacity-50'));

        if (!col) return;

        const saleId = ev.dataTransfer.getData("sale_id");
        const newStatus = col.dataset.status;

        // Optimistic UI Update
        const card = document.querySelector(`[data-id="${saleId}"]`);
        if (card && card.parentElement !== col) {
            col.appendChild(card);
            
            try {
                await OXCRM.api.post(`/api/sales/${saleId}/status`, { status: newStatus });
                // Recargar todo silenciosamente para re-calcular montos/contadores si es necesario
                loadSales(); 
            } catch (e) {
                // Si falla, revertir recargando
                loadSales();
            }
        }
    }

    // Limpiar estilos al salir de zona de drop
    document.addEventListener('dragover', (e) => {
        if (!e.target.closest('.kanban-col')) {
            document.querySelectorAll('.kanban-col').forEach(c => c.classList.remove('bg-slate-800/50'));
        }
    });
</script>