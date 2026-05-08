<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-ox-dark border-r border-slate-800 flex flex-col transition-all duration-300 relative z-20">
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
        <h2 class="text-xl font-bold text-white tracking-widest sidebar-logo">OX<span class="text-ox-primary">CRM</span></h2>
        <button onclick="toggleSidebar()" class="text-slate-400 hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>
    
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <?php 
        $currentUri = $_SERVER['REQUEST_URI'];
        $isActive = fn($path) => strpos($currentUri, $path) === 0 ? 'bg-ox-primary/10 text-ox-primary' : 'text-slate-400 hover:bg-slate-800/50 hover:text-slate-200';
        ?>

        <a href="<?= BASE_PATH ?>/dashboard" class="flex items-center px-3 py-2.5 rounded-lg group transition-colors <?= $isActive('/dashboard') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="sidebar-text font-medium">Dashboard</span>
        </a>
        
        <a href="<?= BASE_PATH ?>/clients" class="flex items-center px-3 py-2.5 rounded-lg group transition-colors <?= $isActive('/clients') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span class="sidebar-text font-medium">Clientes</span>
        </a>

        <a href="<?= BASE_PATH ?>/products" class="flex items-center px-3 py-2.5 rounded-lg group transition-colors <?= $isActive('/products') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            <span class="sidebar-text font-medium">Productos</span>
        </a>

        <a href="<?= BASE_PATH ?>/sales" class="flex items-center px-3 py-2.5 rounded-lg group transition-colors <?= $isActive('/sales') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            <span class="sidebar-text font-medium">Ventas</span>
        </a>

        <a href="<?= BASE_PATH ?>/ai/prospects" class="flex items-center px-3 py-2.5 rounded-lg group transition-colors <?= $isActive('/ai/prospects') ?>">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <span class="sidebar-text font-medium text-ox-accent">Prospección IA</span>
        </a>
    </nav>
    
    <div class="p-4 border-t border-slate-800">
        <a href="<?= BASE_PATH ?>/logout" class="flex items-center px-3 py-2.5 text-slate-400 hover:text-red-400 rounded-lg transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            <span class="sidebar-text font-medium">Salir</span>
        </a>
    </div>
</aside>

<script>
    let isSidebarOpen = true;
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const texts = document.querySelectorAll('.sidebar-text');
        const logo = document.querySelector('.sidebar-logo');
        
        isSidebarOpen = !isSidebarOpen;
        
        if (isSidebarOpen) {
            sidebar.classList.remove('w-20');
            sidebar.classList.add('w-64');
            texts.forEach(t => t.classList.remove('hidden'));
            logo.classList.remove('text-xs');
            logo.classList.add('text-xl');
        } else {
            sidebar.classList.remove('w-64');
            sidebar.classList.add('w-20');
            texts.forEach(t => t.classList.add('hidden'));
            logo.classList.remove('text-xl');
            logo.classList.add('text-xs');
        }
    }
</script>