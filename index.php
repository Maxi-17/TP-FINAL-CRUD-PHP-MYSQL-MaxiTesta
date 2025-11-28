<?php
require_once 'config/database.php';

$query = "SELECT * FROM productos ORDER BY id DESC";
$stmt = $conexion->prepare($query);
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Simple - Gestión de Productos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header>
            <h1>📦 Gestión de Productos</h1>
            <p>Sistema CRUD Simple</p>
        </header>

        <!-- Formulario para crear - editar producto -->
        <div class="form-container">
            <h2 id="form-title">➕ Agregar Nuevo Producto</h2>
            <form id="producto-form">
                <input type="hidden" id="producto-id" name="id">
                
                <div class="form-group">
                    <label>Nombre del Producto:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="form-group">
                    <label>Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Precio:</label>
                        <input type="number" id="precio" name="precio" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label>Cantidad:</label>
                        <input type="number" id="cantidad" name="cantidad" required>
                    </div>
                </div>

                <div class="form-buttons">
                    <button type="submit" class="btn-primary">Guardar</button>
                    <button type="button" class="btn-secondary" onclick="cancelarEdicion()">Cancelar</button>
                </div>
            </form>
        </div>

        <!-- Tabla de productos -->
        <div class="table-container">
            <h2>📋 Lista de Productos</h2>
            <table id="tabla-productos">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($productos as $producto): ?>
                    <tr>
                        <td><?php echo $producto['id']; ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                        <td>$<?php echo number_format($producto['precio'], 2); ?></td>
                        <td><?php echo $producto['cantidad']; ?></td>
                        <td class="actions">
                            <button class="btn-edit" onclick='editarProducto(<?php echo json_encode($producto); ?>)'>
                                ✏️ Editar
                            </button>
                            <button class="btn-delete" onclick="eliminarProducto(<?php echo $producto['id']; ?>)">
                                🗑️ Eliminar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>