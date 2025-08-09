<?php
$page_title = 'Gestión de Clientes';
require 'includes/header.php';
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$action = $_GET['action'] ?? 'listar';
$errors = []; // Array to store validation errors

// --- LOGIC TO PROCESS FORMS AND ACTIONS ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Collect and clean data
    $cliente_id = filter_input(INPUT_POST, 'cliente_id', FILTER_VALIDATE_INT);
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    
    // Combine phone numbers with prefixes
    $telefono1_prefijo = trim($_POST['prefijo_tel1'] ?? '');
    $telefono1_numero = trim($_POST['numero_tel1'] ?? '');
    $telefono1_completo = !empty($telefono1_numero) ? $telefono1_prefijo . ' ' . $telefono1_numero : null;

    $telefono2_prefijo = trim($_POST['prefijo_tel2'] ?? '');
    $telefono2_numero = trim($_POST['numero_tel2'] ?? '');
    $telefono2_completo = !empty($telefono2_numero) ? $telefono2_prefijo . ' ' . $telefono2_numero : null;

    $telefono3_prefijo = trim($_POST['prefijo_tel3'] ?? '');
    $telefono3_numero = trim($_POST['numero_tel3'] ?? '');
    $telefono3_completo = !empty($telefono3_numero) ? $telefono3_prefijo . ' ' . $telefono3_numero : null;

    $dni = !empty(trim($_POST['dni'] ?? '')) ? trim($_POST['dni']) : null;
    $rtn = !empty(trim($_POST['rtn'] ?? '')) ? trim($_POST['rtn']) : null;
    $direccion = !empty(trim($_POST['direccion'] ?? '')) ? trim($_POST['direccion']) : null;
    $membresia = !empty(trim($_POST['membresia'] ?? '')) ? trim($_POST['membresia']) : null;
    $ubicacion = !empty(trim($_POST['ubicacion'] ?? '')) ? trim($_POST['ubicacion']) : null;
    $id_usuario_registro = $_SESSION['user_id'] ?? null;

    // 2. Validate data
    if (empty($nombre_completo)) { $errors[] = "El nombre completo es obligatorio."; }
    if (empty($correo)) {
        $errors[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El formato del correo electrónico no es válido.";
    }
    
    if (empty($telefono1_completo) && empty($telefono2_completo) && empty($telefono3_completo)) {
        $errors[] = "Debe proporcionar al menos un número de teléfono.";
    }

    function validarTelefono($tel, $campo_nombre) {
        if (!empty($tel)) {
            $solo_digitos = preg_replace('/[^0-9]/', '', $tel);
            if (!ctype_digit($solo_digitos)) {
                return "El campo $campo_nombre debe contener solo números.";
            }
            if (strlen($solo_digitos) < 8 || strlen($solo_digitos) > 15) { 
                return "El campo $campo_nombre debe tener entre 8 y 15 dígitos.";
            }
        }
        return null;
    }

    if ($error_tel1 = validarTelefono($telefono1_completo, 'Teléfono 1')) { $errors[] = $error_tel1; }
    if ($error_tel2 = validarTelefono($telefono2_completo, 'Teléfono 2')) { $errors[] = $error_tel2; }
    if ($error_tel3 = validarTelefono($telefono3_completo, 'Teléfono 3')) { $errors[] = $error_tel3; }

    if (!empty($dni) && (strlen(preg_replace('/[^0-9]/', '', $dni)) !== 13)) {
        $errors[] = "El DNI debe tener exactamente 13 dígitos.";
    }

    if (!empty($rtn) && (strlen(preg_replace('/[^0-9]/', '', $rtn)) > 14)) {
        $errors[] = "El RTN no debe exceder los 14 dígitos.";
    }

    // 3. If no errors, proceed with the database operation
    if (empty($errors)) {
        switch ($action) {
            case 'crear':
                $stmt = $conexion->prepare("INSERT INTO Clientes (nombre_completo, telefono1, telefono2, telefono3, correo, DNI, RTN, direccion, membresia, ubicacion, id_usuario_registro) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssssssssi", $nombre_completo, $telefono1_completo, $telefono2_completo, $telefono3_completo, $correo, $dni, $rtn, $direccion, $membresia, $ubicacion, $id_usuario_registro);
                if ($stmt->execute()) {
                    $_SESSION['notificacion'] = ['tipo' => 'success', 'mensaje' => 'Cliente creado con éxito'];
                } else {
                    error_log("Error DB al crear cliente: " . $stmt->error); 
                    $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'No se pudo crear el cliente.'];
                }
                header("Location: gestion_clientes.php");
                exit();

            case 'editar':
                if (!$cliente_id) {
                    $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'ID de cliente no válido para edición.'];
                } else {
                    $stmt = $conexion->prepare("UPDATE Clientes SET nombre_completo = ?, telefono1 = ?, telefono2 = ?, telefono3 = ?, correo = ?, DNI = ?, RTN = ?, direccion = ?, membresia = ?, ubicacion = ?, id_usuario_registro = ? WHERE cliente_id = ?");
                    $stmt->bind_param("ssssssssssii", $nombre_completo, $telefono1_completo, $telefono2_completo, $telefono3_completo, $correo, $dni, $rtn, $direccion, $membresia, $ubicacion, $id_usuario_registro, $cliente_id);
                    if ($stmt->execute()) {
                        $_SESSION['notificacion'] = ['tipo' => 'success', 'mensaje' => 'Cliente actualizado con éxito'];
                    } else {
                        error_log("Error DB al actualizar cliente: " . $stmt->error); 
                        $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'No se pudo actualizar el cliente.'];
                    }
                }
                header("Location: gestion_clientes.php");
                exit();
        }
    } else {
        $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'Por favor, corrige los errores en el formulario.'];
    }
}

