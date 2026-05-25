<?php
include 'includes/conexion.php';

// 1. Cargar la información actual del miembro
if (isset($_GET['id'])) {
    $miembro = obtenerMiembroPorId($_GET['id']);
    if (!$miembro) { 
        header("Location: dashboard.php"); 
        exit(); 
    }
}

// 2. Procesar los cambios cuando se presiona el botón
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $fecha_nac = $_POST['fecha_nacimiento'];
    
    // Recalcular categoría (Lógica de la UDB)
    $nacimiento = new DateTime($fecha_nac);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;
    
    if ($edad >= 6 && $edad <= 9) $cat = "Aventureros";
    elseif ($edad >= 10 && $edad <= 15) $cat = "Conquistadores";
    elseif ($edad >= 16) $cat = "Guías Mayores";
    else $cat = "Fuera de rango";

    $datosActualizados = [
        "nombre_completo" => $nombre,
        "fecha_nacimiento" => $fecha_nac,
        "genero" => $_POST['genero'],
        "categoria" => $cat
    ];

    if (actualizarMiembro($id, $datosActualizados)) {
        header("Location: dashboard.php?mensaje=actualizado");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Miembro | SIGEF-Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark fw-bold text-center py-3">
                    <h4 class="mb-0">Modificar Miembro</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <!-- Campo oculto para mantener el ID -->
                        <input type="hidden" name="id" value="<?php echo $miembro['id']; ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" value="<?php echo $miembro['nombre_completo']; ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo $miembro['fecha_nacimiento']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Género</label>
                            <select name="genero" class="form-select">
                                <option value="Masculino" <?php echo ($miembro['genero'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                                <option value="Femenino" <?php echo ($miembro['genero'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning fw-bold">Actualizar Información</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>