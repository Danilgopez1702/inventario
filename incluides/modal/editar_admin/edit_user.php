<div class="modal fade" id="modalEditarUsuario" tabindex="-1" role="dialog" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formEditarUsuario">
      <div class="modal-content rounded-3">
        <div class="modal-header">
          <h5 class="modal-title">Editar Usuario</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="editar_id_user">
            <div class="form-group">
                <label>Nombre</label>
                <input type="text" id="editar_nombre_user" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tipo</label>
                <select id="editar_tipo_user" class="form-control" required>
                    <option value="admin">Administrador</option>
                    <option value="almacen">Almacen</option>
                    <option value="tecnico">Tecnico</option>
                </select>
            </div>
            <div class="form-group">
                <label>Estado</label>
                <select id="editar_estado_user" class="form-control" required>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary rounded-pill">Actualizar</button>
        </div>
      </div>
    </form>
  </div>
</div>