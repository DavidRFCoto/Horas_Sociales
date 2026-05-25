<?php
require_once 'includes/conexion.php';

// Obtener la lista actual de miembros
$miembros = obtenerMiembros();
$mensaje = "";

// Definir la fecha a consultar (por defecto hoy)
$fecha_seleccionada = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// 1. OBTENER ASISTENCIAS YA REGISTRADAS PARA LA FECHA SELECCIONADA
global $supabase_url, $supabase_key;
$url_consulta = $supabase_url . "/rest/v1/asistencias?fecha=eq." . $fecha_seleccionada;

$ch = curl_init($url_consulta);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "apikey: " . $supabase_key,
    "Authorization: Bearer " . $supabase_key,
    "Content-Type: application/json"
]);
$respuesta_consulta = curl_exec($ch);
curl_close($ch);

$asistencias_previas = json_decode($respuesta_consulta, true);

// Mapear los IDs de los miembros que SÍ asistieron en esta fecha específica
$ids_presentes = [];
if (is_array($asistencias_previas)) {
    foreach ($asistencias_previas as $asist) {
        if (isset($asist['asistio']) && ($asist['asistio'] === true || $asist['asistio'] === 1 || $asist['asistio'] === 'true')) {
            $ids_presentes[] = $asist['miembro_id'];
        }
    }
}

// 2. PROCESAR EL FORMULARIO (GUARDAR O ACTUALIZAR - UPSERT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_actual = $_POST['fecha'];
    $asistieron = isset($_POST['asistencia']) ? $_POST['asistencia'] : []; 

    $url_upsert = $supabase_url . "/rest/v1/asistencias";
    $exito_total = true;

    foreach ($miembros as $miembro) {
        $id_miembro = $miembro['id'];
        $presente = in_array($id_miembro, $asistieron);

        $datos_asistencia = [
            "miembro_id" => $id_miembro,
            "fecha" => $fecha_actual,
            "asistio" => $presente
        ];

        $ch = curl_init($url_upsert);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($datos_asistencia));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "apikey: " . $supabase_key,
            "Authorization: Bearer " . $supabase_key,
            "Content-Type: application/json",
            "Prefer: resolution=merge-duplicates" // Indica a Supabase que actualice si ya existe la llave única
        ]);
        
        $respuesta = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode < 200 || $httpCode >= 300) {
            $exito_total = false;
        }
    }

    if ($exito_total) {
        // Redireccionar para refrescar la pantalla con los nuevos estados guardados
        header("Location: asistencia.php?fecha=" . $fecha_actual . "&guardado=1");
        exit;
    } else {
        $mensaje = "<div class='alert alert-danger shadow-sm'>Hubo un problema al actualizar la asistencia.</div>";
    }
}

if (isset($_GET['guardado'])) {
    $mensaje = "<div class='alert alert-success shadow-sm'>🔹 ¡Asistencia procesada y actualizada con éxito en Supabase!</div>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Asistencias - SIGEF Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        // Función JS para recargar la página inmediatamente al cambiar la fecha en el calendario
        function cambiarFecha(fecha) {
            window.location.href = "asistencia.php?fecha=" + fecha;
        }
    </script>
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 Control de Asistencia Semanal</h2>
        <a href="dashboard.php" class="btn btn-secondary shadow-sm">Regresar al Dashboard</a>
    </div>

    <?php echo $mensaje; ?>

    <form action="asistencia.php" method="POST" class="card p-4 shadow-sm border-0">
        <div class="row mb-4">
            <div class="col-md-4">
                <label for="fecha" class="form-label font-weight-bold">Fecha de la Reunión/Actividad:</label>
                <input type="date" id="fecha" name="fecha" class="form-control" 
                       value="<?php echo $fecha_seleccionada; ?>" 
                       onchange="cambiarFecha(this.value)" required>
            </div>
        </div>

        <table class="table table-hover table-bordered bg-white align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="10%" class="text-center">¿Asistió?</th>
                    <th>Nombre Completo</th>
                    <th>Categoría (Edad)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($miembros)): ?>
                    <?php foreach ($miembros as $miembro): ?>
                        <tr>
                            <td class="text-center">
                                <?php 
                                // Comprobamos si el ID del miembro está en la lista de los que asistieron esa fecha
                                $marcado = in_array($miembro['id'], $ids_presentes) ? "checked" : ""; 
                                ?>
                                <input type="checkbox" name="asistencia[]" value="<?php echo $miembro['id']; ?>" 
                                       class="form-check-input p-2" style="transform: scale(1.3); cursor: pointer;" <?php echo $marcado; ?>>
                            </td>
                            <td>
                                <strong><?php echo isset($miembro['nombre_completo']) ? $miembro['nombre_completo'] : 'Sin nombre asignado'; ?></strong>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?php echo isset($miembro['categoria']) ? $miembro['categoria'] : 'Sin asignar'; ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted py-3">No hay miembros registrados para pasar lista.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success btn-lg px-5 shadow">💾 Guardar Asistencia Completa</button>
        </div>
    </form>
</div>

</body>
</html>