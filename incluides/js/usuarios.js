$(document).ready(() => {
    cargarUsuarios();

    const passRegex = /^(?=.*[A-Z])(?=.*\d).{8,}$/;

    const $passInput = $('#pass_user');
    const $confInput = $('#conf_user');
    const $errorPass = $('#error_pass');
    const $errorConf = $('#error_conf');

    function validarEnTiempoReal() {
        const pass = $passInput.val();
        const conf = $confInput.val();

        if (!passRegex.test(pass)) {
            $errorPass.removeClass('d-none');
            $passInput.removeClass('is-valid').addClass('is-invalid');
        } else {
            $errorPass.addClass('d-none');
            $passInput.removeClass('is-invalid').addClass('is-valid');
        }

        if (conf.length > 0) {
            if (conf !== pass) {
                $errorConf.removeClass('d-none');
                $confInput.removeClass('is-valid').addClass('is-invalid');
            } else {
                $errorConf.addClass('d-none');
                $confInput.removeClass('is-invalid').addClass('is-valid');
            }
        } else {
            $errorConf.addClass('d-none');
            $confInput.removeClass('is-invalid is-valid');
        }
    }

    $passInput.on('input', validarEnTiempoReal);
    $confInput.on('input', validarEnTiempoReal);

    $('.toggle-password').click(function () {
        const targetId = $(this).data('target');
        const input = document.getElementById(targetId);
        const icon = $(this).find('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    $('#formUsuario').submit(function (e) {
        e.preventDefault();
        const pass = $passInput.val();
        const conf = $confInput.val();
        const esValida = passRegex.test(pass);
        const coinciden = pass === conf;

        if (!esValida || !coinciden) {
            validarEnTiempoReal();
            Swal.fire('Validación fallida', 'Por favor corrige los errores antes de continuar.', 'warning');
            return;
        }

        const datos = $(this).serialize();
        $.post('../../base_datos/subir/guardar_usuario.php', datos, res => {
            $('#modalUsuario').modal('hide');
            cargarUsuarios();
            this.reset();

            $passInput.removeClass('is-valid is-invalid');
            $confInput.removeClass('is-valid is-invalid');
            $errorPass.addClass('d-none');
            $errorConf.addClass('d-none');

            Swal.fire('Éxito', 'Usuario registrado correctamente.', 'success');
        });
    });
});

function escapeHtml(text) {
    if (typeof text !== 'string') return '';
    return text
        .replace(/&/g, "&amp;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;");
}

function cargarUsuarios() {
    let us = $("#us").val();
    $.get('../../base_datos/consultas/listar_usuarios.php', { us: us }, data => {
        const usuarios = JSON.parse(data);
        let html = '';
        usuarios.forEach(u => {
            html += `
                <tr>
                    <td>${escapeHtml(u.nombre_user)}</td>
                    <td>${escapeHtml(u.tipo_user)}</td>
                    <td>${u.estado_user}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-success rounded-pill mr-2"
                            data-toggle="modal"
                            data-target="#modalEditarUsuario"
                            onclick="cargarUsuario(${u.id_user}, '${escapeHtml(u.nombre_user)}', '${escapeHtml(u.tipo_user)}' ,'${escapeHtml(u.estado_user)}')">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger rounded-pill"
                            onclick="eliminarUsuario(${u.id_user})">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>`;
        });
        $('#bodyUsuarios').html(html);
    });
}

function cargarUsuario(id, nombre, tipo, estado) {
    $('#editar_id_user').val(id);
    $('#editar_nombre_user').val(nombre);
    $('#editar_tipo_user').val(tipo);
    $('#editar_estado_user').val(estado);
}

$('#formEditarUsuario').submit(function (e) {
    e.preventDefault();

    const id = $('#editar_id_user').val();
    const nombre = $('#editar_nombre_user').val();
    const tipo = $('#editar_tipo_user').val();
    const estado = $('#editar_estado_user').val();

    $.post('../../base_datos/editar/edit_user.php', {
        id_user: id,
        nombre_user: nombre,
        tipo_user: tipo,
        estado_user: estado
    }, res => {
        if (res.trim() === 'ok') {
            $('#modalEditarUsuario').modal('hide');
            cargarUsuarios();
            Swal.fire('Actualizado', 'El usuario ha sido actualizado con éxito.', 'success');
        } else {
            Swal.fire('Error', 'No se pudo actualizar el usuario: ' + res, 'error');
        }
    });
});

function eliminarUsuario(id) {
    Swal.fire({
        title: '¿Eliminar usuario?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
    }).then(result => {
        if (result.isConfirmed) {
            $.post('../../base_datos/eliminar/eliminar_usuario.php', { id_user: id }, res => {
                cargarUsuarios();
                Swal.fire('Eliminado', 'El usuario fue eliminado correctamente.', 'success');
            });
        }
    });
}
