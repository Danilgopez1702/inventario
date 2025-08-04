let materialesAsignados = [];

document.getElementById('tecnico').addEventListener('change', () => {
    materialesAsignados = [];
    document.getElementById('materialesAsignados').innerHTML = '<li class="list-group-item border-0 p-2 text-muted">Aún no has asignado materiales</li>';
});

function asignarMaterial(btn) {
    const tecnico = document.getElementById('tecnico').value;
    if (!tecnico || tecnico === "Elige un técnico") {
        Swal.fire('Atención', 'Primero selecciona un técnico.', 'warning');
        return;
    }

    const row = btn.closest('tr');
    const cantidadInput = row.querySelector('input');
    const cantidad = parseInt(cantidadInput.value);
    const nombre = row.cells[1].textContent;
    const disponible = parseInt(row.cells[2].textContent);
    const id = btn.getAttribute('data-id');
    const img = row.querySelector('img').src;

    if (!cantidad || cantidad <= 0 || cantidad > disponible) {
        Swal.fire('Error', 'Cantidad no válida o excede existencia.', 'error');
        return;
    }

    const lista = document.getElementById('materialesAsignados');
    if (lista.children.length === 1 && lista.children[0].innerText.includes('Aún no')) {
        lista.innerHTML = '';
    }

    const existente = materialesAsignados.find(m => m.id == id);
    if (existente) {
        existente.cantidad += cantidad;
        const inputField = lista.querySelector(`input[data-id='${id}']`);
        if (inputField) {
            inputField.value = existente.cantidad;
        }
    } else {
        const item = document.createElement('li');
        item.className = 'asignado-item list-group-item';
        item.innerHTML = `
            <img src="${img}" alt="img">
            <div class="descripcion">
                <strong>${nombre}</strong>
            </div>
            <input type="number" min="1" max="${disponible}" value="${cantidad}" class="form-control rounded-pill" data-id="${id}"
                onchange="actualizarCantidadAsignado(${id}, this.value)">
            <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="eliminarAsignado(${id}, this)">
                <i class="fas fa-times"></i>
            </button>
        `;
        lista.appendChild(item);
        materialesAsignados.push({ id: id, descripcion: nombre, cantidad: cantidad });
    }

    cantidadInput.value = '';
}

function eliminarAsignado(id, btn) {
    materialesAsignados = materialesAsignados.filter(m => m.id != id);
    const item = btn.closest('li');
    item.remove();

    if (materialesAsignados.length === 0) {
        document.getElementById('materialesAsignados').innerHTML = '<li class="list-group-item border-0 p-2 text-muted">Aún no has asignado materiales</li>';
    }
}

function actualizarCantidadAsignado(id, nuevaCantidad) {
    const material = materialesAsignados.find(m => m.id == id);
    if (material) material.cantidad = parseInt(nuevaCantidad);
}

document.getElementById('btnFinalizar').addEventListener('click', () => {
    const tecnico = document.getElementById('tecnico').value;

    if (!tecnico || tecnico === "Elige un técnico") {
        Swal.fire('Atención', 'Primero selecciona un técnico.', 'warning');
        return;
    }

    if (materialesAsignados.length === 0) {
        Swal.fire('Atención', 'No hay materiales asignados.', 'info');
        return;
    }

    fetch('../../base_datos/subir/guardar_asignacion.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            tecnico: tecnico,
            materiales: materialesAsignados
        })
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            Swal.fire({
                icon: 'success',
                title: 'Asignación guardada',
                text: 'Los materiales han sido asignados correctamente.',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload(); // Recarga la página después del mensaje
            });
        } else {
            Swal.fire('Error', res.message || 'Ocurrió un error inesperado.', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Error', 'Ocurrió un error al guardar.', 'error');
    });
});
