<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Eliminar tarea</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ¿Esta seguro que quiere eliminar esta tarea de la lista?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnAceptar">Aceptar</button>
      </div>
    </div>
  </div>
</div>

<script>
      /* Para que funcione el botón aceptar del modal */
      const botonesEliminarTarea = document.querySelectorAll(".btn-eliminar-tarea");
      botonesEliminarTarea.forEach(btn => {
        btn.addEventListener("click", (e) => {
            const hrefURL = e.currentTarget.getAttribute('data-href');
            const btnAceptar = document.getElementById('btnAceptar');
            btnAceptar.addEventListener('click', () => {
              if (hrefURL) window.location.href = hrefURL;
            });
        });
      });

</script>