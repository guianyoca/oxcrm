<div class="flex h-screen bg-ox-darker overflow-hidden font-sans text-slate-300">
    
    <!-- Sidebar Modularizado -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-16 glass border-b border-slate-800 flex items-center justify-between px-8 z-10">
            <h1 class="text-xl font-semibold text-white">Catálogo de Productos</h1>
            <button onclick="openProductModal()" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg text-sm font-medium transition-colors shadow-lg shadow-blue-500/20">
                + Nuevo Producto
            </button>
        </header>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto p-8 fade-in relative z-10">
            
            <div class="glass rounded-xl border border-slate-800 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="text-xs uppercase bg-slate-900/50 text-slate-300 border-b border-slate-800">
                            <tr>
                                <th scope="col" class="px-6 py-4 font-medium">Producto</th>
                                <th scope="col" class="px-6 py-4 font-medium">Descripción</th>
                                <th scope="col" class="px-6 py-4 font-medium">Precio</th>
                                <th scope="col" class="px-6 py-4 font-medium">Stock</th>
                                <th scope="col" class="px-6 py-4 font-medium text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody" class="divide-y divide-slate-800/50">
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                                    Cargando productos...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Nuevo Producto -->
    <div id="productModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-sm flex items-center justify-center">
        <div class="glass w-full max-w-md p-6 rounded-2xl border border-slate-700 fade-in m-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white">Registrar Producto</h2>
                <button onclick="closeProductModal()" class="text-slate-400 hover:text-white transition-colors">✕</button>
            </div>
            
            <form id="productForm" onsubmit="saveProduct(event)" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Nombre del Producto</label>
                    <input type="text" id="p_name" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Descripción</label>
                    <textarea id="p_desc" rows="3" class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none resize-none"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Precio ($)</label>
                        <input type="number" step="0.01" id="p_price" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1">Stock Inicial</label>
                        <input type="number" id="p_stock" value="0" required class="w-full px-4 py-2.5 bg-slate-900/50 border border-slate-700 rounded-lg text-white focus:border-ox-primary focus:ring-1 focus:ring-ox-primary outline-none">
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-800">
                    <button type="button" onclick="closeProductModal()" class="px-4 py-2 text-slate-300 hover:text-white transition-colors">Cancelar</button>
                    <button type="submit" class="px-4 py-2 bg-ox-primary hover:bg-blue-600 text-white rounded-lg shadow-lg shadow-blue-500/20 transition-all">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('productModal');
    const tbody = document.getElementById('productsTableBody');

    document.addEventListener('DOMContentLoaded', loadProducts);

    async function loadProducts() {
        try {
            const response = await OXCRM.api.get('/api/products');
            renderTable(response.data);
        } catch (e) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-red-400">Error al cargar datos.</td></tr>`;
        }
    }

    function renderTable(products) {
        if (!products || products.length === 0) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">No hay productos registrados.</td></tr>`;
            return;
        }

        let html = '';
        products.forEach(p => {
            const stockColor = p.stock > 10 ? 'text-green-400' : (p.stock > 0 ? 'text-yellow-400' : 'text-red-400');
            
            html += `
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="px-6 py-4 font-medium text-white">${p.name}</td>
                    <td class="px-6 py-4 text-xs text-slate-400 truncate max-w-xs">${p.description || '-'}</td>
                    <td class="px-6 py-4 font-medium text-ox-primary">$${parseFloat(p.price).toFixed(2)}</td>
                    <td class="px-6 py-4 font-bold ${stockColor}">${p.stock}</td>
                    <td class="px-6 py-4 text-right">
                        <button onclick="deleteProduct(${p.id})" class="text-slate-400 hover:text-red-400 transition-colors" title="Eliminar">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    async function saveProduct(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        btn.disabled = true;

        const data = {
            name: document.getElementById('p_name').value,
            description: document.getElementById('p_desc').value,
            price: document.getElementById('p_price').value,
            stock: document.getElementById('p_stock').value
        };

        try {
            const res = await OXCRM.api.post('/api/products', data);
            OXCRM.ui.showToast(res.message, 'success');
            closeProductModal();
            loadProducts();
        } catch (error) {} finally {
            btn.disabled = false;
        }
    }

    async function deleteProduct(id) {
        if (!confirm('¿Estás seguro de eliminar este producto?')) return;
        
        try {
            const res = await OXCRM.api.delete(`/api/products/${id}`);
            OXCRM.ui.showToast(res.message, 'success');
            loadProducts();
        } catch (error) {}
    }

    function openProductModal() {
        document.getElementById('productForm').reset();
        modal.classList.remove('hidden');
    }
    function closeProductModal() {
        modal.classList.add('hidden');
    }
</script>