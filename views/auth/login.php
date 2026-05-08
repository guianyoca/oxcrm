<div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-ox-dark via-ox-darker to-black relative overflow-hidden">
    
    <!-- Elementos decorativos de fondo para realzar el glassmorphism -->
    <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-ox-primary rounded-full mix-blend-multiply filter blur-[128px] opacity-50 animate-pulse"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-ox-accent rounded-full mix-blend-multiply filter blur-[128px] opacity-50 animate-pulse" style="animation-delay: 2s;"></div>

    <!-- Login Card -->
    <div class="glass w-full max-w-md p-8 rounded-2xl shadow-2xl relative z-10 fade-in m-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white tracking-wider">OX<span class="text-ox-primary">CRM</span></h1>
            <p class="text-slate-400 mt-2 text-sm">Bienvenido al futuro de la gestión</p>
        </div>

        <form id="loginForm" class="space-y-6" onsubmit="handleLogin(event)">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-1">Correo Electrónico</label>
                <input type="email" id="email" name="email" required 
                    class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-ox-primary focus:ring-1 focus:ring-ox-primary transition-colors"
                    placeholder="admin@oxcrm.com">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-1">Contraseña</label>
                <input type="password" id="password" name="password" required 
                    class="w-full px-4 py-3 bg-slate-900/50 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-ox-primary focus:ring-1 focus:ring-ox-primary transition-colors"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center text-slate-400 cursor-pointer hover:text-slate-300 transition-colors">
                    <input type="checkbox" class="rounded bg-slate-900 border-slate-700 text-ox-primary focus:ring-ox-primary focus:ring-offset-slate-900">
                    <span class="ml-2">Recordarme</span>
                </label>
                <a href="#" class="text-ox-primary hover:text-blue-400 transition-colors">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" 
                class="w-full py-3 px-4 bg-ox-primary hover:bg-blue-600 text-white font-medium rounded-lg shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5">
                Ingresar al Sistema
            </button>
        </form>
    </div>
</div>

<script>
    async function handleLogin(e) {
        e.preventDefault();
        
        const btn = e.target.querySelector('button');
        const originalText = btn.innerText;
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        btn.innerText = 'Autenticando...';
        btn.disabled = true;
        btn.classList.add('opacity-75', 'cursor-not-allowed');
        
        try {
            const response = await OXCRM.api.post('/api/login', { email, password });
            
            OXCRM.ui.showToast(response.message, 'success');
            
            // Pequeño delay para mostrar el mensaje de éxito antes de redirigir
            setTimeout(() => {
                window.location.href = typeof BASE_PATH !== 'undefined' ? BASE_PATH + response.redirect : response.redirect;
            }, 800);
            
        } catch (error) {
            // El error ya es manejado y mostrado por el Wrapper (showToast)
            btn.innerText = originalText;
            btn.disabled = false;
            btn.classList.remove('opacity-75', 'cursor-not-allowed');
        }
    }
</script>
