<!DOCTYPE html>
<html class="dark" lang="es">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= $data['title'] ?></title>
    <!-- Tailwind CDN (Como se suministró en los diseños originales del alumno) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&amp;family=JetBrains+Mono:wght@400;500&amp;family=Hanken+Grotesk:wght@400;500&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-tint": "#ffb4ab",
                        "secondary-fixed-dim": "#ffb4ab",
                        "on-tertiary-fixed-variant": "#004b72",
                        "surface-bright": "#39393e",
                        "error-container": "#93000a",
                        "secondary-container": "#a5010e",
                        "on-primary-container": "#fffbff",
                        "on-error": "#690005",
                        "on-surface-variant": "#e7bdb8",
                        "on-secondary-fixed": "#410002",
                        "surface-dim": "#131318",
                        "primary": "#ffb4ab",
                        "tertiary-fixed": "#cce5ff",
                        "on-secondary-container": "#ffaea5",
                        "surface-container-low": "#1b1b20",
                        "surface-container": "#1f1f24",
                        "outline-variant": "#5d3f3c",
                        "secondary-fixed": "#ffdad6",
                        "outline": "#ae8883",
                        "on-error-container": "#ffdad6",
                        "on-background": "#e4e1e8",
                        "surface-container-highest": "#35343a",
                        "on-primary-fixed-variant": "#93000d",
                        "surface": "#131318",
                        "on-tertiary-fixed": "#001e31",
                        "primary-fixed-dim": "#ffb4ab",
                        "on-tertiary": "#003350",
                        "secondary": "#ffb4ab",
                        "tertiary-container": "#007bb8",
                        "on-primary": "#690006",
                        "on-secondary": "#690005",
                        "on-surface": "#e4e1e8",
                        "primary-container": "#e51c23",
                        "surface-container-lowest": "#0e0e13",
                        "primary-fixed": "#ffdad6",
                        "surface-variant": "#35343a",
                        "on-tertiary-container": "#fdfcff",
                        "on-secondary-fixed-variant": "#93000b",
                        "inverse-surface": "#e4e1e8",
                        "silver-accent": "#D9D9D9",
                        "inverse-primary": "#c00014",
                        "technical-white": "#F5F5F5",
                        "titanium-surface": "#1A1A1F",
                        "tertiary": "#91cdff",
                        "surface-container-high": "#2a292f",
                        "inverse-on-surface": "#303035",
                        "caution-yellow": "#FFD700",
                        "tertiary-fixed-dim": "#91cdff",
                        "background": "#131318",
                        "on-primary-fixed": "#410002",
                        "error": "#ffb4ab",
                        "carbon-background": "#0B0B0D"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "base": "8px",
                        "margin-desktop": "64px",
                        "gutter": "24px",
                        "max-width": "1280px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "display-lg": ["Montserrat"],
                        "label-sm": ["JetBrains Mono"],
                        "label-md": ["JetBrains Mono"],
                        "body-md": ["Hanken Grotesk"],
                        "body-lg": ["Hanken Grotesk"],
                        "headline-xl": ["Montserrat"],
                        "headline-lg-mobile": ["Montserrat"],
                        "headline-lg": ["Montserrat"]
                    },
                    "fontSize": {
                        "display-lg": ["56px", {"lineHeight": "1.1", "letterSpacing": "-0.02em", "fontWeight": "800"}],
                        "label-sm": ["12px", {"lineHeight": "1.4", "fontWeight": "500"}],
                        "label-md": ["14px", {"lineHeight": "1.4", "letterSpacing": "0.05em", "fontWeight": "500"}],
                        "body-md": ["16px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "1.6", "fontWeight": "400"}],
                        "headline-xl": ["40px", {"lineHeight": "1.2", "fontWeight": "700"}],
                        "headline-lg-mobile": ["24px", {"lineHeight": "1.3", "fontWeight": "700"}],
                        "headline-lg": ["32px", {"lineHeight": "1.2", "fontWeight": "700"}]
                    }
                },
            },
        }
    </script>
    <style>
        .tactical-glow { box-shadow: 0 0 15px rgba(229, 28, 35, 0.2); }
        .technical-grid { background-image: radial-gradient(circle, #2a2a2f 1px, transparent 1px); background-size: 24px 24px; }
        .glass-panel { backdrop-filter: blur(8px); background-color: rgba(26, 26, 31, 0.85); }
    </style>
</head>
<body class="bg-carbon-background text-on-surface font-body-md overflow-x-hidden technical-grid">

<!-- TopNavBar -->
<header class="bg-titanium-surface dark:bg-carbon-background border-b border-surface-container-highest top-0 sticky z-50">
    <div class="flex justify-between items-center w-full px-margin-mobile md:px-margin-desktop h-16">
        <div class="flex items-center gap-4">
            <span class="font-display-lg text-headline-lg-mobile md:text-headline-lg font-extrabold text-primary-container tracking-tighter uppercase">
                NAV-FIRE COMMAND
            </span>
        </div>
        <div class="flex items-center gap-6">
            <a href="<?= URLROOT ?>" class="text-xs text-silver-accent hover:text-white uppercase font-label-sm">Sitio Web</a>
            <div class="flex items-center gap-4">
                <button class="relative hover:text-primary-container transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute -top-1 -right-1 w-2 h-2 bg-primary-container rounded-full"></span>
                </button>
                <div class="h-8 w-8 rounded bg-surface-container-highest border border-outline-variant overflow-hidden">
                    <img alt="Student Profile Avatar" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBl5PACfgfL8KipxLU19n1QJwfkJtjfzEZzJvKRPVd0R-s6CY-vvD260b6aYxiXVWndnjX-P2FUw85x-yA1eAp9_iWNk82tpAV5-MSKU_6b16Ob1Fam1zN6ZgaptGMa7YKWX5DhnPdpc17ocOatM1Sm28GD-fX0lY6zu_77wuI6pc7pYKOZAueVF4xUNwU92cgvXeUTi2JqP4vYUrsCCdoTGF1nPgOO1u64MrJ5aH9qm-LJJtN1ccHLTNSpx_G7ohYFhZ3hSDdRzup5"/>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="flex min-h-screen">
    <!-- SideNavBar -->
    <aside class="hidden md:flex flex-col h-screen sticky top-0 bg-titanium-surface border-r border-surface-container-highest w-64">
        <div class="p-6 flex items-center gap-4 border-b border-surface-container-highest">
            <div class="w-12 h-12 bg-primary-container flex items-center justify-center rounded">
                <span class="material-symbols-outlined text-white" style="font-variation-settings: 'FILL' 1;">shield</span>
            </div>
            <div>
                <h2 class="font-headline-lg-mobile text-sm font-bold uppercase tracking-tight text-on-surface">Cadete Naval</h2>
                <p class="font-label-sm text-xs text-silver-accent uppercase">División Incendios</p>
            </div>
        </div>
        <nav class="flex-grow py-6">
            <ul class="space-y-1">
                <li>
                    <a class="flex items-center gap-4 px-6 py-3 text-primary border-r-4 border-primary bg-surface-container-low font-label-md text-label-md uppercase" href="#">
                        <span class="material-symbols-outlined">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a class="flex items-center gap-4 px-6 py-3 text-silver-accent hover:bg-surface-container-high hover:text-white transition-all font-label-md text-label-md uppercase" href="<?= URLROOT ?>/cursos">
                        <span class="material-symbols-outlined">school</span>
                        <span>Cursos</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="p-6">
            <a href="<?= URLROOT ?>/campus/logout" class="w-full py-3 border border-outline-variant hover:border-primary-container hover:text-primary-container transition-all font-label-md text-label-md tracking-widest flex items-center justify-center gap-2 uppercase">
                <span class="material-symbols-outlined text-sm">logout</span> LOGOUT
            </a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-grow p-margin-mobile md:p-12 max-w-max-width mx-auto">
        <!-- Hero Stats Bento -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-12">
            <div class="md:col-span-2 relative overflow-hidden rounded bg-titanium-surface border border-surface-container-highest p-8 flex items-center">
                <div class="relative z-10">
                    <span class="font-label-sm text-primary-container uppercase tracking-widest block mb-2">ESTADO DE COMANDO</span>
                    <h1 class="font-headline-xl text-headline-xl mb-4 uppercase">BIENVENIDO, <?= htmlspecialchars($data['user_nombre']) ?></h1>
                    <p class="font-body-lg text-silver-accent max-w-md">Tu rendimiento táctico actual se encuentra un 12% por encima del promedio del escuadrón. Continúa con los módulos de rescate avanzado.</p>
                </div>
                <div class="ml-auto relative z-10 hidden lg:block">
                    <div class="w-32 h-32 rounded-full border-4 border-primary-container border-t-transparent flex items-center justify-center">
                        <div class="text-center">
                            <span class="font-label-md text-headline-lg block">88%</span>
                            <span class="font-label-sm text-[10px] text-silver-accent uppercase">Global</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-titanium-surface border border-surface-container-highest p-6 flex flex-col justify-between rounded">
                <div class="flex justify-between items-start">
                    <span class="material-symbols-outlined text-primary-container">timer</span>
                    <span class="font-label-sm text-silver-accent uppercase">Horas acumuladas</span>
                </div>
                <div class="mt-4">
                    <span class="font-label-md text-5xl font-bold">142</span>
                    <span class="font-label-sm text-silver-accent ml-2 uppercase">HRS</span>
                </div>
                <div class="mt-4 h-1 bg-surface-container-highest w-full rounded-full overflow-hidden">
                    <div class="h-full bg-primary-container w-3/4"></div>
                </div>
                <p class="font-label-sm text-[10px] text-silver-accent mt-2 uppercase">Próximo rango: 200 HRS</p>
            </div>
        </section>

        <!-- Active Courses & Alerts -->
        <div class="grid grid-cols-1 xl:grid-cols-4 gap-gutter items-start">
            <!-- Courses Grid -->
            <div class="xl:col-span-3 space-y-gutter">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline-lg text-headline-lg uppercase border-l-4 border-primary-container pl-4">CURSOS ACTIVOS</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <!-- Course 1 -->
                    <div class="bg-titanium-surface border border-surface-container-highest hover:border-primary-container transition-all group overflow-hidden rounded">
                        <div class="h-48 relative overflow-hidden">
                            <img class="w-full h-full object-cover" src="<?= URLROOT ?>/images/RESCATE-EN-ALTURA_Mesa-de-trabajo-1-copia-2.png"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-titanium-surface via-transparent"></div>
                            <div class="absolute top-4 right-4 bg-primary-container px-2 py-1 text-[10px] font-label-md uppercase">NIVEL 4</div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-headline-lg-mobile text-lg mb-2 uppercase">Rescate en Espacios Confinados</h3>
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-label-sm text-silver-accent uppercase">PROGRESO</span>
                                <span class="font-label-sm text-primary-container">65%</span>
                            </div>
                            <div class="h-1 bg-surface-container-highest w-full mb-6">
                                <div class="h-full bg-primary-container" style="width: 65%"></div>
                            </div>
                            <a href="<?= URLROOT ?>/cursos/detalle/rescate-en-espacios-confinados-nfpa-1006" class="w-100 block text-center py-3 bg-primary-container hover:brightness-110 transition-all font-label-md text-label-md uppercase tactical-glow text-white">Continuar Módulo</a>
                        </div>
                    </div>
                    <!-- Course 2 -->
                    <div class="bg-titanium-surface border border-surface-container-highest hover:border-primary-container transition-all group overflow-hidden rounded">
                        <div class="h-48 relative overflow-hidden">
                            <img class="w-full h-full object-cover" src="<?= URLROOT ?>/images/HOMBRE-AL-AGUA_Mesa-de-trabajo-1-copia-5.png"/>
                            <div class="absolute inset-0 bg-gradient-to-t from-titanium-surface via-transparent"></div>
                            <div class="absolute top-4 right-4 bg-primary-container px-2 py-1 text-[10px] font-label-md uppercase">NIVEL 2</div>
                        </div>
                        <div class="p-6">
                            <h3 class="font-headline-lg-mobile text-lg mb-2 uppercase">Hombre al Agua y SVB</h3>
                            <div class="flex justify-between items-center mb-4">
                                <span class="font-label-sm text-silver-accent uppercase">PROGRESO</span>
                                <span class="font-label-sm text-primary-container">32%</span>
                            </div>
                            <div class="h-1 bg-surface-container-highest w-full mb-6">
                                <div class="h-full bg-primary-container" style="width: 32%"></div>
                            </div>
                            <a href="<?= URLROOT ?>/cursos/detalle/hombre-al-agua-y-soporte-vital-basico" class="w-100 block text-center py-3 border border-outline-variant hover:border-primary-container hover:text-primary-container transition-all font-label-md text-label-md uppercase">Continuar Curso</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar / Alerts -->
            <div class="space-y-gutter">
                <!-- Alerts Section -->
                <div class="bg-surface-container border border-surface-container-highest p-6 rounded">
                    <h3 class="font-headline-lg-mobile text-sm font-bold uppercase mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-caution-yellow">warning</span> ALERTAS COMANDO
                    </h3>
                    <div class="space-y-4">
                        <div class="p-4 border-l-2 border-caution-yellow bg-surface-container-high">
                            <p class="font-label-sm text-xs text-caution-yellow mb-1 uppercase">EXAMEN PENDIENTE</p>
                            <h4 class="font-body-md font-bold text-sm uppercase">Teoría de Altura II</h4>
                            <p class="font-label-sm text-[10px] text-silver-accent mt-2">CIERRE: 24h 12m</p>
                        </div>
                        <div class="p-4 border-l-2 border-primary-container bg-surface-container-high">
                            <p class="font-label-sm text-xs text-primary-container mb-1 uppercase">SISTEMA</p>
                            <h4 class="font-body-md font-bold text-sm uppercase">Nuevo material técnico</h4>
                            <p class="font-label-sm text-[10px] text-silver-accent mt-2">Protocolos de Evacuación</p>
                        </div>
                    </div>
                </div>

                <!-- Certifications list -->
                <div class="bg-titanium-surface border border-surface-container-highest p-6 rounded">
                    <h3 class="font-headline-lg-mobile text-sm font-bold uppercase mb-4">MIS CERTIFICADOS</h3>
                    <div class="space-y-3">
                        <?php if(!empty($data['certificados'])): ?>
                            <?php foreach ($data['certificados'] as $c): ?>
                                <a class="flex items-center justify-between p-3 bg-surface-container-low border border-outline-variant hover:border-primary-container transition-colors group rounded" href="<?= URLROOT ?>/public/<?= $c->pdf ?>" target="_blank">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-silver-accent group-hover:text-primary-container">verified</span>
                                        <span class="font-label-sm text-xs uppercase"><?= $c->curso ?></span>
                                    </div>
                                    <span class="material-symbols-outlined text-sm">download</span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-xs text-silver-accent opacity-50 uppercase">No hay certificados registrados.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Mobile navigation -->
<nav class="md:hidden flex justify-around items-center h-16 pb-safe bg-titanium-surface fixed bottom-0 w-full z-50 border-t border-surface-container-highest shadow-[0_-4px_12px_rgba(229,28,35,0.15)]">
    <a class="flex flex-col items-center justify-center text-primary font-bold" href="#">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">home</span>
        <span class="font-label-sm text-label-sm">Home</span>
    </a>
    <a class="flex flex-col items-center justify-center text-silver-accent" href="<?= URLROOT ?>/cursos">
        <span class="material-symbols-outlined">school</span>
        <span class="font-label-sm text-label-sm">Cursos</span>
    </a>
    <a class="flex flex-col items-center justify-center text-silver-accent" href="<?= URLROOT ?>/campus/logout">
        <span class="material-symbols-outlined">logout</span>
        <span class="font-label-sm text-label-sm">Logout</span>
    </a>
</nav>

</body>
</html>
