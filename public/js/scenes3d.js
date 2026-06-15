/* ==========================================
   TITAN 3D WEBGL ENGINE - SCENES3D JS
   BOMBEROS NAVALES DEL PERÚ V2026
   ========================================== */

document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById("three-canvas");
    if (!canvas) return;

    let activeSceneKey = "firefighter";
    let transitioning = false;
    let animFrameId = null;
    let isCanvasVisible = true;

    // Materiales del Sistema
    const redMat = new THREE.MeshStandardMaterial({ color: 0xe51c23, metalness: 0.6, roughness: 0.3 });
    const darkMat = new THREE.MeshStandardMaterial({ color: 0x1a1a1f, metalness: 0.8, roughness: 0.2 });
    const silverMat = new THREE.MeshStandardMaterial({ color: 0xd9d9d9, metalness: 0.9, roughness: 0.1 });
    const whiteMat = new THREE.MeshStandardMaterial({ color: 0xf5f5f5, metalness: 0.2, roughness: 0.6 });
    const yellowMat = new THREE.MeshStandardMaterial({ color: 0xffd700, roughness: 0.8 });

    // ── CONFIGURACIÓN BÁSICA DE THREE.JS ──
    const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
    renderer.setSize(canvas.clientWidth, canvas.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(50, canvas.clientWidth / canvas.clientHeight, 0.1, 100);
    camera.position.set(0, 0, 5);

    // Luces
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.5);
    scene.add(ambientLight);

    const redPointLight = new THREE.PointLight(0xe51c23, 2.5, 10);
    redPointLight.position.set(2, 2, 3);
    scene.add(redPointLight);

    const whitePointLight = new THREE.PointLight(0xffffff, 1.2, 10);
    whitePointLight.position.set(-2, -1, 2);
    scene.add(whitePointLight);

    // Contenedor principal para los modelos
    let currentModelGroup = new THREE.Group();
    scene.add(currentModelGroup);

    // ── GENERADOR DE ESCENAS ──
    function buildModel(key) {
        const group = new THREE.Group();

        if (key === "firefighter") {
            // Casco
            const helmetGeo = new THREE.SphereGeometry(0.7, 32, 16, 0, Math.PI * 2, 0, Math.PI * 0.6);
            const helmet = new THREE.Mesh(helmetGeo, redMat);
            group.add(helmet);

            // Visor
            const visorGeo = new THREE.TorusGeometry(0.55, 0.06, 8, 24, Math.PI);
            const visor = new THREE.Mesh(visorGeo, silverMat);
            visor.position.set(0, -0.1, 0.4);
            visor.rotation.x = Math.PI / 2;
            group.add(visor);

            // Cuerpo/Traje
            const bodyGeo = new THREE.CylinderGeometry(0.45, 0.5, 1.4, 16);
            const body = new THREE.Mesh(bodyGeo, darkMat);
            body.position.y = -1.3;
            group.add(body);

            // Tanque de Oxígeno
            const tankGeo = new THREE.CylinderGeometry(0.18, 0.18, 0.8, 16);
            const tank = new THREE.Mesh(tankGeo, silverMat);
            tank.position.set(-0.5, -1.3, -0.3);
            tank.rotation.z = 0.15;
            group.add(tank);

        } else if (key === "extinguisher") {
            // Cilindro Principal
            const bodyGeo = new THREE.CylinderGeometry(0.35, 0.38, 2, 24);
            const body = new THREE.Mesh(bodyGeo, redMat);
            group.add(body);

            // Cúpula superior
            const domeGeo = new THREE.SphereGeometry(0.35, 24, 12, 0, Math.PI * 2, 0, Math.PI * 0.5);
            const dome = new THREE.Mesh(domeGeo, redMat);
            dome.position.y = 1;
            group.add(dome);

            // Manguera / Boquilla
            const nozzleGeo = new THREE.CylinderGeometry(0.05, 0.08, 0.6, 12);
            const nozzle = new THREE.Mesh(nozzleGeo, silverMat);
            nozzle.position.set(0.3, 1.3, 0);
            nozzle.rotation.z = -Math.PI / 3;
            group.add(nozzle);

            // Banda metálica intermedia
            const bandGeo = new THREE.TorusGeometry(0.37, 0.04, 8, 24);
            const band = new THREE.Mesh(bandGeo, silverMat);
            band.rotation.x = Math.PI / 2;
            band.position.y = 0.4;
            group.add(band);

            // Manija superior
            const handleGeo = new THREE.TorusGeometry(0.2, 0.04, 8, 16, Math.PI);
            const handle = new THREE.Mesh(handleGeo, silverMat);
            handle.position.set(0, 1.4, 0);
            handle.rotation.x = Math.PI / 2;
            group.add(handle);

        } else if (key === "rescue") {
            // Cuerda en espiral (Torus grande)
            const ropeGeo = new THREE.TorusGeometry(0.8, 0.12, 16, 48);
            const rope = new THREE.Mesh(ropeGeo, redMat);
            group.add(rope);

            // Mosquetón táctico (Torus pequeño al borde)
            const carabGeo = new THREE.TorusGeometry(0.25, 0.06, 8, 20);
            const carab = new THREE.Mesh(carabGeo, silverMat);
            carab.position.set(0.85, 0.1, 0);
            carab.rotation.y = Math.PI / 2;
            group.add(carab);

            // Barra de arnés
            const barGeo = new THREE.CylinderGeometry(0.04, 0.04, 1.6, 12);
            const bar = new THREE.Mesh(barGeo, darkMat);
            bar.position.y = -1.4;
            group.add(bar);

            const crossGeo = new THREE.CylinderGeometry(0.04, 0.04, 0.9, 12);
            const cross = new THREE.Mesh(crossGeo, darkMat);
            cross.rotation.z = Math.PI / 2;
            cross.position.y = -1.2;
            group.add(cross);

        } else if (key === "maritime") {
            // Salvavidas (Torus rojo base)
            const ringGeo = new THREE.TorusGeometry(0.85, 0.22, 16, 48);
            const ring = new THREE.Mesh(ringGeo, redMat);
            group.add(ring);

            // Segmentos blancos reflectantes
            for (let i = 0; i < 4; i++) {
                const seg = new THREE.TorusGeometry(0.85, 0.23, 8, 12, Math.PI / 2);
                const segMesh = new THREE.Mesh(seg, whiteMat);
                segMesh.rotation.z = (i * Math.PI) / 2 + Math.PI / 4;
                group.add(segMesh);
            }

            // Cuerdas de amarre laterales
            for (let i = 0; i < 4; i++) {
                const lineGeo = new THREE.CylinderGeometry(0.015, 0.015, 0.6, 6);
                const line = new THREE.Mesh(lineGeo, yellowMat);
                const angle = (i * Math.PI) / 2;
                line.position.set(Math.cos(angle) * 0.85, Math.sin(angle) * 0.85, 0);
                line.rotation.z = angle + Math.PI / 2;
                group.add(line);
            }

        } else if (key === "certificate") {
            // Panel de Certificación
            const panelGeo = new THREE.BoxGeometry(2.2, 1.6, 0.06);
            const panel = new THREE.Mesh(panelGeo, darkMat);
            group.add(panel);

            // Franja institucional roja
            const stripeGeo = new THREE.BoxGeometry(2.2, 0.18, 0.08);
            const stripe = new THREE.Mesh(stripeGeo, redMat);
            stripe.position.y = 0.71;
            group.add(stripe);

            // Bloques de simulación QR
            for (let r = 0; r < 4; r++) {
                for (let c = 0; c < 4; c++) {
                    if (Math.random() > 0.4) {
                        const pixGeo = new THREE.BoxGeometry(0.12, 0.12, 0.1);
                        const pix = new THREE.Mesh(pixGeo, redMat);
                        pix.position.set(-0.75 + c * 0.18, 0.1 - r * 0.18, 0.08);
                        group.add(pix);
                    }
                }
            }

            // Sello metálico dorado/plateado
            const sealGeo = new THREE.CircleGeometry(0.25, 32);
            const seal = new THREE.Mesh(sealGeo, redMat);
            seal.position.set(0.75, -0.25, 0.08);
            group.add(seal);

            // Bordes estructurales
            const borderGeo = new THREE.EdgesGeometry(new THREE.BoxGeometry(2.3, 1.7, 0.07));
            const border = new THREE.LineSegments(borderGeo, new THREE.LineBasicMaterial({ color: 0xe51c23, transparent: true, opacity: 0.6 }));
            group.add(border);
        }

        // Partículas ambientales de cenizas / agua flotando en la escena
        const pCount = 80;
        const pPos = new Float32Array(pCount * 3);
        for (let i = 0; i < pCount; i++) {
            pPos[i * 3] = (Math.random() - 0.5) * 5;
            pPos[i * 3 + 1] = (Math.random() - 0.5) * 5;
            pPos[i * 3 + 2] = (Math.random() - 0.5) * 5;
        }
        const pGeo = new THREE.BufferGeometry();
        pGeo.setAttribute("position", new THREE.BufferAttribute(pPos, 3));
        const particles = new THREE.Points(pGeo, new THREE.PointsMaterial({ color: 0xe51c23, size: 0.03, transparent: true, opacity: 0.4 }));
        group.add(particles);

        return group;
    }

    // Instanciar modelo inicial
    currentModelGroup.add(buildModel(activeSceneKey));

    // ── ANIMACIÓN / LOOP PRINCIPAL ──
    let t = 0;
    const animate = () => {
        if (!isCanvasVisible) {
            animFrameId = requestAnimationFrame(animate);
            return;
        }

        animFrameId = requestAnimationFrame(animate);
        t += 0.01;

        if (currentModelGroup) {
            currentModelGroup.rotation.y = t * 0.4;
            currentModelGroup.position.y = Math.sin(t * 0.5) * 0.08;
        }

        // Rotación de luz puntual roja para efecto de baliza
        redPointLight.position.x = Math.cos(t) * 2.5;
        redPointLight.position.z = Math.sin(t) * 2.5;

        renderer.render(scene, camera);
    };

    animate();

    // ── CONTROL DE VISIBILIDAD (IntersectionObserver) ──
    // Detiene el cálculo WebGL si la sección 3D no se muestra en pantalla.
    // Esto optimiza masivamente el PageSpeed y rendimiento de CPU/GPU.
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            isCanvasVisible = entry.isIntersecting;
        });
    }, { threshold: 0.1 });
    observer.observe(canvas);

    // ── REDIMENSIONAMIENTO RESPONSIVE ──
    const handleResize = () => {
        const w = canvas.clientWidth;
        const h = canvas.clientHeight;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    };
    window.addEventListener("resize", handleResize);

    // ── INTERRUPTOR DE ESCENAS (SWITCH SCENE) ──
    window.switch3DScene = (key) => {
        if (key === activeSceneKey || transitioning) return;
        transitioning = true;
        activeSceneKey = key;

        // Animación de salida (GSAP)
        gsap.to(currentModelGroup.scale, {
            x: 0,
            y: 0,
            z: 0,
            duration: 0.3,
            ease: "power2.in",
            onComplete: () => {
                // Remover modelo antiguo
                while (currentModelGroup.children.length > 0) {
                    currentModelGroup.remove(currentModelGroup.children[0]);
                }

                // Generar y agregar nuevo modelo
                const newModel = buildModel(key);
                currentModelGroup.add(newModel);

                // Animación de entrada (GSAP)
                gsap.to(currentModelGroup.scale, {
                    x: 1,
                    y: 1,
                    z: 1,
                    duration: 0.4,
                    ease: "power2.out",
                    onComplete: () => {
                        transitioning = false;
                    }
                });
            }
        });
    };

    // Agregar eventos de click a los botones del panel lateral 3D
    const triggerButtons = document.querySelectorAll("[data-scene-trigger]");
    triggerButtons.forEach((btn) => {
        btn.addEventListener("click", () => {
            triggerButtons.forEach(b => b.classList.remove("active-tactical"));
            btn.classList.add("active-tactical");
            
            const sceneKey = btn.getAttribute("data-scene-trigger");
            window.switch3DScene(sceneKey);

            // Actualizar textos en la interfaz
            const activeCode = btn.querySelector(".scene-code").innerText;
            const activeLabel = btn.querySelector(".scene-title").innerText;
            
            const labelEl = document.getElementById("active-scene-label");
            const codeEl = document.getElementById("active-scene-code");

            if (labelEl) labelEl.innerText = activeLabel;
            if (codeEl) codeEl.innerText = activeCode + " — WEBGL ACTIVO";
        });
    });
});
