        </main>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<!-- Chart.js (Para gráficos del dashboard admin) -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- CKEditor (Para redactar noticias/descripciones con formato enriquecido) -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

<script>
$(document).ready(function() {
    // Inicializar DataTables en español por defecto para cualquier tabla administrativa (excepto las marcadas como personalizadas)
    if ($('.table-tactical').length > 0) {
        $('.table-tactical').not('[data-custom-dt="true"]').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            pageLength: 10,
            ordering: true
        });
    }

    // Inicializar CKEditor si existe el elemento en la vista
    if (document.querySelector('#editor-ck')) {
        ClassicEditor
            .create(document.querySelector('#editor-ck'))
            .catch(error => {
                console.error(error);
            });
    }
});
</script>

</body>
</html>
