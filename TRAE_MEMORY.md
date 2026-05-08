# OXCRM - Project Memory & State
**Documento de transferencia para Agentes Trae IDE y Desarrolladores**

## 1. Resumen del Proyecto
OXCRM es una plataforma de gestión de ventas y automatización inteligente. Está diseñada bajo una arquitectura de altísimo rendimiento, sin frameworks pesados, orientada a la velocidad, seguridad (PDO, CSRF, Argon2id/Bcrypt) y escalabilidad.

## 2. Stack Tecnológico
- **Backend:** PHP 8.2+ "Pure" (Orientado a Objetos, Patrón Modular/Microservicios).
- **Frontend:** Vanilla HTML5, CSS3, JavaScript ES6+. (Cero frameworks reactivos como React/Vue).
- **Estilizado:** Tailwind CSS (Actualmente vía CDN, preparado para compilación CLI en producción). Diseño "Glassmorphism" y "Dark Mode" por defecto.
- **Base de Datos:** MySQL (Conexión mediante patrón Singleton con PDO).
- **IA y Automatización:** n8n + Ollama (Modelo `llama3.2`) alojados en VPS propio vía Dokploy.

## 3. Arquitectura y Estructura de Carpetas
El proyecto utiliza un **Front Controller** (`public/index.php`) y un **Router** propio (`app/Core/Router.php`) que soporta ejecución en subcarpetas mediante la constante `BASE_PATH` (ej: `/oxcrm`).

```text
oxcrm/
├── app/
│   ├── Core/           # Clases base: Database.php (Singleton), Router.php, View.php
│   └── Modules/        # Arquitectura modular (Microservicios internos)
│       ├── AI/         # Lógica de sugerencias de prospección
│       ├── Auth/       # Autenticación de usuarios
│       ├── Clients/    # Gestión de clientes
│       ├── Dashboard/  # Métricas del panel principal
│       ├── Products/   # Catálogo de productos
│       ├── Sales/      # Pipeline de ventas (Kanban)
│       └── Webhooks/   # Controladores para recibir peticiones de n8n
├── config/
│   └── config.php      # Variables globales (DB, APP_URL, BASE_PATH)
├── database/
│   └── schema.sql      # Estructura de la base de datos relacional
├── public/             # Document Root
│   ├── index.php       # Front Controller
│   ├── js/app.js       # Core JS (OXCRM.api Fetch Wrapper, OXCRM.ui.showToast)
│   └── .htaccess       # Redirección de URLs
└── views/              # Vistas renderizadas por App\Core\View
    ├── layouts/        # main.php (HTML base), sidebar.php
    ├── auth/           # login.php
    ├── dashboard/      # index.php (Chart.js y tarjetas de métricas)
    ├── clients/        # index.php (CRUD UI asíncrono)
    ├── products/       # index.php (CRUD UI asíncrono)
    ├── sales/          # index.php (Kanban Drag & Drop HTML5 nativo)
    └── ai/             # prospects.php (Lista de sugerencias de IA)
```

## 4. Estado Actual (Fase 1 Completada)
- [x] **Base de Datos:** Tablas creadas, relaciones configuradas, usuario admin generado (`admin@oxcrm.com` / `admin123`).
- [x] **Router y Autenticación:** Sistema de login seguro con sesiones nativas PHP y redirección automática. Soporte nativo para subcarpetas (ej. `localhost/oxcrm`).
- [x] **Motor JS Asíncrono:** Wrapper global `OXCRM.api.request` creado para manejar peticiones REST internamente sin recargar la página.
- [x] **Módulo de Clientes:** API y UI terminadas. Modal asíncrono de creación.
- [x] **Módulo de Productos:** API y UI terminadas. Validaciones de llave foránea al eliminar.
- [x] **Módulo de Ventas (Pipeline):** Tablero Kanban construido con HTML5 Drag and Drop API. Actualización "Optimista" en el frontend al arrastrar tarjetas de ventas.
- [x] **Dashboard:** Integración de Chart.js para el pipeline, contadores asíncronos y sistema de Mocks para simular la llegada de Webhooks de IA.
- [x] **Módulo de Prospección IA:** Interfaz para revisar qué clientes contactar. Permite "Ignorar" o "Aceptar y Crear Lead", lo cual inyecta automáticamente una nueva venta en el pipeline.
- [x] **Workflows n8n + Ollama:** Dos workflows creados en n8n remoto (`yocan8n.yocatech.com`) utilizando `llama3.2` local (`http://ollama:11434` en Dokploy) para analizar mensajes y generar prospecciones diarias.

## 5. Siguientes Pasos (Pendientes para el próximo Agente)
1. **Actualizar URLs de n8n:** Los nodos HTTP Request en n8n apuntan actualmente a `TU_NGROK_O_DOMINIO/oxcrm/...`. Cuando el CRM se despliegue a producción (Dokploy), se deben actualizar estas URLs en n8n para que los webhooks lleguen correctamente al CRM.
2. **Edición en Módulos CRUD:** Actualmente los módulos de Clientes y Productos tienen UI para Crear, Listar y Eliminar. Falta añadir la funcionalidad de Editar (PUT/PATCH) en la interfaz gráfica (la arquitectura ya lo soporta).
3. **Cronjob de Servidor:** Configurar en el servidor de producción la ejecución de `cron.php` para disparar la prospección diaria hacia n8n.
4. **Despliegue a Producción:** Desplegar OXCRM mediante Dokploy y compilar el archivo CSS de Tailwind para producción.

## 6. Notas de Entorno y Variables
- **Localhost:** Para probar en local (XAMPP/Laragon) usando subcarpeta, asegurarse de que `BASE_PATH = '/oxcrm'` en `config.php`.
- **Credenciales Dev:** `admin@oxcrm.com` / `admin123`.
- **Llamadas a API Backend:** Siempre usar la utilidad `OXCRM.api.post()`, `OXCRM.api.get()` etc., provista en `public/js/app.js`, ya que maneja automáticamente el prefijo `BASE_PATH` y las notificaciones de error.
