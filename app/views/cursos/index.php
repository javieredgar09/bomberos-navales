<?php require APPROOT . '/views/layouts/header.php'; ?>

<!-- Page Header with Video -->
<section class="page-header" style="padding-top: 80px;">
    <video autoplay loop muted playsinline class="page-header-video">
        <source src="<?= URLROOT ?>/media_videos/Bombero_táctico_profesional_ca.mp4" type="video/mp4">
    </video>
    <div class="page-header-overlay"></div>
    <div class="container px-3 px-md-5 py-4 text-center">
        <span class="section-label">— Catálogo de Acreditaciones</span>
        <h1 class="text-white font-display fw-bold uppercase mt-2 mb-2" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">Cursos y Especialidades</h1>
        <p class="text-silver mx-auto mb-0" style="max-width: 580px; font-size: 0.95rem; opacity: 0.75;">
            Capacitaciones técnicas de alto impacto y certificaciones homologadas bajo normativas internacionales.
        </p>
    </div>
</section>

<!-- Filter & Search Section -->
<section class="py-5 bg-carbon-black border-bottom border-secondary border-opacity-10">
    <div class="container px-3 px-md-5">
        <div class="row g-3 justify-content-between align-items-center">
            <!-- Search bar -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 p-2 bg-titanium-grey border border-secondary border-opacity-20 rounded" style="border-radius: 4px;">
                    <span class="material-symbols-outlined text-silver opacity-50 px-2" style="font-size: 1.25rem;">search</span>
                    <input type="text" id="courseSearch" placeholder="BUSCAR CURSO..." class="form-control bg-transparent border-0 text-white font-mono p-1" style="font-size: 0.85rem; outline: none; box-shadow: none;">
                </div>
            </div>

            <!-- Categories Tabs -->
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-1 justify-content-lg-end" id="categoryFilterContainer">
                    <button data-cat-id="all" class="btn btn-tactical-outline active-tactical px-3 py-2 text-xs">TODOS</button>
                    <?php foreach ($data['categorias'] as $cat): ?>
                        <button data-cat-id="<?= $cat->id ?>" class="btn btn-tactical-secondary px-3 py-2 text-xs"><?= $cat->nombre ?></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Grid -->
