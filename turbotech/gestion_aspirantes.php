<?php
$page_title = 'Gestión de Aspirantes';
require 'includes/header.php';
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$busqueda = trim($_GET['busqueda'] ?? '');

function getAspirantes($conexion, $termino_busqueda) {
    $sql = "
        SELECT 
            a.aspirante_id, a.nombres, a.apellidos, a.dni, a.telefono, a.email, a.fecha_solicitud,
            c.nombre_carrera,
            e.nombre_estatus
        FROM 
            Aspirantes AS a
        LEFT JOIN 
            Carreras AS c ON a.carrera_id = c.carrera_id
        LEFT JOIN 
            EstatusMatricula AS e ON a.estatus_id = e.estatus_id
    ";

    if (!empty($termino_busqueda)) {
        $sql .= " WHERE a.nombres LIKE ? OR a.apellidos LIKE ? OR a.dni LIKE ? OR a.email LIKE ?";
    }

    $sql .= " ORDER BY a.fecha_solicitud DESC";
    
    $stmt = $conexion->prepare($sql);

    if (!empty($termino_busqueda)) {
        $param_like = "%" . $termino_busqueda . "%";
        $stmt->bind_param("ssss", $param_like, $param_like, $param_like, $param_like);
    }
    
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    $aspirantes = [];
    if ($resultado && $resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            $aspirantes[] = $row;
        }
    }
    $stmt->close();
    return $aspirantes;
}

$aspirantes = getAspirantes($conexion, $busqueda);
?>

<div class="app-layout">
    <aside class="sidebar">
        <div class="sidebar-header"> <img src="img/turbotech_logo.png" alt="Logo Turbo Technology"> <h2>Turbo Technology</h2> </div>
        <nav class="sidebar-nav">
            <a href="index.php"><i class="fa-solid fa-tachometer-alt"></i> Dashboard</a>
            <a href="gestion_aspirantes.php" class="active"><i class="fa-solid fa-user-graduate"></i> Aspirantes</a>
            <a href="gestion_usuarios.php"><i class="fa-solid fa-user-shield"></i> Usuarios</a>
            <a href="gestion_productos.php"><i class="fa-solid fa-laptop-code"></i> Productos</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info"><i class="fa-solid fa-user"></i> <span><?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Invitado'); ?></span></div>
            <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1><i class="fa-solid fa-user-graduate"></i> Gestión de Aspirantes</h1>
            <form action="gestion_aspirantes.php" method="GET" class="search-form">
                <input type="search" name="busqueda" placeholder="Buscar por Nombre, DNI, Email..." value="<?php echo htmlspecialchars($busqueda); ?>">
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-search"></i></button>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Carrera de Interés</th>
                    <th>Fecha de Solicitud</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($aspirantes)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center;">No se encontraron aspirantes.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($aspirantes as $aspirante): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($aspirante['nombres'] . ' ' . $aspirante['apellidos']); ?></td>
                            <td><?php echo htmlspecialchars($aspirante['dni']); ?></td>
                            <td><?php echo htmlspecialchars($aspirante['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($aspirante['email']); ?></td>
                            <td><?php echo htmlspecialchars($aspirante['nombre_carrera']); ?></td>
                            <td><?php echo date('d/m/Y h:i A', strtotime($aspirante['fecha_solicitud'])); ?></td>
                            <td><?php echo htmlspecialchars($aspirante['nombre_estatus']); ?></td>
                            <td class="actions">
                                <a href="#" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.9em;"><i class="fa-solid fa-eye"></i> Ver</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</div>

<?php require 'includes/footer.php'; ?>
