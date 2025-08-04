$(document).ready(function () {
    $('#tablaInventario').DataTable({
        processing: true,
        responsive: true,
        order: [[1, "asc"]],
        lengthMenu: [50, 75, 100],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-MX.json'
        },
        orderCellsTop: true,
        fixedHeader: true
    });
});

document.getElementById('imagenInput').addEventListener('change', function (event) {
    const input = event.target;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewImg').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
});

function eliminarMaterial(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción eliminará el material del inventario.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '../../base_datos/eliminar/eliminar_inventario.php',
                type: 'POST',
                data: { id_inventario: id },
                success: function (response) {
                    try {
                        const data = typeof response === 'string' ? JSON.parse(response) : response;
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Eliminado',
                                text: 'Material eliminado correctamente',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo eliminar.', 'error');
                        }
                    } catch (e) {
                        Swal.fire('Error', 'Respuesta inválida del servidor.', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error', 'No se pudo conectar con el servidor.', 'error');
                }
            });
        }
    });
}

// Mostrar imagen cargada en el modal de editar
document.getElementById("editImagenInput").addEventListener("change", function (e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (event) {
            document.getElementById("editPreviewImg").src = event.target.result;
        };
        reader.readAsDataURL(file);
    }
});

function cargarEditar(id, descripcion, existencia, stock, imagen) {
    $('#editId').val(id);
    $('#editDescripcion').val(descripcion);
    $('#editExistencia').val(existencia);
    $('#editStock').val(stock);
    $('#editDescripcionAnterior').val(descripcion);
    $('#editExistenciaAnterior').val(existencia);
    $('#editStockAnterior').val(stock);
    $('#editImagenActual').val(imagen);
    $('#editPreviewImg').attr('src', '../../uploads/' + imagen);
}

$('#formEditar').submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);

    $.ajax({
        url: '../../base_datos/editar/edit_inventario.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            try {
                let data = typeof res === 'string' ? JSON.parse(res) : res;
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Actualizado',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Error', data.message || 'Error al actualizar.', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Error al procesar la respuesta.', 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Error al comunicarse con el servidor.', 'error');
        }
    });
});

$('#formAgregar').on('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(this);

    $.ajax({
        url: '../../base_datos/subir/up_inventario.php',
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function (res) {
            try {
                const data = typeof res === 'string' ? JSON.parse(res) : res;
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Agregado',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => location.reload());
                } else {
                    Swal.fire('Error', data.message || 'Error al agregar.', 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Respuesta inválida del servidor.', 'error');
            }
        },
        error: function () {
            Swal.fire('Error', 'Error al procesar la solicitud AJAX.', 'error');
        }
    });
});
