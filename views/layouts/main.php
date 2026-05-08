<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?? 'OXCRM' ?></title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js para el Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const APP_URL = '<?= APP_URL ?>';
        const BASE_PATH = '<?= BASE_PATH ?>';
        
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        ox: {
                            dark: '#0f172a',
                            darker: '#020617',
                            primary: '#3b82f6',
                            accent: '#8b5cf6'
                        }
                    }
                }
            }
        }
    </script>
    <!-- Custom CSS para utilidades adicionales (Glassmorphism, animaciones) -->
    <style>
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .dark .glass {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        /* Animaciones sutiles */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-ox-darker text-slate-800 dark:text-slate-200 antialiased min-h-screen flex flex-col">

    <!-- Content -->
    <main class="flex-grow flex flex-col">
        <?php if (isset($content)) echo $content; ?>
    </main>

    <script src="<?= BASE_PATH ?>/public/js/app.js"></script>
</body>
</html>
