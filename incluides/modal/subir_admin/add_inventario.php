<!-- Modal agregar -->
<div class="modal fade" id="modalAgregar" tabindex="-1" aria-labelledby="modalAgregarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAgregarLabel">Agregar Material</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="formAgregar" method="POST" enctype="multipart/form-data">
                    <div class="form-group text-center">
                        <label class="w-100" for="imagenInput" style="cursor: pointer;">
                            <div class="border rounded-4 p-4 d-inline-block shadow-sm" style="transition: transform 0.2s; width: 120px; height: 120px; overflow: hidden;">
                                <img id="previewImg" src="../../assets/img/camara.png" alt="Seleccionar imagen" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <p class="mt-2 text-muted mb-0">Haz clic para seleccionar imagen</p>
                        </label>
                        <input type="file" class="d-none" id="imagenInput" name="imagen" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label>Descripción del producto</label>
                        <input type="text" class="form-control rounded-pill" name="descripcion_inventario" required>
                    </div>
                    <div class="form-group">
                        <label>Existencia</label>
                        <input type="number" class="form-control rounded-pill" name="existencia_inventario" required>
                    </div>
                    <div class="form-group">
                        <label>Stock mínimo</label>
                        <input type="number" class="form-control rounded-pill" name="stock_inventario" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block rounded-pill">Guardar</button>
                </form>
            </div>
        </div>
    </div>
</div>