// Logic for DELETE action (GET request)
if ($action === 'borrar') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $conexion->prepare("DELETE FROM Clientes WHERE cliente_id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['notificacion'] = ['tipo' => 'info', 'mensaje' => 'Cliente borrado correctamente'];
        } else {
            error_log("Error DB al borrar cliente: " . $stmt->error); 
            $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'No se pudo borrar el cliente.'];
        }
    } else {
        $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'ID de cliente no válido para borrar.'];
    }
    header("Location: gestion_clientes.php");
    exit();
}
?>

<div class="app-layout">
    <aside class="sidebar">
        <div class="sidebar-header"> <img src="img/turbotech_logo.png" alt="Logo Turbo Technology"> <h2>Turbo Technology</h2> </div>
        <nav class="sidebar-nav">
            <a href="index.php"><i class="fa-solid fa-tachometer-alt"></i> Dashboard</a>
            <a href="gestion_clientes.php" class="active"><i class="fa-solid fa-users"></i> Clientes</a>
            <a href="gestion_usuarios.php"><i class="fa-solid fa-user-shield"></i> Usuarios</a>
            <a href="gestion_productos.php"><i class="fa-solid fa-laptop-code"></i> Productos</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info"><i class="fa-solid fa-user"></i> <span><?php echo htmlspecialchars($_SESSION['nombre_completo'] ?? 'Invitado'); ?></span></div>
            <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="main-content">
    <?php 
    // --- VIEWS (HTML) ---
    switch ($action):
        case 'crear':
        case 'editar':
            $cliente = null;
            if ($action === 'editar' && $_SERVER['REQUEST_METHOD'] === 'GET') {
                $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
                if ($id) {
                    $stmt = $conexion->prepare("SELECT * FROM Clientes WHERE cliente_id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $cliente = $stmt->get_result()->fetch_assoc();
                    if (!$cliente) {
                        $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'Cliente no encontrado.'];
                        header("Location: gestion_clientes.php");
                        exit();
                    }
                } else {
                    $_SESSION['notificacion'] = ['tipo' => 'error', 'mensaje' => 'ID de cliente no válido para editar.'];
                    header("Location: gestion_clientes.php");
                    exit();
                }
            }
    ?>
            <div class="header">
                <h1><i class="fa-solid fa-user-plus"></i> <?php echo $action === 'editar' ? 'Editar Cliente' : 'Añadir Nuevo Cliente'; ?></h1>
                <a href="gestion_clientes.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Volver</a>
            </div>
            <div class="card">
                <?php if (!empty($errors)): ?>
                    <div class="error-container">
                        <strong>Por favor, corrige los siguientes errores:</strong>
                        <ul><?php foreach ($errors as $error): ?><li><?php echo htmlspecialchars($error); ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form action="gestion_clientes.php?action=<?php echo htmlspecialchars($action); ?>" method="POST">
                    <input type="hidden" name="cliente_id" value="<?php echo htmlspecialchars($_POST['cliente_id'] ?? $cliente['cliente_id'] ?? ''); ?>">
                    
                    <div class="input-group"><label>Nombre Completo</label><input type="text" name="nombre_completo" value="<?php echo htmlspecialchars($_POST['nombre_completo'] ?? $cliente['nombre_completo'] ?? ''); ?>" required></div>
                    <div class="input-group"><label>Correo Electrónico</label><input type="email" name="correo" value="<?php echo htmlspecialchars($_POST['correo'] ?? $cliente['correo'] ?? ''); ?>" required></div>
                    <div class="input-group"><label>DNI</label><input type="text" name="dni" value="<?php echo htmlspecialchars($_POST['dni'] ?? $cliente['DNI'] ?? ''); ?>" placeholder="Ej: 0801199012345" class="numeric-mask" maxlength="13"></div>
                    <div class="input-group"><label>RTN</label><input type="text" name="rtn" value="<?php echo htmlspecialchars($_POST['rtn'] ?? $cliente['RTN'] ?? ''); ?>" placeholder="Ej: 08011990123456" class="numeric-mask" maxlength="14"></div>

                    <?php for ($i = 1; $i <= 3; $i++): 
                        $tel_prefijo_val = $_POST["prefijo_tel{$i}"] ?? (isset($cliente["telefono{$i}"]) ? explode(' ', $cliente["telefono{$i}"])[0] : '+504');
                        $tel_numero_val = $_POST["numero_tel{$i}"] ?? (isset($cliente["telefono{$i}"]) ? trim(substr($cliente["telefono{$i}"], strpos($cliente["telefono{$i}"], ' ') + 1)) : '');
                    ?>
                    <div class="input-group">
                        <label>Teléfono <?php echo $i; ?><?php echo $i > 1 ? ' (Opcional)' : ''; ?></label>
                        <div class="phone-input-container">
                            <select name="prefijo_tel<?php echo $i; ?>">
                                <option value="+504" <?php echo ($tel_prefijo_val == '+504') ? 'selected' : ''; ?>>+504 (HN)</option>
                                <option value="+502" <?php echo ($tel_prefijo_val == '+502') ? 'selected' : ''; ?>>+502 (GT)</option>
                                <option value="+503" <?php echo ($tel_prefijo_val == '+503') ? 'selected' : ''; ?>>+503 (SV)</option>
                            </select>
                            <input type="text" name="numero_tel<?php echo $i; ?>" placeholder="xxxx-xxxx" value="<?php echo htmlspecialchars($tel_numero_val); ?>" class="phone-input-mask">
                        </div>
                    </div>
                    <?php endfor; ?>
                    
                    <div class="input-group"><label>Dirección</label><input type="text" name="direccion" value="<?php echo htmlspecialchars($_POST['direccion'] ?? $cliente['direccion'] ?? ''); ?>"></div>
                    <div class="input-group"><label>Membresía</label><input type="text" name="membresia" value="<?php echo htmlspecialchars($_POST['membresia'] ?? $cliente['membresia'] ?? ''); ?>" placeholder="Ej: Estudiante, Corporativo"></div>
                    <div class="input-group"><label>Ubicación / Referencia</label><input type="text" name="ubicacion" value="<?php echo htmlspecialchars($_POST['ubicacion'] ?? $cliente['ubicacion'] ?? ''); ?>" placeholder="Ej: Campus UTH, SPS"></div>
                    
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> <?php echo $action === 'editar' ? 'Actualizar Cliente' : 'Guardar Cliente'; ?></button>
                </form>
            </div>
        <?php 
            break;
        default: 
            $busqueda = $_GET['busqueda'] ?? '';
            $sql = "SELECT * FROM Clientes";
            if (!empty($busqueda)) {
                $sql .= " WHERE nombre_completo LIKE ? OR correo LIKE ? OR DNI LIKE ? OR RTN LIKE ?";
            }
            $sql .= " ORDER BY nombre_completo ASC";
            $stmt = $conexion->prepare($sql);
            if (!empty($busqueda)) {
                $termino_busqueda = "%" . $busqueda . "%";
                $stmt->bind_param("ssss", $termino_busqueda, $termino_busqueda, $termino_busqueda, $termino_busqueda);
            }
            $stmt->execute();
            $resultado = $stmt->get_result();
    ?>
            <div class="header">
                <h1><i class="fa-solid fa-users"></i> Gestión de Clientes</h1>
                <div style="display: flex; align-items: center; gap: 20px;">
                    <form action="gestion_clientes.php" method="GET" class="search-form">
                        <input type="search" name="busqueda" placeholder="Buscar cliente..." value="<?php echo htmlspecialchars($busqueda); ?>">
                        <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-search"></i></button>
                    </form>
                    <a href="gestion_clientes.php?action=crear" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Añadir Cliente</a>
                </div>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Nombre Completo</th>
                        <th>Correo</th>
                        <th>Teléfono 1</th>
                        <th>DNI</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): while($cliente = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cliente['nombre_completo']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['correo']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['telefono1']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['DNI'] ?? 'N/A'); ?></td>
                            <td class="actions">
                                <a href="gestion_clientes.php?action=editar&id=<?php echo $cliente['cliente_id']; ?>" class="btn btn-edit"><i class="fa-solid fa-pencil"></i></a>
                                <a href="gestion_clientes.php?action=borrar&id=<?php echo $cliente['cliente_id']; ?>" class="btn btn-delete" onclick="confirmarBorrado(event, this.href)"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="5" style="text-align: center;">No se encontraron clientes.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
    <?php 
            break;
    endswitch; 
    ?>
    </main>
</div>
<?php require 'includes/footer.php'; ?>
