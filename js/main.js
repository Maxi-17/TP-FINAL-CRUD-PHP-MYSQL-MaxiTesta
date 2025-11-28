// form
document.getElementById('producto-form').addEventListener('submit', function(e) {
    e.preventDefault();   
    
    const formData = new FormData(this);
    const id = document.getElementById('producto-id').value;    
    
    const url = id ? 'controllers/actualizar.php' : 'controllers/crear.php';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => {
                const contentType = response.headers.get('content-type');
        if (!contentType || !contentType.includes('application/json')) {
            throw new Error('La respuesta del servidor no es JSON válido');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert(data.message);            
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        alert('Error al procesar la solicitud: ' + error.message);
    });
});

function editarProducto(producto) {    
    document.getElementById('form-title').textContent = '✏️ Editar Producto';
        
    document.getElementById('producto-id').value = producto.id;
    document.getElementById('nombre').value = producto.nombre;
    document.getElementById('descripcion').value = producto.descripcion;
    document.getElementById('precio').value = producto.precio;
    document.getElementById('cantidad').value = producto.cantidad;
    
    document.querySelector('.form-container').scrollIntoView({ behavior: 'smooth' });
}

function cancelarEdicion() {    
    document.getElementById('producto-form').reset();
    document.getElementById('producto-id').value = '';
       
    document.getElementById('form-title').textContent = '➕ Agregar Nuevo Producto';
}

function eliminarProducto(id) {
    if (confirm('Seguro de eliminar este producto?')) {
        
        const formData = new FormData();
        formData.append('id', id);
        
        fetch('controllers/eliminar.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error('La respuesta del serves no es un JSON valido');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message);               
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error completo:', error);
            alert('Error al eliminar el producto: ' + error.message);
        });
    }
}