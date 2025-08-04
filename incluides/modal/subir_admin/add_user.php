<!-- Modal Usuario -->
<div class="modal fade" id="modalUsuario" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formUsuario" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Usuario</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_user" id="id_user">
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre_user" id="nombre_user" class="form-control" required>
                </div>
                <div class="form-group position-relative">
                    <label>Contraseña</label>
                    <div class="input-group">
                        <input type="password" name="pass_user" id="pass_user" class="form-control" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="pass_user">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small id="error_pass" class="text-danger d-none">Debe tener al menos 8 caracteres, una mayúscula y un número.</small>
                </div>
                <div class="form-group position-relative">
                    <label>Confirma la Contraseña</label>
                    <div class="input-group">
                        <input type="password" name="conf_user" id="conf_user" class="form-control" required>
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary toggle-password" type="button" data-target="conf_user">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <small id="error_conf" class="text-danger d-none">Las contraseñas no coinciden.</small>
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol_user" id="rol_user" class="form-control" required>
                        <option value="Admin">Admin</option>
                        <option value="Técnico">Tecnico</option>
                        <option value="Almacenista">Almacen</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado_user" id="estado_user" class="form-control" required>
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary rounded-pill">Guardar</button>
            </div>
        </form>
    </div>
</div>