<!-- Premium Footer -->
<footer class="bn-footer">
    <div class="container px-3 px-md-5">
        <div class="row g-4 g-lg-5">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img src="<?= URLROOT ?>/images/LOGO-01.png" alt="Logo Bomberos Navales" style="height: 55px; width: auto;">
                </div>
                <p class="text-silver mb-4" style="font-size: 0.9rem; line-height: 1.7; opacity: 0.75;">
                    Formando líderes en respuesta a emergencias, rescate y seguridad industrial en todo el territorio peruano bajo estándares internacionales.
                </p>
                <div class="d-flex gap-2">
                    <a href="https://www.facebook.com/BomberosNavalesdelPeru" target="_blank" class="footer-social-btn" aria-label="Facebook">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">public</span>
                    </a>
                    <a href="mailto:contacto@bomberosnavales.edu.pe" class="footer-social-btn" aria-label="Email">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">alternate_email</span>
                    </a>
                    <a href="https://wa.me/51987654321" target="_blank" class="footer-social-btn" aria-label="WhatsApp">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">chat</span>
                    </a>
                </div>
            </div>

            <!-- Navigation -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Navegación</h5>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="<?= URLROOT ?>">Inicio</a></li>
                    <li><a href="<?= URLROOT ?>/nosotros">Nosotros</a></li>
                    <li><a href="<?= URLROOT ?>/cursos">Cursos</a></li>
                    <li><a href="<?= URLROOT ?>/certificaciones">Certificaciones</a></li>
                    <li><a href="<?= URLROOT ?>/blog">Noticias</a></li>
                </ul>
            </div>

            <!-- Campus -->
            <div class="col-lg-2 col-md-6 col-6">
                <h5>Campus</h5>
                <ul class="list-unstyled d-flex flex-column gap-2">
                    <li><a href="<?= URLROOT ?>/campus">Ingreso Alumnos</a></li>
                    <li><a href="<?= URLROOT ?>/admin">Portal Administrativo</a></li>
                    <li><a href="<?= URLROOT ?>/contacto">Soporte Técnico</a></li>
                    <li><a href="<?= URLROOT ?>/galeria">Galería</a></li>
                    <li><a href="<?= URLROOT ?>/videos">Videos</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-lg-3 col-md-6">
                <h5>Contáctenos</h5>
                <ul class="list-unstyled d-flex flex-column gap-3">
                    <li class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-red" style="font-size: 1.1rem;">mail</span>
                        <span style="font-size: 0.88rem; color: var(--text-muted);">contacto@bomberosnavales.edu.pe</span>
                    </li>
                    <li class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-red" style="font-size: 1.1rem;">phone</span>
                        <span style="font-size: 0.88rem; color: var(--text-muted);">+51 987 654 321</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined text-primary-red" style="font-size: 1.1rem; margin-top: 2px;">location_on</span>
                        <span style="font-size: 0.88rem; color: var(--text-muted);">Av. Almirante Grau, Callao, Perú</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Divider -->
        <div style="height: 1px; background: var(--navy-border); margin: 3rem 0 1.5rem;"></div>

        <!-- Bottom Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2" style="font-size: 0.78rem;">
            <p class="text-silver m-0" style="opacity: 0.5;">
                © <?= date('Y') ?> Bomberos Navales del Perú — Todos los derechos reservados.
            </p>
            <div class="d-flex gap-3">
                <a href="#" style="color: var(--text-dim);">Política de Privacidad</a>
                <a href="#" style="color: var(--text-dim);">Términos del Servicio</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery (Para DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- GSAP (Lightweight animations only) -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

<!-- Custom Main JS (With Cache Busting V2) -->
<script src="<?= URLROOT ?>/js/main.js?v=2026.06.15.2"></script>

</body>
</html>
