<div class="flex h-screen bg-ox-darker overflow-hidden font-sans text-slate-300">
    
    <!-- Sidebar -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden relative">
        
        <!-- Header -->
        <header class="h-16 glass border-b border-slate-800 flex items-center justify-between px-8 z-10">
            <h1 class="text-xl font-semibold text-white">Resumen General</h1>
            <div class="flex items-center space-x-4">
                <button class="text-slate-400 hover:text-white relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-ox-darker"></span>
                </button>
                <div class="w-8 h-8 rounded-full bg-gradient-to-r from-ox-primary to-ox-accent flex items-center justify-center text-white font-bold text-sm">
                    JD
                </div>
            </div>
        </header>

        <!-- Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-8 fade-in relative z-10">
            
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Stat Card 1 -->
                <div class="glass p-6 rounded-xl border border-slate-800 hover:border-slate-700 transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-sm font-medium">Ventas Ganadas</h3>
                        <div class="p-2 bg-green-500/10 rounded-lg text-green-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white" id="metric-sales">$0.00</p>
                </div>

                <!-- Stat Card 2 -->
                <div class="glass p-6 rounded-xl border border-slate-800 hover:border-slate-700 transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-slate-400 text-sm font-medium">Total Clientes</h3>
                        <div class="p-2 bg-ox-primary/10 rounded-lg text-ox-primary">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-white" id="metric-clients">0</p>
                </div>

                <!-- Stat Card 3 (AI Recommendation) -->
                <div class="glass p-6 rounded-xl border border-ox-accent/50 bg-ox-accent/5 hover:border-ox-accent transition-colors col-span-1 md:col-span-2">
                    <div class="flex items-start justify-between">
                        <div id="ai-prospect-container">
                            <div class="flex items-center mb-2">
                                <svg class="w-5 h-5 text-ox-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                <h3 class="text-ox-accent font-semibold">Agente IA: Prospección Diaria</h3>
                            </div>
                            <p class="text-slate-400 text-sm mt-2">Analizando datos históricos para encontrar oportunidades...</p>
                        </div>
                        <button onclick="simulateN8nProspecting()" class="px-4 py-2 bg-ox-darker border border-ox-accent text-ox-accent hover:bg-ox-accent hover:text-white rounded-lg text-sm font-medium transition-colors">
                            Forzar Análisis
                        </button>
                    </div>
                </div>
            </div>

            <!-- Charts / Tables Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Chart Area -->
                <div class="glass p-6 rounded-xl border border-slate-800 lg:col-span-2">
                    <h3 class="text-white font-medium mb-4">Pipeline de Ventas (Oportunidades)</h3>
                    <div class="w-full h-80 relative">
                        <canvas id="pipelineChart"></canvas>
                    </div>
                </div>

                <!-- Recent Activity / Logs -->
                <div class="glass p-6 rounded-xl border border-slate-800 flex flex-col h-full">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-white font-medium">Log de IA Reciente</h3>
                        <button onclick="simulateN8nLog()" class="text-xs text-ox-primary hover:underline">Simular Webhook</button>
                    </div>
                    <div class="space-y-4 overflow-y-auto flex-1 pr-2" id="ai-logs-container">
                        <p class="text-sm text-slate-500">Esperando datos de n8n...</p>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
    let pipelineChartInstance = null;

    document.addEventListener('DOMContentLoaded', loadDashboardData);

    async function loadDashboardData() {
        try {
            const res = await OXCRM.api.get('/api/dashboard/metrics');
            const data = res.data;

            // 1. Update Metrics
            document.getElementById('metric-sales').innerText = `$${parseFloat(data.total_sales).toLocaleString('en-US', {minimumFractionDigits: 2})}`;
            document.getElementById('metric-clients').innerText = data.total_clients;

            // 2. Render Chart
            renderChart(data.pipeline);

            // 3. Render AI Logs
            renderAILogs(data.recent_logs);

            // 4. Render Top Prospect
            renderTopProspect(data.top_prospect);

        } catch (e) {
            console.error("Error loading dashboard metrics", e);
        }
    }

    function renderChart(pipelineData) {
        const ctx = document.getElementById('pipelineChart').getContext('2d');
        
        // Map status to labels and colors
        const labelsMap = { 'lead': 'Leads', 'negotiation': 'Negociación', 'won': 'Ganadas', 'lost': 'Perdidas' };
        const colorsMap = { 'lead': '#94a3b8', 'negotiation': '#3b82f6', 'won': '#22c55e', 'lost': '#ef4444' };

        const labels = [];
        const data = [];
        const backgroundColors = [];

        // Ensure all statuses show up even if 0
        Object.keys(labelsMap).forEach(status => {
            labels.push(labelsMap[status]);
            backgroundColors.push(colorsMap[status]);
            const found = pipelineData.find(p => p.status === status);
            data.push(found ? found.count : 0);
        });

        if (pipelineChartInstance) {
            pipelineChartInstance.destroy();
        }

        Chart.defaults.color = '#94a3b8';
        Chart.defaults.font.family = "'Inter', sans-serif";

        pipelineChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Cantidad de Oportunidades',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: 'rgba(255, 255, 255, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    function renderAILogs(logs) {
        const container = document.getElementById('ai-logs-container');
        if (!logs || logs.length === 0) return;

        let html = '';
        logs.forEach(log => {
            let color = 'bg-slate-500';
            if (log.sentiment === 'positive') color = 'bg-green-500';
            if (log.sentiment === 'negative') color = 'bg-red-500';
            if (log.sentiment === 'neutral') color = 'bg-yellow-500';

            const timeAgo = new Date(log.created_at).toLocaleTimeString('es-ES', {hour: '2-digit', minute:'2-digit'});

            html += `
                <div class="flex items-start pb-4 border-b border-slate-800/50">
                    <div class="w-2 h-2 mt-1.5 rounded-full ${color} mr-3 flex-shrink-0 shadow-[0_0_8px_rgba(255,255,255,0.3)]"></div>
                    <div>
                        <p class="text-sm text-white font-medium">${log.source.toUpperCase()}: ${log.client_name}</p>
                        <p class="text-xs text-slate-400 mt-1 leading-relaxed">${log.summary}</p>
                        <span class="text-[10px] text-slate-500 mt-1.5 block font-mono">${timeAgo}</span>
                    </div>
                </div>
            `;
        });
        container.innerHTML = html;
    }

    function renderTopProspect(prospect) {
        const container = document.getElementById('ai-prospect-container');
        if (!prospect) {
            container.innerHTML = `
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-ox-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    <h3 class="text-ox-accent font-semibold">Agente IA: Prospección Diaria</h3>
                </div>
                <p class="text-slate-400 text-sm mt-2">No hay recomendaciones pendientes para hoy. El modelo está analizando nuevos datos.</p>
            `;
            return;
        }

        container.innerHTML = `
            <div class="flex items-center mb-2">
                <svg class="w-5 h-5 text-ox-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <h3 class="text-ox-accent font-semibold">Agente IA: Acción Sugerida (Match: ${prospect.probability_score}%)</h3>
            </div>
            <p class="text-white text-lg font-medium mt-2">Ofrecer "${prospect.product_name}" a ${prospect.client_name}</p>
            <p class="text-slate-400 text-sm mt-1 border-l-2 border-ox-accent/30 pl-3 italic">${prospect.strategy}</p>
        `;
    }

    // --- MOCKS para simular n8n ---

    async function simulateN8nLog() {
        // Obtenemos un cliente aleatorio primero
        const clientsRes = await OXCRM.api.get('/api/clients');
        if (!clientsRes.data || clientsRes.data.length === 0) {
            OXCRM.ui.showToast('Crea al menos un cliente primero', 'error');
            return;
        }
        
        const randomClient = clientsRes.data[Math.floor(Math.random() * clientsRes.data.length)];
        
        const payload = {
            client_id: randomClient.id,
            source: ['whatsapp', 'instagram', 'facebook'][Math.floor(Math.random() * 3)],
            summary: "El cliente mostró mucho interés en mejorar la velocidad de su sistema. Preguntó por precios.",
            sentiment: "positive",
            result: "Enviar propuesta comercial"
        };

        try {
            await OXCRM.api.post('/webhook/n8n/ai-log', payload);
            OXCRM.ui.showToast('Log simulado recibido desde n8n', 'success');
            loadDashboardData(); // Recargar
        } catch (e) {
            console.error(e);
        }
    }

    async function simulateN8nProspecting() {
        // En lugar de llamar a n8n, simulamos que n8n nos responde inyectando en la BD directamente (Mock)
        // Para esto necesitamos un endpoint de mock
        try {
            const res = await OXCRM.api.post('/api/mock/prospecting', {});
            OXCRM.ui.showToast('Análisis IA Completado', 'success');
            loadDashboardData();
        } catch(e) {
            OXCRM.ui.showToast('Error en simulación (Asegúrate de tener clientes y productos)', 'error');
        }
    }

</script>
