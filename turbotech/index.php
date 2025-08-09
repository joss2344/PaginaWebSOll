<?php
$page_title = 'Dashboard';
require 'includes/header.php';
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

function ejecutarConsulta($conexion, $sql) {
    $resultado = $conexion->query($sql);
    return $resultado ?: null;
}

// --- NUEVAS ESTADÍSTICAS DE ASPIRANTES ---
$res_total_aspirantes = ejecutarConsulta($conexion, "SELECT COUNT(*) as total FROM Aspirantes");
$total_aspirantes = $res_total_aspirantes ? $res_total_aspirantes->fetch_assoc()['total'] : 0;

$res_aspirantes_hoy = ejecutarConsulta($conexion, "SELECT COUNT(*) as total FROM Aspirantes WHERE DATE(fecha_solicitud) = CURDATE()");
$aspirantes_hoy = $res_aspirantes_hoy ? $res_aspirantes_hoy->fetch_assoc()['total'] : 0;

$res_total_usuarios = ejecutarConsulta($conexion, "SELECT COUNT(*) as total FROM t_usuarios");
$total_usuarios = $res_total_usuarios ? $res_total_usuarios->fetch_assoc()['total'] : 0;

// Últimas 5 solicitudes de matrícula
$ultimas_solicitudes = ejecutarConsulta($conexion, "SELECT nombres, apellidos, fecha_solicitud FROM Aspirantes ORDER BY fecha_solicitud DESC LIMIT 5");

// Datos para el gráfico (solicitudes de los últimos 7 días)
$chart_data_query = ejecutarConsulta($conexion, "
    SELECT DATE_FORMAT(fecha_solicitud, '%Y-%m-%d') as dia, COUNT(*) as total
    FROM Aspirantes WHERE fecha_solicitud >= CURDATE() - INTERVAL 6 DAY
    GROUP BY dia ORDER BY dia ASC
");
$chart_labels = [];
$chart_values = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('d M', strtotime($date));
    $chart_values[$date] = 0;
}
if ($chart_data_query) {
    while($row = $chart_data_query->fetch_assoc()) {
        if(isset($chart_values[$row['dia']])) {
            $chart_values[$row['dia']] = $row['total'];
        }
    }
}
$json_labels = json_encode(array_values($chart_labels));
$json_values = json_encode(array_values($chart_values));
?>
<div class="app-layout">
    <aside class="sidebar">
        <div class="sidebar-header"> <img src="img/turbotech_logo.png" alt="Logo Turbo Technology"> <h2>Turbo Technology</h2> </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="active"><i class="fa-solid fa-tachometer-alt"></i> Dashboard</a>
            <a href="gestion_aspirantes.php"><i class="fa-solid fa-user-graduate"></i> Aspirantes</a>
            <a href="gestion_usuarios.php"><i class="fa-solid fa-user-shield"></i> Usuarios</a>
            <a href="gestion_productos.php"><i class="fa-solid fa-laptop-code"></i> Productos</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info"><i class="fa-solid fa-user"></i> <span><?php echo htmlspecialchars($_SESSION['nombre_completo']); ?></span></div>
            <a href="logout.php" class="logout-link"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a>
        </div>
    </aside>

    <main class="main-content">
        <div class="header">
            <h1><i class="fa-solid fa-tachometer-alt"></i> Dashboard</h1>
        </div>
        <div class="kpi-cards-container">
            <div class="kpi-card"><i class="fa-solid fa-users kpi-icon"></i><div class="kpi-text"><span class="kpi-value"><?php echo $total_aspirantes; ?></span><span class="kpi-label">Aspirantes Totales</span></div></div>
            <div class="kpi-card"><i class="fa-solid fa-user-plus kpi-icon" style="color: var(--primary-color);"></i><div class="kpi-text"><span class="kpi-value"><?php echo $aspirantes_hoy; ?></span><span class="kpi-label">Nuevas Solicitudes Hoy</span></div></div>
            <div class="kpi-card"><i class="fa-solid fa-user-shield kpi-icon"></i><div class="kpi-text"><span class="kpi-value"><?php echo $total_usuarios; ?></span><span class="kpi-label">Miembros del Equipo</span></div></div>
        </div>
        <div class="dashboard-row">
            <div class="card chart-container">
                <h3>Nuevas Solicitudes (Últimos 7 días)</h3>
                <canvas id="mainChart"></canvas>
            </div>
            <div class="card activity-container">
                <h3>Actividad Reciente</h3>
                <ul class="activity-list">
                    <?php if ($ultimas_solicitudes && $ultimas_solicitudes->num_rows > 0): ?>
                        <?php while($solicitud = $ultimas_solicitudes->fetch_assoc()): ?>
                        <li>
                            <div class="activity-icon"><i class="fa-solid fa-file-signature"></i></div>
                            <div class="activity-text"><strong><?php echo htmlspecialchars($solicitud['nombres'] . ' ' . $solicitud['apellidos']); ?></strong><span>envió una solicitud de matrícula.</span></div>
                            <div class="activity-time"><?php echo date('d M', strtotime($solicitud['fecha_solicitud'])); ?></div>
                        </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li><div class="activity-text"><span>No hay actividad reciente.</span></div></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('mainChart').getContext('2d');
    const mainChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?php echo $json_labels; ?>,
            datasets: [{
                label: 'Nuevas Solicitudes',
                data: <?php echo $json_values; ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } },
            responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }
        }
    });
});
</script>

<?php require 'includes/footer.php'; ?>
