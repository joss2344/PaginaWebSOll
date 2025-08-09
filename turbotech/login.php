<?php
// Título de la pestaña
$page_title = 'Inicio de Sesión';
require 'includes/header.php';

// Si el usuario ya inició sesión, lo redirige al index del panel.
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require 'includes/db.php';
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    $stmt = $conexion->prepare("SELECT id_usuario, nombre_usuario, password, nombre_completo FROM t_usuarios WHERE nombre_usuario = ?");
    
    if ($stmt === false) { 
        error_log("Error al preparar la consulta de login: " . $conexion->error);
        $error = "Error interno del sistema al intentar iniciar sesión.";
    } else {
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $user = $resultado->fetch_assoc();
            if (password_verify($contrasena, $user['password'])) { 
                $_SESSION['user_id'] = $user['id_usuario'];
                $_SESSION['user_name'] = $user['nombre_usuario'];
                $_SESSION['nombre_completo'] = $user['nombre_completo'];
                header("Location: index.php");
                exit();
            }
        }
        $error = "Usuario o contraseña incorrectos.";
        $stmt->close();
    }
}
?>

<body class="login-page-parts">

    <div class="login-page">
        <div class="card login-card">
            <div class="logo-container">
                <img src="img/turbotech_logo.png" alt="Logo Turbo Technology">
                <h2>Turbo Technology</h2>
            </div>
            <h3>Iniciar Sesión</h3>
            <br>
            <?php if(!empty($error)): ?>
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <form action="login.php" method="POST">
                <div class="input-group">
                    <input type="text" id="usuario" name="usuario" placeholder="Usuario" required>
                </div>
                <div class="input-group">
                    <input type="password" id="contrasena" name="contrasena" placeholder="Contraseña" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;"><i class="fa-solid fa-right-to-bracket"></i> Entrar</button>
            </form>
            
            <!-- BOTÓN PARA VOLVER A LA PÁGINA PRINCIPAL AÑADIDO -->
            <a href="../index.html" class="btn btn-secondary" style="width: 100%; margin-top: 10px;">
                <i class="fa-solid fa-arrow-left"></i> Volver al Inicio
            </a>

            <div class="forgot-password-link">
                <a href="solicitar_reset.php">¿Olvidaste tu contraseña?</a>
            </div>
            
        </div>
    </div>

<?php require 'includes/footer.php'; ?>
