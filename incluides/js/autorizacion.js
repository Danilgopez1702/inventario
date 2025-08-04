function eliminarAsignacion(tecnico, fecha, pedido_id) {
  Swal.fire({
    title: "¿Eliminar asignación?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, eliminar",
    cancelButtonText: "Cancelar"
  }).then(result => {
    if (result.isConfirmed) {
      fetch('../../base_datos/eliminar/eliminar_asignacion.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ tecnico, fecha, pedido_id })
      })
      .then(res => res.json())
      .then(res => {
        if (res.success) {
          Swal.fire("Eliminado", "La asignación se eliminó correctamente.", "success")
            .then(() => location.reload());
        } else {
          Swal.fire("Error", res.message || "No se pudo eliminar la asignación.", "error");
        }
      })
      .catch(err => {
        console.error("Error en la petición:", err);
        Swal.fire("Error", "Ocurrió un error al eliminar la asignación.", "error");
      });
    }
  });
}

function autorizarYRedirigir(pedido_id, tecnico, fecha) {
  fetch('../../base_datos/subir/autorizar_pedido.php?pedido_id=' + encodeURIComponent(pedido_id))
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        Swal.fire({
          title: "Autorizado",
          text: "La asignación fue autorizada correctamente.",
          icon: "success",
          showConfirmButton: false,
          timer: 1500
        }).then(() => {
          window.open(
            'generar_firma_pdf.php?pedido_id=' + encodeURIComponent(pedido_id) +
            '&tecnico=' + encodeURIComponent(tecnico) +
            '&fecha=' + encodeURIComponent(fecha),
            '_blank'
          );
          location.reload();
        });
      } else {
        Swal.fire("Error", res.message || "No se pudo autorizar el pedido.", "error");
      }
    })
    .catch(err => {
      console.error("Error:", err);
      Swal.fire("Error", "Ocurrió un error al autorizar el pedido.", "error");
    });
}
