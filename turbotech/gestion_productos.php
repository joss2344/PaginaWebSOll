<?php
require 'includes/header.php';
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = 'Catálogo de Tecnología';

$busqueda = trim($_GET['busqueda'] ?? '');

function getProductos($conexion, $termino_busqueda) {
    // Consulta adaptada a las nuevas tablas productos_tech y categorias_tech
    $sql = "
        SELECT 
            p.producto_id, p.sku, p.nombre_producto, p.marca, p.modelo, p.especificaciones, p.precio, p.stock,
            c.nombre_categoria
        FROM 
            productos_tech AS p
        LEFT JOIN 
            categorias_tech AS c ON p.categoria_id = c.categoria_id
    ";

    if (!empty($termino_busqueda)) {
        $sql .= " WHERE p.nombre_producto LIKE ? OR p.sku LIKE ? OR p.marca LIKE ? OR p.modelo LIKE ?";
    }

    $sql .= " ORDER BY p.nombre_producto ASC";
    
    $stmt = $conexion->prepare($sql);

    if (!empty($termino_busqueda)) {
        $param_like = "%" . $termino_busqueda . "%";
        $stmt->bind_param("ssss", $param_like, $param_like, $param_like, $param_like);
    }
    
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $productos = [];
    if ($resultado && $resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $productos[] = $row;
        }
    }
    $stmt->close();
    return $productos;
}

$productos = getProductos($conexion, $busqueda);
?>

<div class="app-layout">
    <aside class="sidebar">
        <div class="sidebar-header"> <img src="img/turbotech_logo.png" alt="Logo"> <h2>Turbo Technology</h2> </div>
        <nav class="sidebar-nav">
            <a href="index.php"><i class="fa-solid fa-tachometer-alt"></i> Dashboard</a>
            <a href="gestion_aspirantes.php"><i class="fa-solid fa-user-graduate"></i> Aspirantes</a>
            <a href="gestion_usuarios.php" class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'gestion_usuarios.php') ? 'active' : ''; ?>"><i class="fa-solid fa-user-shield"></i> Usuarios</a>
            <a href="gestion_productos.php" class="<?php echo (basename($_SERVER['SCRIPT_NAME']) == 'gestion_productos.php') ? 'active' : ''; ?>"><i class="fa-solid fa-laptop-code"></i> Productos</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info"><i class="fa-solid fa-user"></i> <span><?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Invitado'); ?></span></div>
            <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1><i class="fa-solid fa-laptop-code"></i> Catálogo de Tecnología</h1>
            <form action="gestion_productos.php" method="GET" class="search-form">
                <input 
                    type="search" 
                    name="busqueda" 
                    placeholder="Buscar por Nombre, Marca, Modelo..." 
                    value="<?php echo htmlspecialchars($busqueda); ?>"
                >
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-search"></i></button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Marca / Modelo</th>
                    <th>Categoría</th>
                    <th>Especificaciones</th>
                    <th>Stock</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($productos)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">No se encontraron productos.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['sku']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre_producto']); ?></td>
                            <td><?php echo htmlspecialchars($producto['marca'] . ' ' . $producto['modelo']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre_categoria'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($producto['especificaciones']); ?></td>
                            <td><?php echo htmlspecialchars($producto['stock']); ?></td>
                            <td>L <?php echo number_format($producto['precio'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

<?php
require 'includes/footer.php';
?>