<section class="py-5 my-5">
    <div class="container px-3 px-md-5">
        <!-- Loader -->
        <div id="coursesLoader" class="d-none text-center py-5">
            <span class="material-symbols-outlined text-primary-red animate-spin" style="font-size: 3.5rem;">sync</span>
            <p class="mono-font text-silver opacity-50 mt-3" style="font-size: 0.8rem;">Consultando especialidades...</p>
        </div>

        <!-- No Results -->
        <div id="noCoursesFound" class="d-none text-center py-5 border border-secondary border-opacity-10 bg-titanium-grey">
            <span class="material-symbols-outlined text-primary-red mb-3" style="font-size: 3rem;">search_off</span>
            <h4 class="text-white font-display fw-bold mb-2">No se encontraron cursos</h4>
            <p class="text-silver opacity-75 m-0" style="font-size: 0.9rem;">Pruebe con otros términos de búsqueda o filtre por otra categoría.</p>
        </div>

        <!-- Grid -->
        <div class="row g-4" id="coursesGrid">
            <?php foreach ($data['cursos'] as $curso): ?>
                <div class="col-lg-4 col-md-6 course-item-col" data-cat-id="<?= $curso->categoria_id ?>">
                    <div class="titanium-card h-100 p-0 overflow-hidden d-flex flex-column justify-content-between">
                        <div>
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <img src="<?= URLROOT ?>/images/<?= $curso->imagen ?>" alt="<?= $curso->titulo ?>" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute w-100 h-100" style="background: linear-gradient(to top, var(--titanium-grey) 5%, transparent 95%); top:0; left:0;"></div>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 text-silver opacity-50" style="font-size: 0.75rem;">
                                    <span class="mono-font"><?= $curso->code ?></span>
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">schedule</span>
                                        <span><?= $curso->duracion ?> horas</span>
                                    </span>
                                </div>
                                <h3 class="text-white font-display fw-bold mb-3" style="font-size: 1.15rem; line-height: 1.2; height: 2.7rem; overflow: hidden;"><?= $curso->titulo ?></h3>
                                <p class="text-silver opacity-75 mb-0 text-truncate-3" style="font-size: 0.9rem; height: 4.2rem; overflow: hidden;"><?= $curso->descripcion ?></p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="<?= URLROOT ?>/cursos/detalle/<?= $curso->slug ?>" class="btn-tactical-primary w-100 text-center d-block text-decoration-none">Ver Detalles</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    // Animación de entrada inicial de los cursos (evita conflictos de scrollTrigger)
    gsap.from(".course-item-col", {
        y: 30,
        opacity: 0,
        duration: 0.6,
        stagger: 0.1,
        ease: "power2.out"
    });

    const searchInput = document.getElementById("courseSearch");
    const categoryButtons = document.querySelectorAll("#categoryFilterContainer button");
    const coursesGrid = document.getElementById("coursesGrid");
    const loader = document.getElementById("coursesLoader");
    const noResults = document.getElementById("noCoursesFound");

    let currentCategory = "all";
    let currentSearch = "";

    // Evento para botones de categoría
    categoryButtons.forEach(btn => {
        btn.addEventListener("click", () => {
            categoryButtons.forEach(b => {
                b.classList.remove("active-tactical");
                b.classList.replace("btn-tactical-outline", "btn-tactical-secondary");
            });
            
            btn.classList.add("active-tactical");
            btn.classList.replace("btn-tactical-secondary", "btn-tactical-outline");

            currentCategory = btn.getAttribute("data-cat-id");
            filterCourses();
        });
    });

    // Evento para buscador (con delay para evitar excesivas consultas)
    let searchTimeout;
    searchInput.addEventListener("input", (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentSearch = e.target.value;
            filterCourses();
        }, 300);
    });

    // Función principal para filtrar vía AJAX
    function filterCourses() {
        // Mostrar Loader
        coursesGrid.classList.add("d-none");
        noResults.classList.add("d-none");
        loader.classList.remove("d-none");

        const data = new URLSearchParams();
        if (currentCategory !== "all") {
            data.append("categoria_id", currentCategory);
        }
        if (currentSearch.trim() !== "") {
            data.append("search", currentSearch);
        }

        fetch("<?= URLROOT ?>/cursos/filtrar", {
            method: "POST",
            body: data,
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            }
        })
        .then(response => response.json())
        .then(courses => {
            loader.classList.add("d-none");
            
            if (courses.length === 0) {
                noResults.classList.remove("d-none");
                return;
            }

            // Renderizar nuevos resultados
            coursesGrid.innerHTML = "";
            coursesGrid.classList.remove("d-none");

            courses.forEach(c => {
                const col = document.createElement("div");
                col.className = "col-lg-4 col-md-6 course-item-col";
                col.setAttribute("data-cat-id", c.categoria_id);
                
                col.innerHTML = `
                    <div class="titanium-card h-100 p-0 overflow-hidden d-flex flex-column justify-content-between">
                        <div>
                            <div class="position-relative overflow-hidden" style="height: 220px;">
                                <img src="<?= URLROOT ?>/images/${c.imagen}" alt="${c.titulo}" class="w-100 h-100 object-fit-cover">
                                <div class="position-absolute w-100 h-100" style="background: linear-gradient(to top, var(--titanium-grey) 5%, transparent 95%); top:0; left:0;"></div>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3 text-silver opacity-50" style="font-size: 0.75rem;">
                                    <span class="mono-font">${c.code}</span>
                                    <span class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 0.95rem;">schedule</span>
                                        <span>${c.duracion} horas</span>
                                    </span>
                                </div>
                                <h3 class="text-white font-display fw-bold mb-3" style="font-size: 1.15rem; line-height: 1.2; height: 2.7rem; overflow: hidden;">${c.titulo}</h3>
                                <p class="text-silver opacity-75 mb-0 text-truncate-3" style="font-size: 0.9rem; height: 4.2rem; overflow: hidden;">${c.descripcion}</p>
                            </div>
                        </div>
                        <div class="p-4 pt-0">
                            <a href="<?= URLROOT ?>/cursos/detalle/${c.slug}" class="btn-tactical-primary w-100 text-center d-block text-decoration-none">Ver Detalles</a>
                        </div>
                    </div>
                `;
                coursesGrid.appendChild(col);
            });

            // Re-aplicar animación de entrada con GSAP
            gsap.from(".course-item-col", {
                y: 30,
                opacity: 0,
                duration: 0.6,
                stagger: 0.1,
                ease: "power2.out"
            });
        })
        .catch(err => {
            loader.classList.add("d-none");
            coursesGrid.classList.remove("d-none");
            console.error("Error al filtrar cursos:", err);
        });
    }
});
</script>

<?php require APPROOT . '/views/layouts/footer.php'; ?>
