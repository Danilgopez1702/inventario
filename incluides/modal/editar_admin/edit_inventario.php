<!-- Modal editar -->
<div class="modal fade" id="modalEditar" tabindex="-1" aria-labelledby="modalEditarLabel" aria-text="true">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalEditarLabel">Editar Material</h5>
        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formEditar" enctype="multipart/form-data">
        <input type="hidden" name="img_inventario" id="editImagenActual">
          <input type="hidden" name="id_inventario" id="editId">

          <div class="form-group text-center">
            <label for="editImagenInput" class="w-100" style="cursor: pointer;">
              <div class="border rounded-4 p-4 d-inline-block shadow-sm" style="width: 120px; height: 120px; overflow: text;">
              <img id="editPreviewImg" src="" alt="Imagen actual" style="width: 100%; height: 100%; object-fit: cover;">
                <p class="mt-2 text-muted mb-0 small">Haz clic para cambiar imagen</p>
              </div>
            </label>
            <input type="file" class="d-none" id="editImagenInput" name="img_inventario" accept="image/*">
          </div>
          
          <div class="form-group">
            <label>Descripción</label>
            <input type="text" class="form-control rounded-pill" name="descripcion_inventario" id="editDescripcion" required>
            <input type="hidden" name="descripcion_inventario_anterior" id="editDescripcionAnterior">
          </div>

          <div class="form-group">
            <label>Existencia</label>
            <input type="number" class="form-control rounded-pill" name="existencia_inventario" id="editExistencia" required>
            <input type="hidden" name="existencia_inventario_anterior" id="editExistenciaAnterior">
          </div>

          <div class="form-group">
            <label>Stock mínimo</label>
            <input type="number" class="form-control rounded-pill" name="stock_inventario" id="editStock" required>
            <input type="hidden" name="stock_inventario_anterior" id="editStockAnterior">
          </div>

          <button type="submit" class="btn btn-success btn-block rounded-pill">Actualizar</button>
        </form>
      </div>
    </div>
  </div>
</div>