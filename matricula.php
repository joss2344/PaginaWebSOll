<?php
// Incluir la conexión a la base de datos
require 'turbotech/includes/db.php';

$mensaje = '';
$errores = [];

// --- PROCESAR EL FORMULARIO CUANDO SE ENVÍA ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recolectar datos del POST para no perderlos
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $dni = preg_replace('/[^0-9]/', '', $_POST['dni'] ?? '');
    $fecha_nacimiento = trim($_POST['fecha_nacimiento'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $carrera_id = filter_input(INPUT_POST, 'carrera_id', FILTER_VALIDATE_INT);
    $lugar_nacimiento = trim($_POST['lugar_nacimiento'] ?? '');
    $estado_civil = $_POST['estado_civil'] ?? null;
    $como_se_entero = $_POST['como_se_entero'] ?? null;
    $bachillerato = trim($_POST['bachillerato'] ?? '');
    $colegio_graduado = trim($_POST['colegio_graduado'] ?? '');
    $ano_graduacion = preg_replace('/[^0-9]/', '', $_POST['ano_graduacion'] ?? '');

    // Unificar los dos campos de emergencia en uno solo.
    $contacto_emergencia_nombre = trim($_POST['contacto_emergencia_nombre'] ?? '');
    $contacto_emergencia_telefono = trim($_POST['contacto_emergencia_telefono'] ?? '');
    $contacto_emergencia_unificado = "$contacto_emergencia_nombre - $contacto_emergencia_telefono";

    $beneficiario_seguro = trim($_POST['beneficiario_seguro'] ?? '');
    $parentesco_beneficiario = $_POST['parentesco_beneficiario'] ?? null;
    $dni_beneficiario = preg_replace('/[^0-9]/', '', $_POST['dni_beneficiario'] ?? '');
    $fecha_nacimiento_beneficiario = trim($_POST['fecha_nacimiento_beneficiario'] ?? '');
    
    // Estatus por defecto para nuevos aspirantes
    $estatus_id = 1;

    // 2. Validaciones
    if (empty($nombres)) { $errores[] = "El nombre es obligatorio."; }
    if (empty($apellidos)) { $errores[] = "El apellido es obligatorio."; }
    if (empty($dni)) { $errores[] = "El DNI es obligatorio."; }
    if (empty($fecha_nacimiento)) { $errores[] = "La fecha de nacimiento es obligatoria."; } // Añadida validación
    if (empty($carrera_id)) { $errores[] = "Debe seleccionar una carrera."; }

    // 3. Si no hay errores, insertar
    if (empty($errores)) {
        $stmt_check = $conexion->prepare("SELECT dni FROM aspirantes WHERE dni = ?");
        $stmt_check->bind_param("s", $dni);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $errores[] = "El número de DNI ya ha sido registrado.";
        } else {
            // CORRECCIÓN: La consulta INSERT ahora coincide con la nueva tabla
            $stmt = $conexion->prepare(
                "INSERT INTO `aspirantes` (
                    `nombres`, `apellidos`, `dni`, `fecha_nacimiento`, `telefono`, `email`, `direccion`, 
                    `estado_civil`, `lugar_nacimiento`, `como_se_entero`, `bachillerato`, `colegio_graduado`, 
                    `ano_graduacion`, `contacto_emergencia`, `beneficiario_seguro`, `parentesco_beneficiario`, 
                    `dni_beneficiario`, `fecha_nacimiento_beneficiario`, `carrera_id`, `estatus_id`
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            
            if ($stmt) {
                $stmt->bind_param("ssssssssssssssssssii", 
                    $nombres, $apellidos, $dni, $fecha_nacimiento, $telefono, $email, $direccion, 
                    $estado_civil, $lugar_nacimiento, $como_se_entero, $bachillerato, $colegio_graduado, 
                    $ano_graduacion, $contacto_emergencia_unificado, $beneficiario_seguro, $parentesco_beneficiario, 
                    $dni_beneficiario, $fecha_nacimiento_beneficiario, $carrera_id, $estatus_id
                );
                if ($stmt->execute()) {
                    $mensaje = "¡Inscripción Exitosa! Gracias por registrarte. Tu solicitud ha sido enviada.";
                    $_POST = []; // Limpiar POST solo si fue exitoso
                } else {
                    $errores[] = "Error al ejecutar la inserción: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $errores[] = "Error al preparar la consulta: " . $conexion->error;
            }
        }
        $stmt_check->close();
    }
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Matrícula - Turbo Technology</title>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
        <link rel="stylesheet" href="assets/css/main.css" />
        <noscript><link rel="stylesheet" href="assets/css/noscript.css" /></noscript>
        <style>
            input, select, textarea { color: #ffffff !important; }
            select option { background: #3c4262; color: #ffffff; }
            input::-webkit-calendar-picker-indicator { filter: invert(1); }
            .date-label { margin-bottom: 0.5em; display: block; color: rgba(255, 255, 255, 0.75); font-size: 0.9em; }
        </style>
    </head>
    <body class="is-preload">
        <div id="page-wrapper">
            <header id="header">
                <h1 id="logo"><a href="index.html">TURBO TECHNOLOGY</a></h1>
                <nav id="nav">
                    <ul>
                        <li><a href="index.html">Inicio</a></li>
                        <li><a href="#">Contactos</a></li>
                        <li><a href="Carros.html">Carros</a></li>
                        <li><a href="matricula.php" class="button primary">Matricúlate</a></li>
                        <li><a href="turbotech/login.php">Administrador</a></li>
                    </ul>
                </nav>
            </header>

            <div id="main" class="wrapper style1">
                <div class="container">
                    <header class="major">
                        <h2>Formulario de Matrícula</h2>
                        <p>Completa tus datos para iniciar tu proceso de admisión.</p>
                    </header>
                    
                    <section>
                        <?php if (!empty($mensaje)): ?>
                            <div class="box" style="border-color: #2EAE6A; color: #2EAE6A; text-align: center;">
                                <h3><?php echo htmlspecialchars($mensaje); ?></h3>
                                <a href="index.html" class="button primary">Volver al Inicio</a>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($errores)): ?>
                                <div class="box" style="border-color: #F56A6A; color: #F56A6A;">
                                    <h4>Por favor, corrige los siguientes errores:</h4>
                                    <ul style="list-style-type: disc; margin-left: 20px;">
                                        <?php foreach ($errores as $error): ?><li><?php echo htmlspecialchars($error); ?></li><?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <form method="post" action="matricula.php">
                                <div class="row gtr-uniform gtr-50">
                                    <div class="col-12"><h3>Datos Personales</h3></div>
                                    
                                    <div class="col-12">
                                        <select name="carrera_id" required>
                                            <option value="">- ¿Qué carrera te gustaría estudiar? -</option>
                                            <option value="1" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '1') echo 'selected'; ?>>Ingeniería en Computación</option>
                                            <option value="2" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '2') echo 'selected'; ?>>Ingeniería en Electrónica</option>
                                            <option value="3" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '3') echo 'selected'; ?>>Ingeniería en Mecatrónica</option>
                                            <option value="4" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '4') echo 'selected'; ?>>Técnico en Desarrollo de Aplicaciones Computacionales</option>
                                            <option value="5" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '5') echo 'selected'; ?>>Técnico Universitario en Redes Informáticas</option>
                                            <option value="6" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '6') echo 'selected'; ?>>Licenciatura en Informática Administrativa</option>
                                            <option value="7" <?php if (!empty($_POST['carrera_id']) && $_POST['carrera_id'] == '7') echo 'selected'; ?>>Maestría en Automatización Industrial</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-6 col-12-xsmall"><input type="text" name="nombres" placeholder="Nombres" required value="<?php echo htmlspecialchars($_POST['nombres'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="apellidos" placeholder="Apellidos" required value="<?php echo htmlspecialchars($_POST['apellidos'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="dni" class="numeric-only" placeholder="Número de Identidad (sin guiones)" required maxlength="13" value="<?php echo htmlspecialchars($_POST['dni'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall">
                                        <label for="fecha_nacimiento" class="date-label">Fecha de Nacimiento:</label>
                                        <input type="date" id="fecha_nacimiento" class="fecha-nacimiento-input" name="fecha_nacimiento" required style="margin-top: -1.2em;" value="<?php echo htmlspecialchars($_POST['fecha_nacimiento'] ?? ''); ?>"/>
                                    </div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="telefono" class="phone-mask" placeholder="Número de Teléfono" required value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="email" name="email" placeholder="Correo Electrónico" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="lugar_nacimiento" placeholder="Lugar de Nacimiento (Departamento, Municipio)" value="<?php echo htmlspecialchars($_POST['lugar_nacimiento'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><textarea name="direccion" placeholder="Dirección de Residencia" rows="1"><?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?></textarea></div>

                                    <div class="col-12"><h3>Información Adicional</h3></div>
                                    <div class="col-6 col-12-medium">
                                        <p style="margin-bottom: 0.5em;">Estado Civil:</p>
                                        <input type="radio" id="ec-soltero" name="estado_civil" value="Soltero" <?php if (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'Soltero') echo 'checked'; ?>><label for="ec-soltero">Soltero</label>
                                        <input type="radio" id="ec-casado" name="estado_civil" value="Casado" <?php if (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'Casado') echo 'checked'; ?>><label for="ec-casado">Casado</label>
                                        <input type="radio" id="ec-ul" name="estado_civil" value="Union Libre" <?php if (isset($_POST['estado_civil']) && $_POST['estado_civil'] == 'Union Libre') echo 'checked'; ?>><label for="ec-ul">Unión Libre</label>
                                    </div>
                                    <div class="col-6 col-12-medium">
                                        <p style="margin-bottom: 0.5em;">¿Cómo se enteró de nosotros?</p>
                                        <input type="radio" id="ce-amigo" name="como_se_entero" value="Amigo" <?php if (isset($_POST['como_se_entero']) && $_POST['como_se_entero'] == 'Amigo') echo 'checked'; ?>><label for="ce-amigo">Amigo</label>
                                        <input type="radio" id="ce-redes" name="como_se_entero" value="Redes Sociales" <?php if (isset($_POST['como_se_entero']) && $_POST['como_se_entero'] == 'Redes Sociales') echo 'checked'; ?>><label for="ce-redes">Redes</label>
                                        <input type="radio" id="ce-visita" name="como_se_entero" value="Visita" <?php if (isset($_POST['como_se_entero']) && $_POST['como_se_entero'] == 'Visita') echo 'checked'; ?>><label for="ce-visita">Visita</label>
                                    </div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="bachillerato" placeholder="Bachillerato que obtuvo" value="<?php echo htmlspecialchars($_POST['bachillerato'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="colegio_graduado" placeholder="Colegio del que se graduó" value="<?php echo htmlspecialchars($_POST['colegio_graduado'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="ano_graduacion" class="numeric-only" placeholder="Año de graduación" maxlength="4" value="<?php echo htmlspecialchars($_POST['ano_graduacion'] ?? ''); ?>" /></div>
                                    
                                    <div class="col-12"><h3>Contacto de Emergencia y Seguro</h3></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="contacto_emergencia_nombre" placeholder="Nombre de Contacto de Emergencia" value="<?php echo htmlspecialchars($_POST['contacto_emergencia_nombre'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="contacto_emergencia_telefono" class="phone-mask" placeholder="Teléfono de Emergencia" value="<?php echo htmlspecialchars($_POST['contacto_emergencia_telefono'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="beneficiario_seguro" placeholder="Nombre completo del beneficiario del seguro" value="<?php echo htmlspecialchars($_POST['beneficiario_seguro'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall"><input type="text" name="dni_beneficiario" class="numeric-only" placeholder="DNI del beneficiario" maxlength="13" value="<?php echo htmlspecialchars($_POST['dni_beneficiario'] ?? ''); ?>" /></div>
                                    <div class="col-6 col-12-xsmall">
                                         <label for="fecha_nacimiento_beneficiario" class="date-label">Fecha de Nacimiento del Beneficiario:</label>
                                         <input type="date" id="fecha_nacimiento_beneficiario" name="fecha_nacimiento_beneficiario" style="margin-top: -1.2em;" value="<?php echo htmlspecialchars($_POST['fecha_nacimiento_beneficiario'] ?? ''); ?>" />
                                    </div>
                                    <div class="col-6 col-12-xsmall">
                                        <select name="parentesco_beneficiario">
                                            <option value="">- Parentesco del Beneficiario -</option>
                                            <option value="Madre" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Madre') echo 'selected'; ?>>Madre</option>
                                            <option value="Padre" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Padre') echo 'selected'; ?>>Padre</option>
                                            <option value="Hijo(a)" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Hijo(a)') echo 'selected'; ?>>Hijo(a)</option>
                                            <option value="Hermano(a)" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Hermano(a)') echo 'selected'; ?>>Hermano(a)</option>
                                            <option value="Cónyuge" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Cónyuge') echo 'selected'; ?>>Cónyuge</option>
                                            <option value="Otro" <?php if (!empty($_POST['parentesco_beneficiario']) && $_POST['parentesco_beneficiario'] == 'Otro') echo 'selected'; ?>>Otro</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <ul class="actions">
                                            <li><input type="submit" value="Enviar Solicitud de Matrícula" class="primary" /></li>
                                            <li><input type="reset" value="Limpiar" /></li>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        <?php endif; ?>
                    </section>
                </div>
            </div>

            <footer id="footer">
                <ul class="icons">
                    <li><a href="#" class="icon brands alt fa-twitter"><span class="label">Twitter</span></a></li>
                    <li><a href="#" class="icon brands alt fa-facebook-f"><span class="label">Facebook</span></a></li>
                    <li><a href="#" class="icon brands alt fa-instagram"><span class="label">Instagram</span></a></li>
                </ul>
                <ul class="copyright">
                    <li>&copy; Turbo Technology. Todos los derechos reservados.</li><li>Design: UTH</li>
                </ul>
            </footer>
        </div>

        <script src="assets/js/jquery.min.js"></script>
        <script src="assets/js/jquery.scrolly.min.js"></script>
        <script src="assets/js/jquery.dropotron.min.js"></script>
        <script src="assets/js/jquery.scrollex.min.js"></script>
        <script src="assets/js/browser.min.js"></script>
        <script src="assets/js/breakpoints.min.js"></script>
        <script src="assets/js/util.js"></script>
        <script src="assets/js/main.js"></script>
        <script src="https://unpkg.com/imask"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const phoneInputs = document.querySelectorAll('.phone-mask');
                phoneInputs.forEach(function(input) { IMask(input, { mask: '0000-0000' }); });
                const numericInputs = document.querySelectorAll('.numeric-only');
                numericInputs.forEach(function(input) {
                    input.addEventListener('input', function(e) { e.target.value = e.target.value.replace(/[^0-9]/g, ''); });
                });

                const fechaNacimientoInput = document.querySelector('.fecha-nacimiento-input');
                if (fechaNacimientoInput) {
                    const hoy = new Date();
                    const anioLimite = hoy.getFullYear() - 15;
                    let mes = hoy.getMonth() + 1;
                    let dia = hoy.getDate();

                    if (mes < 10) mes = '0' + mes;
                    if (dia < 10) dia = '0' + dia;

                    fechaNacimientoInput.max = anioLimite + '-' + mes + '-' + dia;

                    // Fix visual para mostrar la fecha al seleccionar (si es necesario, depende del navegador)
                    fechaNacimientoInput.addEventListener('change', function() {
                        if (this.value) {
                            this.style.color = '#000000ff !important';
                        } else {
                            this.style.color = 'rgba(255, 255, 255, 0.75) !important'; // Color por defecto del placeholder
                        }
                    });
                }
            });
        </script>
    </body>
</html>