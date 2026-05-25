<?php
// Conectamos con el motor técnico en la carpeta includes
include 'includes/conexion.php';

$mensaje = "";
$tipo_alerta = "";

// Procesamiento de datos cuando se presiona el botón
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];

    // Lógica de Clasificación Automática de la UDB
    $nacimiento = new DateTime($fecha_nacimiento);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;

    if ($edad >= 6 && $edad <= 9) { 
        $categoria = "Aventureros"; 
    } elseif ($edad >= 10 && $edad <= 15) { 
        $categoria = "Conquistadores"; 
    } elseif ($edad >= 16) { 
        $categoria = "Guías Mayores"; 
    } else { 
        $categoria = "Fuera de rango"; 
    }

    // Estructura de datos idéntica a la tabla de Supabase
    $nuevoMiembro = [
        "nombre_completo"  => $nombre,          // Coincide con tu SQL
        "fecha_nacimiento" => $fecha_nacimiento, // Coincide con tu SQL
        "genero"           => $genero,
        "categoria"        => $categoria,
        "expediente_pdf"   => null               // Campo para futuros documentos
    ];

    // Llamamos a la función de registro en la nube
    // Nota: Asegúrate que en conexion.php la función se llame registrarMiembro
    $resultado = registrarMiembro($nuevoMiembro);

    if ($resultado) {
        // Redirigir al dashboard para ver el resultado de inmediato
        header("Location: dashboard.php?registro=exito");
        exit();
    } else {
        $mensaje = "Hubo un error al conectar con Supabase. Verifica el RLS o la URL.";
        $tipo_alerta = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGEF-Club | Registro de Miembros</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 15px; }
        .card-header { border-radius: 15px 15px 0 0 !important; }
        .btn-success { border-radius: 10px; padding: 10px; font-weight: bold; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center py-3">
                    <h3 class="mb-0">Club de San Roque</h3>
                    <p class="mb-0 opacity-75">Registro de Miembros | SIGEF-Club</p>
                </div>
                <div class="card-body p-4">
                    
                    <?php if($mensaje): ?>
                        <div class="alert alert-<?php echo $tipo_alerta; ?> alert-dismissible fade show">
                            <?php echo $mensaje; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej. Katya Hernández" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Género</label>
                            <select name="genero" class="form-select">
                                <option value="Masculino">Masculino</option>
                                <option value="Femenino">Femenino</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success">Guardar en Supabase</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm border-0">Ver lista de miembros</a>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center text-muted mt-3 small">Sistema de Gestión de Horas Sociales</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>