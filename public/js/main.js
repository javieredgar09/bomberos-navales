/* ==========================================
   BOMBEROS NAVALES DEL PERÚ — MAIN JS V2026
   Premium Interactions · Fast & Lightweight
   ========================================== */

document.addEventListener("DOMContentLoaded", () => {

    // ─── 1. NAVBAR SCROLL EFFECT ───
    const header = document.getElementById('mainHeader');
    if (header) {
        const onScroll = () => {
            if (window.scrollY > 60) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // Init state
    }

    // ─── 2. GSAP INITIALIZATION & VIEWPORT OBSERVERS ───
    if (typeof gsap !== 'undefined') {
        // Hero animations (only on home)
        const heroContainer = document.querySelector(".hero-content");
        if (heroContainer) {
            gsap.from(".hero-badge", {
                y: 20, opacity: 0, duration: 0.8, delay: 0.2, ease: "power3.out"
            });
            gsap.from(".hero-title", {
                y: 40, opacity: 0, duration: 1, delay: 0.35, ease: "power3.out"
            });
            gsap.from(".hero-subtitle", {
                y: 30, opacity: 0, duration: 0.9, delay: 0.5, ease: "power3.out"
            });
            gsap.from(".hero-buttons", {
                y: 25, opacity: 0, duration: 0.8, delay: 0.65, ease: "power3.out"
            });
            gsap.from(".hero-slider-frame", {
                scale: 0.92, opacity: 0, duration: 1.2, delay: 0.5, ease: "power3.out"
            });
        }

        // Scroll-triggered section reveals using IntersectionObserver (reliable on first load)
        const reveals = document.querySelectorAll(".scroll-reveal");
        if ('IntersectionObserver' in window) {
            reveals.forEach(section => {
                gsap.set(section, { opacity: 0, y: 30 });
            });

            const revealObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const section = entry.target;
                        gsap.to(section, {
                            y: 0,
                            opacity: 1,
                            duration: 0.8,
                            ease: "power2.out"
                        });
                        obs.unobserve(section);
                    }
                });
            }, { threshold: 0.05 });

            reveals.forEach(section => revealObserver.observe(section));
        } else {
            reveals.forEach(section => gsap.set(section, { opacity: 1, y: 0 }));
        }

        // Staggered card grid animation using IntersectionObserver
        const grids = document.querySelectorAll(".grid-reveal");
        if ('IntersectionObserver' in window) {
            grids.forEach(grid => {
                const cards = grid.querySelectorAll(".bn-card, .titanium-card, .gallery-item");
                gsap.set(cards, { opacity: 0, y: 25 });
            });

            const gridObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const grid = entry.target;
                        const cards = grid.querySelectorAll(".bn-card, .titanium-card, .gallery-item");
                        if (cards.length > 0) {
                            gsap.to(cards, {
                                y: 0,
                                opacity: 1,
                                duration: 0.6,
                                stagger: 0.1,
                                ease: "power2.out"
                            });
                        }
                        obs.unobserve(grid);
                    }
                });
            }, { threshold: 0.05 });

            grids.forEach(grid => {
                gridObserver.observe(grid);
            });
        } else {
            grids.forEach(grid => {
                const cards = grid.querySelectorAll(".bn-card, .titanium-card, .gallery-item");
                cards.forEach(c => gsap.set(c, { opacity: 1, y: 0 }));
            });
        }



        // ─── 3. ANIMATED STATS COUNTERS ───
        const stats = document.querySelectorAll(".stats-ticker");
        if ('IntersectionObserver' in window) {
            stats.forEach(stat => {
                const prefix = stat.getAttribute("data-prefix") || "";
                const suffix = stat.getAttribute("data-suffix") || "";
                stat.innerText = prefix + "0" + suffix;
            });

            const statsObserver = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const stat = entry.target;
                        const target = parseInt(stat.getAttribute("data-target"), 10);
                        const prefix = stat.getAttribute("data-prefix") || "";
                        const suffix = stat.getAttribute("data-suffix") || "";

                        gsap.to(stat, {
                            innerText: target,
                            duration: 2,
                            snap: { innerText: 1 },
                            ease: "power1.out",
                            onUpdate: function() {
                                stat.innerText = prefix + Math.floor(parseFloat(stat.innerText) || 0) + suffix;
                            }
                        });
                        obs.unobserve(stat);
                    }
                });
            }, { threshold: 0.1 });

            stats.forEach(stat => statsObserver.observe(stat));
        } else {
            stats.forEach(stat => {
                const target = stat.getAttribute("data-target");
                const prefix = stat.getAttribute("data-prefix") || "";
                const suffix = stat.getAttribute("data-suffix") || "";
                stat.innerText = prefix + target + suffix;
            });
        }
    }


    // ─── 4. BUTTON MICRO-INTERACTIONS ───
    document.querySelectorAll(".btn-primary-red, .btn-outline-light-custom, .btn-outline-red, .btn-tactical-primary, .btn-tactical-secondary, .btn-tactical-outline").forEach((btn) => {
        btn.addEventListener("mousedown", () => {
            btn.style.transform = "scale(0.96)";
            btn.style.transition = "transform 0.1s ease";
        });
        btn.addEventListener("mouseup", () => {
            btn.style.transform = "";
        });
        btn.addEventListener("mouseleave", () => {
            btn.style.transform = "";
        });
    });

    // ─── 5. GALLERY HOVER EFFECTS ───
    document.querySelectorAll(".gallery-item").forEach(item => {
        const overlay = item.querySelector(".gallery-item-overlay");
        if (overlay) {
            item.addEventListener("mouseenter", () => overlay.style.opacity = "1");
            item.addEventListener("mouseleave", () => overlay.style.opacity = "0");
        }
    });

    // ─── 6. SMOOTH SCROLL FOR ANCHOR LINKS ───
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ─── 7. LAZY LOAD VIDEO (Performance) ───
    const heroVideo = document.querySelector('.hero-video-bg');
    if (heroVideo) {
        heroVideo.play().catch(() => {
            // Autoplay blocked — silently ignore, fallback to poster/gradient
        });
    }
});



