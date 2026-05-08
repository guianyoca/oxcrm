/**
 * OXCRM - Core JavaScript Utility
 * Proporciona métodos asíncronos y utilidades globales.
 */

const OXCRM = {
    
    /**
     * Wrapper para Fetch API
     * Simplifica las peticiones JSON y maneja errores globales
     */
    api: {
        async request(endpoint, method = 'GET', data = null) {
            let url = endpoint;
            if (url.startsWith('/') && typeof BASE_PATH !== 'undefined') {
                url = BASE_PATH + url;
            }

            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            };

            if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
                options.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, options);
                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.error || 'Error en la petición');
                }

                return result;
            } catch (error) {
                console.error(`[API Error] ${endpoint}:`, error);
                OXCRM.ui.showToast(error.message, 'error');
                throw error;
            }
        },

        get(endpoint) {
            return this.request(endpoint, 'GET');
        },

        post(endpoint, data) {
            return this.request(endpoint, 'POST', data);
        },

        put(endpoint, data) {
            return this.request(endpoint, 'PUT', data);
        },

        delete(endpoint) {
            return this.request(endpoint, 'DELETE');
        }
    },

    /**
     * Manejo de UI (Notificaciones, Modales)
     */
    ui: {
        showToast(message, type = 'success') {
            // Crear el contenedor si no existe
            let container = document.getElementById('toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'toast-container';
                container.className = 'fixed top-4 right-4 z-50 flex flex-col gap-2';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            const bgClass = type === 'success' ? 'bg-green-500/90 border-green-500' : 'bg-red-500/90 border-red-500';
            
            toast.className = `px-4 py-3 rounded-lg shadow-lg text-white border backdrop-blur-md fade-in flex items-center min-w-[250px] ${bgClass}`;
            toast.innerHTML = `
                <span class="flex-grow">${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-4 text-white/80 hover:text-white">✕</button>
            `;

            container.appendChild(toast);

            // Auto remover después de 3.5 segundos
            setTimeout(() => {
                if (document.body.contains(toast)) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-10px)';
                    toast.style.transition = 'all 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 3500);
        }
    }
};
